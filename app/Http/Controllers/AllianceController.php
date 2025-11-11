<?php

namespace App\Http\Controllers;

use App\Models\Alliance;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AllianceController extends Controller
{
    /**
     * Display a listing of all alliances with the ability to join
     */
    public function index(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Get all alliances
        $alliances = Alliance::with(['founder', 'members'])
            ->withCount('members')
            ->orderBy('name')
            ->get();

        // Get current company's alliances
        $companyAlliances = $company->alliances()->with(['founder', 'members'])->get();

        // Get pending applications
        $pendingApplications = $company->alliances()
            ->wherePivot('status', 'pending')
            ->get();

        return view('alliances.index', compact('company', 'alliances', 'companyAlliances', 'pendingApplications'));
    }

    /**
     * Show the form for creating a new alliance
     */
    public function create(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Check if company already founded an alliance
        if ($company->foundedAlliance) {
            return redirect()
                ->route('companies.alliances.show', [$company, $company->foundedAlliance])
                ->with('error', 'Your company has already founded an alliance.');
        }

        return view('alliances.create', compact('company'));
    }

    /**
     * Store a newly created alliance
     */
    public function store(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Check if company already founded an alliance
        if ($company->foundedAlliance) {
            return redirect()
                ->route('companies.alliances.index', $company)
                ->with('error', 'Your company has already founded an alliance.');
        }

        $validated = $request->validate(Alliance::rules());

        DB::transaction(function () use ($validated, $company) {
            // Create alliance
            $alliance = Alliance::create([
                'name' => $validated['name'],
                'iata_code' => strtoupper($validated['iata_code']),
                'description' => $validated['description'] ?? null,
                'founded_by_company_id' => $company->id,
                'is_open' => $validated['is_open'] ?? true,
            ]);

            // Add founder as first member
            $alliance->members()->attach($company->id, [
                'status' => 'approved',
                'is_founder' => true,
                'joined_at' => now(),
            ]);
        });

        return redirect()
            ->route('companies.alliances.index', $company)
            ->with('success', 'Alliance created successfully!');
    }

    /**
     * Display the specified alliance with combined stats
     */
    public function show(Company $company, Alliance $alliance)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Load relationships
        $alliance->load([
            'founder',
            'members.homeAirport',
            'members.aircraft',
            'members.routes',
            'pendingApplications'
        ]);

        // Calculate combined stats
        $stats = [
            'total_members' => $alliance->members()->count(),
            'total_aircraft' => $alliance->getTotalAircraft(),
            'total_routes' => $alliance->getTotalRoutes(),
            'total_balance' => $alliance->getTotalBalance(),
        ];

        // Check if current company is a member
        $isMember = $alliance->members->contains('id', $company->id);
        $membership = $alliance->allMembers()
            ->where('company_id', $company->id)
            ->first();

        $canLeave = $isMember && $alliance->canCompanyLeave($company);

        return view('alliances.show', compact('company', 'alliance', 'stats', 'isMember', 'membership', 'canLeave'));
    }

    /**
     * Show the form for editing the alliance
     */
    public function edit(Company $company, Alliance $alliance)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Only founder can edit
        if ($alliance->founded_by_company_id !== $company->id) {
            abort(403, 'Only the alliance founder can edit the alliance.');
        }

        return view('alliances.edit', compact('company', 'alliance'));
    }

    /**
     * Update the alliance
     */
    public function update(Request $request, Company $company, Alliance $alliance)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Only founder can update
        if ($alliance->founded_by_company_id !== $company->id) {
            abort(403, 'Only the alliance founder can update the alliance.');
        }

        $validated = $request->validate(Alliance::rules($alliance->id));

        $alliance->update([
            'name' => $validated['name'],
            'iata_code' => strtoupper($validated['iata_code']),
            'description' => $validated['description'] ?? null,
            'is_open' => $validated['is_open'] ?? $alliance->is_open,
        ]);

        return redirect()
            ->route('companies.alliances.show', [$company, $alliance])
            ->with('success', 'Alliance updated successfully!');
    }

    /**
     * Remove the alliance (only if founder is last member)
     */
    public function destroy(Company $company, Alliance $alliance)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Only founder can delete
        if ($alliance->founded_by_company_id !== $company->id) {
            abort(403, 'Only the alliance founder can delete the alliance.');
        }

        // Check if there are other members
        if ($alliance->members()->count() > 1) {
            return redirect()
                ->route('companies.alliances.show', [$company, $alliance])
                ->with('error', 'Cannot delete alliance while it has other members. All other members must leave first.');
        }

        $alliance->delete();

        return redirect()
            ->route('companies.alliances.index', $company)
            ->with('success', 'Alliance deleted successfully.');
    }

    /**
     * Apply to join an alliance
     */
    public function join(Request $request, Company $company, Alliance $alliance)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Check if already a member or has pending application
        if ($alliance->allMembers->contains('id', $company->id)) {
            return redirect()
                ->route('companies.alliances.index', $company)
                ->with('error', 'Your company is already a member or has a pending application.');
        }

        // Add as pending or approved based on is_open status
        $status = $alliance->is_open ? 'approved' : 'pending';
        $joinedAt = $status === 'approved' ? now() : null;

        $alliance->allMembers()->attach($company->id, [
            'status' => $status,
            'is_founder' => false,
            'joined_at' => $joinedAt,
        ]);

        $message = $status === 'approved'
            ? 'Successfully joined the alliance!'
            : 'Application submitted. Waiting for approval from alliance founder.';

        return redirect()
            ->route('companies.alliances.show', [$company, $alliance])
            ->with('success', $message);
    }

    /**
     * Leave an alliance
     */
    public function leave(Company $company, Alliance $alliance)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Check if company is a member
        $membership = $alliance->allMembers()
            ->where('company_id', $company->id)
            ->first();

        if (!$membership) {
            return redirect()
                ->route('companies.alliances.index', $company)
                ->with('error', 'Your company is not a member of this alliance.');
        }

        // Check if company can leave
        if (!$alliance->canCompanyLeave($company)) {
            return redirect()
                ->route('companies.alliances.show', [$company, $alliance])
                ->with('error', 'As the founder, you can only leave when you are the last member.');
        }

        $alliance->allMembers()->detach($company->id);

        return redirect()
            ->route('companies.alliances.index', $company)
            ->with('success', 'Successfully left the alliance.');
    }

    /**
     * Approve a pending application (founder only)
     */
    public function approveMember(Company $company, Alliance $alliance, Company $applicant)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Only founder can approve
        if ($alliance->founded_by_company_id !== $company->id) {
            abort(403, 'Only the alliance founder can approve applications.');
        }

        $alliance->allMembers()->updateExistingPivot($applicant->id, [
            'status' => 'approved',
            'joined_at' => now(),
        ]);

        return redirect()
            ->route('companies.alliances.show', [$company, $alliance])
            ->with('success', 'Application approved!');
    }

    /**
     * Reject or remove a member (founder only)
     */
    public function removeMember(Company $company, Alliance $alliance, Company $member)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Only founder can remove
        if ($alliance->founded_by_company_id !== $company->id) {
            abort(403, 'Only the alliance founder can remove members.');
        }

        // Cannot remove founder
        $membership = $alliance->allMembers()
            ->where('company_id', $member->id)
            ->first();

        if ($membership && $membership->pivot->is_founder) {
            return redirect()
                ->route('companies.alliances.show', [$company, $alliance])
                ->with('error', 'Cannot remove the founder from the alliance.');
        }

        $alliance->allMembers()->detach($member->id);

        return redirect()
            ->route('companies.alliances.show', [$company, $alliance])
            ->with('success', 'Member removed from alliance.');
    }
}
