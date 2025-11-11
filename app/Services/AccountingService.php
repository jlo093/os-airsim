<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CompanyTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccountingService
{
    /**
     * Process a financial transaction that affects company balance
     * 
     * This is the ONLY way balance should be modified to ensure all changes are tracked
     */
    public function processTransaction(
        Company $company,
        string $type,
        string $category,
        float $amount,
        string $description,
        ?string $referenceType = null,
        ?int $referenceId = null,
        array $metadata = []
    ): CompanyTransaction {
        if (!in_array($type, ['income', 'expense', 'transfer', 'adjustment'])) {
            throw new \InvalidArgumentException("Invalid transaction type: {$type}");
        }

        if (empty(trim($description))) {
            throw new \InvalidArgumentException("Transaction description is required");
        }

        if (empty(trim($category))) {
            throw new \InvalidArgumentException("Transaction category is required");
        }

        if ($amount <= 0) {
            throw new \InvalidArgumentException("Transaction amount must be positive");
        }

        return DB::transaction(function () use ($company, $type, $category, $amount, $description, $referenceType, $referenceId, $metadata) {
            // Calculate the balance change
            $balanceChange = $type === 'income' ? $amount : -$amount;
            
            // Check for insufficient funds (optional warning, can still proceed)
            if ($type === 'expense' && $company->balance < $amount) {
                Log::warning("Insufficient funds for transaction", [
                    'company_id' => $company->id,
                    'required_amount' => $amount,
                    'current_balance' => $company->balance,
                    'description' => $description
                ]);
            }
            
            // Update company balance
            $company->increment('balance', $balanceChange);
            
            // Create transaction record
            $transaction = $company->companyTransactions()->create([
                'type' => $type,
                'category' => $category,
                'amount' => $amount,
                'description' => $description,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'metadata' => $metadata,
            ]);

            Log::info("Financial transaction processed", [
                'company_id' => $company->id,
                'transaction_id' => $transaction->id,
                'type' => $type,
                'category' => $category,
                'amount' => $amount,
                'balance_change' => $balanceChange,
                'new_balance' => $company->fresh()->balance,
                'description' => $description
            ]);

            return $transaction;
        });
    }

    /**
     * Process an expense transaction (shorthand)
     */
    public function expense(
        Company $company,
        string $category,
        float $amount,
        string $description,
        ?string $referenceType = null,
        ?int $referenceId = null,
        array $metadata = []
    ): CompanyTransaction {
        return $this->processTransaction(
            $company,
            'expense',
            $category,
            $amount,
            $description,
            $referenceType,
            $referenceId,
            $metadata
        );
    }

    /**
     * Process an income transaction (shorthand)
     */
    public function income(
        Company $company,
        string $category,
        float $amount,
        string $description,
        ?string $referenceType = null,
        ?int $referenceId = null,
        array $metadata = []
    ): CompanyTransaction {
        return $this->processTransaction(
            $company,
            'income',
            $category,
            $amount,
            $description,
            $referenceType,
            $referenceId,
            $metadata
        );
    }

    /**
     * Process multiple transactions atomically
     */
    public function processMultipleTransactions(
        Company $company,
        array $transactions
    ): array {
        return DB::transaction(function () use ($company, $transactions) {
            $processedTransactions = [];
            
            foreach ($transactions as $transaction) {
                $processedTransactions[] = $this->processTransaction(
                    $company,
                    $transaction['type'],
                    $transaction['category'],
                    $transaction['amount'],
                    $transaction['description'],
                    $transaction['reference_type'] ?? null,
                    $transaction['reference_id'] ?? null,
                    $transaction['metadata'] ?? []
                );
            }
            
            return $processedTransactions;
        });
    }

    /**
     * Get company's current balance with verification
     */
    public function getVerifiedBalance(Company $company): array
    {
        $currentBalance = $company->fresh()->balance;
        
        // Calculate balance from transactions (for verification)
        $calculatedBalance = $company->companyTransactions()
            ->selectRaw('
                COALESCE(SUM(CASE WHEN type = "income" THEN amount ELSE 0 END), 0) as total_income,
                COALESCE(SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END), 0) as total_expenses
            ')
            ->first();
            
        $calculatedFromTransactions = $calculatedBalance->total_income - $calculatedBalance->total_expenses;
        
        // Add starting capital
        $startingCapital = $company->capital;
        $expectedBalance = $startingCapital + $calculatedFromTransactions;
        
        $isConsistent = abs($currentBalance - $expectedBalance) < 0.01; // Allow for small rounding differences
        
        return [
            'current_balance' => $currentBalance,
            'calculated_balance' => $expectedBalance,
            'starting_capital' => $startingCapital,
            'total_income' => $calculatedBalance->total_income,
            'total_expenses' => $calculatedBalance->total_expenses,
            'is_consistent' => $isConsistent,
            'discrepancy' => $currentBalance - $expectedBalance
        ];
    }

    /**
     * Valid transaction categories
     */
    public const CATEGORIES = [
        // Aircraft related
        'aircraft_purchase' => 'Aircraft Purchase',
        'aircraft_lease' => 'Aircraft Lease',
        'aircraft_maintenance' => 'Aircraft Maintenance',
        
        // Operations
        'fuel' => 'Fuel',
        'crew' => 'Crew',
        'airport_fees' => 'Airport Fees',
        'flight_operations' => 'Flight Operations',
        
        // Revenue
        'passenger_revenue' => 'Passenger Revenue',
        'cargo_revenue' => 'Cargo Revenue',
        
        // Administrative
        'admin_expenses' => 'Administrative Expenses',
        'capital_injection' => 'Capital Injection',
        'loan' => 'Loan',
        
        // Trading & Finance
        'fuel_hedging' => 'Fuel Hedging',
        'aircraft_sale' => 'Aircraft Sale',
        
        // Other
        'other' => 'Other',
    ];

    /**
     * Valid transaction types
     */
    public const TYPES = [
        'income' => 'Income',
        'expense' => 'Expense', 
        'transfer' => 'Transfer',
        'adjustment' => 'Adjustment',
    ];
}