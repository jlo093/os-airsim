<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class FinancialController extends Controller
{
    public function bankStatement(Company $company, Request $request)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $query = $company->companyTransactions()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc');

        // Filter by transaction type if specified
        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $query->where('type', $request->type);
        }

        // Filter by category if specified
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $transactions = $query->paginate(50);

        // Get summary statistics
        $totalIncome = $company->companyTransactions()->where('type', 'income')->sum('amount');
        $totalExpenses = $company->companyTransactions()->where('type', 'expense')->sum('amount');
        
        // Get transaction categories for filter dropdown
        $categories = $company->companyTransactions()
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->pluck('count', 'category');

        return view('financials.bank-statement', compact(
            'company', 
            'transactions', 
            'totalIncome', 
            'totalExpenses', 
            'categories'
        ));
    }

    public function weeklySummary(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeekSoFar = $now;

        $startOfLastWeek = $now->copy()->subWeek()->startOfWeek();
        $endOfLastWeek = $now->copy()->subWeek()->endOfWeek();

        $transactions = $company->companyTransactions();

        // Current week
        $currentWeekIncome = (float) $transactions->clone()
            ->where('type', 'income')
            ->whereBetween('created_at', [$startOfWeek, $endOfWeekSoFar])
            ->sum('amount');

        $currentWeekExpenses = (float) $transactions->clone()
            ->where('type', 'expense')
            ->whereBetween('created_at', [$startOfWeek, $endOfWeekSoFar])
            ->sum('amount');

        $currentWeekNet = $currentWeekIncome - $currentWeekExpenses;

        // Last week
        $lastWeekIncome = (float) $transactions->clone()
            ->where('type', 'income')
            ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
            ->sum('amount');

        $lastWeekExpenses = (float) $transactions->clone()
            ->where('type', 'expense')
            ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
            ->sum('amount');

        $lastWeekNet = $lastWeekIncome - $lastWeekExpenses;

        // Expense breakdowns by category (top 5)
        $currentExpenseByCategory = $transactions->clone()
            ->selectRaw('category, SUM(amount) as total')
            ->where('type', 'expense')
            ->whereBetween('created_at', [$startOfWeek, $endOfWeekSoFar])
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $lastExpenseByCategory = $transactions->clone()
            ->selectRaw('category, SUM(amount) as total')
            ->where('type', 'expense')
            ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $percentChange = function (float $current, float $previous): ?float {
            if ($previous == 0.0) {
                return $current == 0.0 ? 0.0 : null; // undefined change
            }
            return (($current - $previous) / $previous) * 100.0;
        };

        $incomeChange = $percentChange($currentWeekIncome, $lastWeekIncome);
        $expenseChange = $percentChange($currentWeekExpenses, $lastWeekExpenses);
        $netChange = $percentChange($currentWeekNet, $lastWeekNet);

        return view('financials.weekly-summary', [
            'company' => $company,
            'currentWeek' => [
                'income' => $currentWeekIncome,
                'expenses' => $currentWeekExpenses,
                'net' => $currentWeekNet,
                'start' => $startOfWeek,
                'end' => $endOfWeekSoFar,
            ],
            'lastWeek' => [
                'income' => $lastWeekIncome,
                'expenses' => $lastWeekExpenses,
                'net' => $lastWeekNet,
                'start' => $startOfLastWeek,
                'end' => $endOfLastWeek,
            ],
            'changes' => [
                'income' => $incomeChange,
                'expenses' => $expenseChange,
                'net' => $netChange,
            ],
            'currentExpenseByCategory' => $currentExpenseByCategory,
            'lastExpenseByCategory' => $lastExpenseByCategory,
        ]);
    }
}
