<?php

namespace App\Http\Controllers;

use App\Models\ItemClaim;
use App\Models\LostFoundItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LostFoundController extends Controller
{
    public function index(Request $request)
    {
        $query = LostFoundItem::with(['reporter', 'claims.claimant'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $items = $query->get();
        $notifications = Auth::user()->appNotifications()->take(5)->get();
        $unreadCount = Auth::user()->appNotifications()->where('is_read', false)->count();

        return view('lost-found.index', compact('items', 'notifications', 'unreadCount'));
    }

    public function create()
    {
        return view('lost-found.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:120',
            'type' => 'required|in:lost,found',
            'category' => 'required|string|max:100',
            'location' => 'required|string|max:120',
            'incident_date' => 'required|date',
            'public_description' => 'nullable|string|max:1000',
        ]);

        LostFoundItem::create([
            ...$data,
            'user_id' => Auth::id(),
            'status' => 'reported',
        ]);

        return redirect()->route('lost-found.index')->with('success', 'Item report submitted successfully.');
    }

    public function edit(LostFoundItem $lostFoundItem)
    {
        $this->authorizeItemOwnerOrFaculty($lostFoundItem);
        return view('lost-found.edit', compact('lostFoundItem'));
    }

    public function update(Request $request, LostFoundItem $lostFoundItem)
    {
        $this->authorizeItemOwnerOrFaculty($lostFoundItem);

        $data = $request->validate([
            'title' => 'required|string|max:120',
            'type' => 'required|in:lost,found',
            'category' => 'required|string|max:100',
            'location' => 'required|string|max:120',
            'incident_date' => 'required|date',
            'public_description' => 'nullable|string|max:1000',
        ]);

        $lostFoundItem->update($data);

        return redirect()->route('lost-found.index')->with('success', 'Item report updated.');
    }

    public function destroy(LostFoundItem $lostFoundItem)
    {
        $this->authorizeItemOwnerOrFaculty($lostFoundItem);
        $lostFoundItem->delete();

        return redirect()->route('lost-found.index')->with('success', 'Item report deleted.');
    }

    public function submitClaim(Request $request, LostFoundItem $lostFoundItem)
    {
        abort_unless(Auth::user()->isStudent(), 403, 'Only students can submit claim requests.');
        abort_if(in_array($lostFoundItem->status, ['returned', 'closed']), 422, 'This item is already returned or closed.');

        $data = $request->validate([
            'proof_details' => 'required|string|max:1000',
            'claim_date' => 'required|date',
        ]);

        ItemClaim::create([
            'lost_found_item_id' => $lostFoundItem->id,
            'claimant_id' => Auth::id(),
            'proof_details' => $data['proof_details'],
            'claim_date' => $data['claim_date'],
            'claim_status' => 'pending',
        ]);

        $lostFoundItem->update(['status' => 'claim_pending']);

        return back()->with('success', 'Claim request submitted. Please wait for faculty verification.');
    }

    public function reviewClaim(Request $request, ItemClaim $itemClaim)
    {
        abort_unless(Auth::user()->isFaculty(), 403, 'Only Faculty can approve or reject claims.');

        $data = $request->validate([
            'decision' => 'required|in:approved,rejected',
        ]);

        $item = $itemClaim->item;

        if ($data['decision'] === 'approved') {
            $itemClaim->update(['claim_status' => 'verified']);
            $item->update(['status' => 'verified']);

            Notification::create([
                'user_id' => $itemClaim->claimant_id,
                'title' => 'Claim Request Approved!',
                'message' => "Your claim for \"{$item->title}\" has been verified and approved by Faculty. You may now claim and receive your item.",
            ]);

            return back()->with('success', 'Claim approved and student notified.');
        }

        $itemClaim->update(['claim_status' => 'rejected']);

        if (!$item->claims()->where('claim_status', 'pending')->exists()) {
            $item->update(['status' => 'reported']);
        }

        Notification::create([
            'user_id' => $itemClaim->claimant_id,
            'title' => 'Claim Request Rejected',
            'message' => "Your claim request for \"{$item->title}\" did not pass ownership verification.",
        ]);

        return back()->with('success', 'Claim rejected and student notified.');
    }

    public function updateStatus(Request $request, LostFoundItem $lostFoundItem)
    {
        abort_unless(Auth::user()->isFaculty(), 403, 'Only Faculty can update item status.');

        $data = $request->validate([
            'status' => 'required|in:reported,claim_pending,verified,returned,closed',
        ]);

        $lostFoundItem->update(['status' => $data['status']]);

        if (in_array($data['status'], ['returned', 'closed'])) {
            $approvedClaim = $lostFoundItem->claims()->where('claim_status', 'verified')->latest()->first();
            if ($approvedClaim) {
                Notification::create([
                    'user_id' => $approvedClaim->claimant_id,
                    'title' => 'Item Marked as ' . ucfirst($data['status']),
                    'message' => "The item \"{$lostFoundItem->title}\" has been marked as {$data['status']}.",
                ]);
            }
        }

        return back()->with('success', 'Item status updated to ' . ucfirst(str_replace('_', ' ', $data['status'])) . '.');
    }

    public function markNotificationsRead()
    {
        Auth::user()->appNotifications()->where('is_read', false)->update(['is_read' => true]);
        return back();
    }

    private function authorizeItemOwnerOrFaculty(LostFoundItem $item): void
    {
        $user = Auth::user();
        abort_unless($user->isFaculty() || $item->user_id === $user->id, 403);
    }
}