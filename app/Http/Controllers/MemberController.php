<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    /**
     * Display a listing of members
     */
    public function index(Request $request)
    {
        // Only admin can view all members
        $this->authorize('viewAny', Member::class);

        $query = Member::with('user');

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'banned') {
                $query->whereNotNull('banned_until')
                      ->where('banned_until', '>', now());
            }
        }

        // Filter by class
        if ($request->filled('class')) {
            $query->where('class', $request->class);
        }

        // Search by name, email, NIS
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                  ->orWhere('class', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Get unique classes for filter
        $classes = Member::select('class')
                         ->distinct()
                         ->whereNotNull('class')
                         ->pluck('class')
                         ->sort()
                         ->values();

        $members = $query->latest('created_at')->paginate(15);

        return view('members.index', compact('members', 'classes'));
    }

    /**
     * Show the form for creating a new member
     */
    public function create()
    {
        // Only admin can create member
        $this->authorize('create', Member::class);

        // Get users that don't have a member record yet
        $existingMemberIds = Member::pluck('user_id')->toArray();
        $users = User::whereNotIn('id', $existingMemberIds)->get();

        return view('members.create', compact('users'));
    }

    /**
     * Store a newly created member in storage
     */
    public function store(StoreMemberRequest $request)
    {
        // Only admin can store member
        $this->authorize('create', Member::class);

        try {
            // Check if user already has member record
            if (Member::where('user_id', $request->user_id)->exists()) {
                return back()->with('error', 'User sudah memiliki data member.');
            }

            $member = Member::create([
                'user_id' => $request->user_id,
                'nis' => $request->nis,
                'class' => $request->class,
                'phone' => $request->phone,
                'address' => $request->address,
                'is_active' => true,
            ]);

            return redirect()->route('members.show', $member)
                           ->with('success', 'Member berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified member
     */
    public function show(Member $member)
    {
        // User dapat melihat profile mereka sendiri, admin dapat melihat semua
        if (Auth::user()->hasRole('user') && $member->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $member->load('user');

        // Get member's borrowing history
        $borrowings = $member->borrowings()
                            ->with('book')
                            ->latest('created_at')
                            ->paginate(10);

        // Get active borrowings
        $activeBorrowings = $member->getActiveBorrowings();

        // Get overdue borrowings
        $overdueBorrowings = $member->getOverdueBorrowings();

        // Get total fine
        $totalFine = $member->getTotalFine();

        return view('members.show', compact(
            'member',
            'borrowings',
            'activeBorrowings',
            'overdueBorrowings',
            'totalFine'
        ));
    }

    /**
     * Show the form for editing the specified member
     */
    public function edit(Member $member)
    {
        // Only admin can edit member
        $this->authorize('update', $member);

        return view('members.edit', compact('member'));
    }

    /**
     * Update the specified member in storage
     */
    public function update(UpdateMemberRequest $request, Member $member)
    {
        // Only admin can update member
        $this->authorize('update', $member);

        try {
            $member->update([
                'nis' => $request->nis,
                'class' => $request->class,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            return redirect()->route('members.show', $member)
                           ->with('success', 'Member berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified member from storage
     */
    public function destroy(Member $member)
    {
        // Only admin can delete member
        $this->authorize('delete', $member);

        try {
            // Check if member has active borrowings
            if ($member->getActiveBorrowings()->count() > 0) {
                return back()->with('error', 'Tidak dapat menghapus member yang memiliki peminjaman aktif.');
            }

            $member->delete();

            return redirect()->route('members.index')
                           ->with('success', 'Member berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Ban member temporarily
     */
    public function ban(Request $request, Member $member)
    {
        // Only admin can ban member
        $this->authorize('ban', $member);

        try {
            $days = $request->input('days', 7);
            $reason = $request->input('reason', 'No reason provided');

            $member->banTemporarily($days, $reason);

            return back()->with('success', "Member dibanned selama {$days} hari.");
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Unban member
     */
    public function unban(Member $member)
    {
        // Only admin can unban member
        $this->authorize('ban', $member);

        try {
            $member->unban();

            return back()->with('success', 'Member berhasil di-unban.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Deactivate member (permanent ban)
     */
    public function deactivate(Request $request, Member $member)
    {
        // Only admin can deactivate member
        $this->authorize('ban', $member);

        try {
            $reason = $request->input('reason', 'No reason provided');
            $member->banPermanently($reason);

            return back()->with('success', 'Member berhasil di-nonaktifkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Activate member
     */
    public function activate(Member $member)
    {
        // Only admin can activate member
        $this->authorize('ban', $member);

        try {
            $member->unban();

            return back()->with('success', 'Member berhasil diaktifkan kembali.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get member statistics (admin only)
     */
    public function statistics()
    {
        // Only admin can view statistics
        $this->authorize('viewAny', Member::class);

        $stats = [
            'total_members' => Member::count(),
            'active_members' => Member::where('is_active', true)->count(),
            'inactive_members' => Member::where('is_active', false)->count(),
            'banned_members' => Member::whereNotNull('banned_until')
                                      ->where('banned_until', '>', now())
                                      ->count(),
            'members_with_overdue' => Member::whereHas('borrowings', function ($q) {
                $q->where('status', 'borrowed')
                  ->where('due_date', '<', now()->toDateString());
            })->count(),
            'by_class' => Member::selectRaw('class, COUNT(*) as count')
                               ->whereNotNull('class')
                               ->groupBy('class')
                               ->get(),
        ];

        return view('members.statistics', compact('stats'));
    }
}
