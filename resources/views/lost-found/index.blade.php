@extends('layouts.gradient')

@section('content')
<style>
    .monitoring-panel {
        background: linear-gradient(135deg, #2e1065 0%, #4c1d95 45%, #701a75 100%);
        border: 2px solid #c084fc;
        border-radius: 24px;
        padding: 24px;
        margin-bottom: 22px;
        box-shadow: 0 18px 40px rgba(88, 28, 135, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .monitoring-panel::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(216, 180, 254, 0.24), transparent 72%);
        top: -90px;
        right: -70px;
        pointer-events: none;
    }

    .monitoring-panel.light-theme {
        background: var(--surface-soft);
        border: 2px solid var(--border);
        color: var(--text);
        box-shadow: 0 12px 28px rgba(88, 28, 135, 0.14);
    }

    .monitoring-panel.light-theme::before {
        display: none;
    }

    .monitoring-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 18px;
        position: relative;
        z-index: 1;
    }

    .monitoring-header::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 2.5px;
        border-radius: 999px;
        background: linear-gradient(90deg, rgba(192, 132, 252, 0.85) 0%, rgba(232, 121, 249, 0.45) 55%, transparent 100%);
    }

    .monitoring-badge {
        background: linear-gradient(135deg, #4c1d95 0%, #7e22ce 55%, #a21caf 100%);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 5px 13px;
        border-radius: 999px;
        border: 1.5px solid #f0abfc;
        box-shadow: 0 4px 12px rgba(107, 33, 168, 0.28);
        display: inline-block;
    }

    /* High-contrast pill for status & record counts in BOTH Light and Dark mode */
    .high-contrast-pill {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: linear-gradient(135deg, #4c1d95 0%, #7e22ce 60%, #9333ea 100%);
        color: #ffffff !important;
        border: 1.5px solid #e9d5ff;
        box-shadow: 0 4px 10px rgba(59, 7, 100, 0.22);
        white-space: nowrap;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(205px, 1fr));
        gap: 16px;
        position: relative;
        z-index: 1;
    }

    .monitor-card {
        border-radius: 20px;
        padding: 18px 20px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        color: #ffffff;
        border: 2px solid rgba(245, 208, 254, 0.55);
        transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.22);
    }

    .monitor-card::after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14);
        right: -28px;
        bottom: -32px;
        transition: transform 0.25s ease;
        pointer-events: none;
    }

    .monitor-card:hover {
        transform: translateY(-4px) scale(1.015);
        border-color: #ffffff;
        box-shadow: 0 18px 32px rgba(88, 28, 135, 0.32);
    }

    .monitor-card:hover::after {
        transform: scale(1.25);
    }

    .monitor-card.card-total {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 55%, #9333ea 100%);
    }

    .monitor-card.card-lost {
        background: linear-gradient(135deg, #9d174d 0%, #c026d3 55%, #7e22ce 100%);
    }

    .monitor-card.card-found {
        background: linear-gradient(135deg, #4338ca 0%, #6d28d9 55%, #9333ea 100%);
    }

    .monitor-card.card-pending {
        background: linear-gradient(135deg, #6d28d9 0%, #9333ea 55%, #c026d3 100%);
    }

    .monitor-card.card-closed {
        background: linear-gradient(135deg, #312e81 0%, #581c87 55%, #86198f 100%);
    }

    .monitor-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .monitor-chip {
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 3px 9px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(245, 208, 254, 0.55);
        color: #ffffff;
    }

    .monitor-card .stat-label {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #f5d0fe;
    }

    .monitor-card .stat-value {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1.1;
        margin: 4px 0;
        color: #ffffff;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.22);
    }

    .monitor-sub {
        font-size: 0.76rem;
        color: #f3e8ff;
        font-weight: 500;
    }

    .filter-aesthetic-box {
        background: var(--surface-soft);
        border: 2px solid var(--border);
        border-radius: 20px;
        padding: 16px 18px;
        margin-bottom: 22px;
        box-shadow: 0 10px 24px rgba(88, 28, 135, 0.12);
    }

    .records-monitor-box {
        border: 2px solid var(--border);
        border-radius: 24px;
        padding: 22px;
        background: var(--surface-soft);
        color: var(--text);
        box-shadow: 0 16px 36px rgba(88, 28, 135, 0.16);
    }

    .records-monitor-box h3 {
        color: var(--text);
    }

    .records-monitor-box thead th {
        background: linear-gradient(135deg, #3b0764 0%, #6d28d9 58%, #9333ea 100%);
        color: #ffffff;
        border-bottom: 2px solid #e879f9;
        padding: 13px 14px;
        font-size: 0.72rem;
        letter-spacing: 0.7px;
    }

    .records-monitor-box thead th:first-child {
        border-top-left-radius: 12px;
    }

    .records-monitor-box thead th:last-child {
        border-top-right-radius: 12px;
    }

    .records-monitor-box tbody tr {
        background: transparent;
        transition: background 0.2s ease;
    }

    .records-monitor-box tbody tr:hover {
        background: rgba(168, 85, 247, 0.12);
    }

    .records-monitor-box tbody td {
        color: var(--text);
    }

    .date-cell {
        white-space: nowrap;
        min-width: 126px;
    }

    .date-pill {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 10px;
        background: linear-gradient(135deg, #5b21b6 0%, #7e22ce 100%);
        border: 1.5px solid #e9d5ff;
        font-size: 0.8rem;
        font-weight: 700;
        color: #ffffff;
        white-space: nowrap;
        box-shadow: 0 4px 10px rgba(88, 28, 135, 0.2);
    }

    /* Guaranteed high-contrast Claim Box for Light & Dark mode */
    .claim-box-aesthetic {
        background: #ffffff;
        border: 2px solid #a855f7;
        color: #1e1b4b;
        border-radius: 14px;
        padding: 10px 12px;
        margin-bottom: 6px;
        font-size: 0.8rem;
        box-shadow: 0 4px 12px rgba(88, 28, 135, 0.1);
    }

    body.dark-mode .claim-box-aesthetic {
        background: #241042;
        border-color: #c084fc;
        color: #ffffff;
    }

    .claim-label-strong {
        font-weight: 800;
        color: #3b0764;
    }

    body.dark-mode .claim-label-strong {
        color: #f3e8ff;
    }

    .claim-proof-text {
        color: #4b5563;
        margin-top: 3px;
        font-weight: 500;
    }

    body.dark-mode .claim-proof-text {
        color: #e9d5ff;
    }

    .claim-form-box {
        background: #ffffff;
        border: 2px solid #a855f7;
        color: #1e1b4b;
        padding: 10px;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(88, 28, 135, 0.1);
    }

    body.dark-mode .claim-form-box {
        background: #241042;
        border-color: #c084fc;
        color: #ffffff;
    }

    .status-pending-text {
        color: #6d28d9;
        font-weight: 800;
    }

    body.dark-mode .status-pending-text {
        color: #e9d5ff;
    }

    .status-approved-text {
        color: #4c1d95;
        font-weight: 800;
    }

    body.dark-mode .status-approved-text {
        color: #f5d0fe;
    }

    .status-rejected-text {
        color: #be123c;
        font-weight: 800;
    }

    body.dark-mode .status-rejected-text {
        color: #fda4af;
    }
</style>

<div class="banner" id="mainBanner">
    <div>
        <span class="brand-pill">
            {{ auth()->user()->isFaculty() ? 'Faculty Verification Portal' : 'Student Lost & Found Portal' }}
        </span>
        <h2 style="margin: 6px 0 4px; font-size: 1.45rem; font-weight: 800;">Group 6 | Lost &amp; Found</h2>
        <p style="margin: 0; font-size: 0.88rem; color: #f3e8ff;">
            @if(auth()->user()->isFaculty())
                Review item reports, verify claimant proof of ownership, approve/reject claims, and update status to Returned or Closed.
            @else
                Report lost or found items, submit claim proof, and track your approval notifications.
            @endif
        </p>
    </div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <button type="button" class="btn-light" onclick="toggleDarkLightMode()">Dark / Light</button>
        <button type="button" class="btn-light" onclick="toggleGradientTheme()">Switch Gradient</button>
        <a href="{{ route('lost-found.create') }}" class="btn-light" style="padding: 11px 16px;">+ Report Item</a>
    </div>
</div>

@if(auth()->user()->isStudent() && $notifications->count())
    <div class="monitoring-panel light-theme">
        <div class="monitoring-header" style="margin-bottom: 12px; padding-bottom: 12px;">
            <div style="font-weight: 800; font-size: 0.98rem;">
                Claim &amp; Status Notifications
                @if($unreadCount > 0)
                    <span class="high-contrast-pill" style="margin-left: 6px;">{{ $unreadCount }} New</span>
                @endif
            </div>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read') }}">
                    @csrf
                    <button type="submit" class="btn-light" style="padding: 6px 12px; font-size: 0.78rem;">Mark all as read</button>
                </form>
            @endif
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
            @foreach($notifications as $notif)
                <div class="claim-box-aesthetic">
                    <div style="display: flex; justify-content: space-between; font-size: 0.84rem;">
                        <strong class="claim-label-strong">{{ $notif->title }}</strong>
                        <span class="claim-proof-text" style="font-size: 0.75rem;">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="claim-proof-text" style="font-size: 0.82rem;">{{ $notif->message }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Live Status Monitoring --}}
<div class="monitoring-panel" id="liveMonitoringBox">
    <div class="monitoring-header">
        <div>
            <span class="monitoring-badge">Live Status Monitoring</span>
            <h3 style="margin: 8px 0 0; font-size: 1.15rem; font-weight: 800; letter-spacing: -0.2px; color: #ffffff;">
                System Status Overview
            </h3>
        </div>
        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <span class="monitor-chip">Tap any card to cycle gradient</span>
            <button type="button" class="btn-light" style="padding: 6px 12px; font-size: 0.78rem;" onclick="cycleAllCardsGradient()">
                Cycle All Cards
            </button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="monitor-card card-total" onclick="cycleCardGradient(this)">
            <div class="monitor-top">
                <span class="stat-label">Total Records</span>
                <span class="monitor-chip">Overview</span>
            </div>
            <div class="stat-value">{{ $items->count() }}</div>
            <div class="monitor-sub">All logged lost &amp; found items</div>
        </div>

        <div class="monitor-card card-lost" onclick="cycleCardGradient(this)">
            <div class="monitor-top">
                <span class="stat-label">Lost Reports</span>
                <span class="monitor-chip">Missing</span>
            </div>
            <div class="stat-value">{{ $items->where('type', 'lost')->count() }}</div>
            <div class="monitor-sub">Reported missing by users</div>
        </div>

        <div class="monitor-card card-found" onclick="cycleCardGradient(this)">
            <div class="monitor-top">
                <span class="stat-label">Found Items</span>
                <span class="monitor-chip">Available</span>
            </div>
            <div class="stat-value">{{ $items->where('type', 'found')->count() }}</div>
            <div class="monitor-sub">Ready for ownership claim</div>
        </div>

        <div class="monitor-card card-pending" onclick="cycleCardGradient(this)">
            <div class="monitor-top">
                <span class="stat-label">Pending Claims</span>
                <span class="monitor-chip">Review</span>
            </div>
            <div class="stat-value">{{ $items->where('status', 'claim_pending')->count() }}</div>
            <div class="monitor-sub">Waiting for faculty check</div>
        </div>

        <div class="monitor-card card-closed" onclick="cycleCardGradient(this)">
            <div class="monitor-top">
                <span class="stat-label">Returned / Closed</span>
                <span class="monitor-chip">Completed</span>
            </div>
            <div class="stat-value">{{ $items->whereIn('status', ['returned', 'closed'])->count() }}</div>
            <div class="monitor-sub">Resolved &amp; handed over</div>
        </div>
    </div>
</div>

{{-- Search & Filter --}}
<div class="filter-aesthetic-box">
    <form method="GET" action="{{ route('lost-found.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search item title, category, or location..." style="flex: 1; min-width: 220px;">
        <select name="type">
            <option value="all">All Types</option>
            <option value="lost" @selected(request('type') === 'lost')>Lost</option>
            <option value="found" @selected(request('type') === 'found')>Found</option>
        </select>
        <select name="status">
            <option value="all">All Statuses</option>
            @foreach(['reported', 'claim_pending', 'verified', 'returned', 'closed'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ str_replace('_', ' ', ucfirst($st)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-grad">Filter</button>
        <a href="{{ route('lost-found.index') }}" class="btn-light">Reset</a>
    </form>
</div>

{{-- Records Monitoring Table --}}
<div class="records-monitor-box">
    <div class="monitoring-header">
        <div>
            <span class="monitoring-badge">Records Monitor</span>
            <h3 style="margin: 8px 0 0; font-size: 1.12rem; font-weight: 800;">Available Lost &amp; Found Records</h3>
        </div>
        <span class="high-contrast-pill">Showing {{ $items->count() }} record(s)</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Item Details</th>
                    <th>Type</th>
                    <th>Category &amp; Location</th>
                    <th class="date-cell">Date</th>
                    <th>Item Status</th>
                    <th>Claim Requests &amp; Proof</th>
                    <th>Process Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td style="min-width: 190px; max-width: 230px;">
                            <div style="font-weight: 800; font-size: 0.95rem;">{{ $item->title }}</div>
                            @if($item->public_description)
                                <div style="color: var(--muted); font-size: 0.8rem; margin-top: 2px;">{{ $item->public_description }}</div>
                            @endif
                            <div style="color: var(--muted); font-size: 0.76rem; font-weight: 700; margin-top: 5px;">
                                Reported by {{ $item->reporter->name }} ({{ ucfirst($item->reporter->role) }})
                            </div>
                        </td>
                        <td style="white-space: nowrap;">
                            <span class="badge {{ $item->type === 'lost' ? 'badge-lost' : 'badge-found' }}">
                                {{ $item->type }}
                            </span>
                        </td>
                        <td style="min-width: 135px;">
                            <div style="font-weight: 700;">{{ $item->category }}</div>
                            <div style="font-size: 0.8rem; color: var(--muted);">{{ $item->location }}</div>
                        </td>
                        <td class="date-cell">
                            <span class="date-pill">{{ $item->incident_date->format('M d, Y') }}</span>
                        </td>
                        <td style="white-space: nowrap;">
                            <span class="high-contrast-pill">{{ str_replace('_', ' ', $item->status) }}</span>
                        </td>

                        <td style="min-width: 245px;">
                            @if(auth()->user()->isFaculty())
                                @forelse($item->claims as $claim)
                                    <div class="claim-box-aesthetic">
                                        <div><span class="claim-label-strong">Claimant:</span> {{ $claim->claimant->name }}</div>
                                        <div style="margin: 3px 0;"><span class="claim-label-strong">Proof:</span> {{ $claim->proof_details }}</div>
                                        <div style="margin-bottom: 6px;">
                                            <span class="claim-label-strong">Claim Status:</span>
                                            <span class="{{ $claim->claim_status === 'verified' ? 'status-approved-text' : ($claim->claim_status === 'rejected' ? 'status-rejected-text' : 'status-pending-text') }}" style="text-transform: uppercase;">
                                                {{ $claim->claim_status === 'verified' ? 'Approved' : $claim->claim_status }}
                                            </span>
                                        </div>

                                        @if($claim->claim_status === 'pending')
                                            <div style="display: flex; gap: 6px;">
                                                <form method="POST" action="{{ route('claims.review', $claim) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="decision" value="approved">
                                                    <button type="submit" class="btn-grad" style="padding: 5px 10px; font-size: 0.75rem;">Approve</button>
                                                </form>
                                                <form method="POST" action="{{ route('claims.review', $claim) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="decision" value="rejected">
                                                    <button type="submit" class="btn-danger" style="padding: 5px 10px; font-size: 0.75rem;">Reject</button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <span style="font-size: 0.8rem; color: var(--muted);">No claim requests yet.</span>
                                @endforelse
                            @else
                                @php
                                    $myClaims = $item->claims->where('claimant_id', auth()->id());
                                @endphp

                                @if($myClaims->count())
                                    @foreach($myClaims as $myClaim)
                                        <div class="claim-box-aesthetic">
                                            <div>
                                                <span class="claim-label-strong">Claim Status:</span>
                                                @if($myClaim->claim_status === 'pending')
                                                    <span class="status-pending-text">Waiting for Faculty Verification</span>
                                                @elseif($myClaim->claim_status === 'verified')
                                                    <span class="status-approved-text">Approved — Ready to Claim/Receive</span>
                                                @else
                                                    <span class="status-rejected-text">Rejected</span>
                                                @endif
                                            </div>
                                            <div class="claim-proof-text">Proof: {{ $myClaim->proof_details }}</div>
                                        </div>
                                    @endforeach
                                @else
                                    <span style="font-size: 0.8rem; color: var(--muted);">{{ $item->claims->count() }} claim(s)</span>
                                @endif
                            @endif
                        </td>

                        <td style="min-width: 265px;">
                            @if(auth()->user()->isFaculty() || auth()->id() === $item->user_id)
                                <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                                    <a href="{{ route('lost-found.edit', $item) }}" class="btn-light">Edit</a>
                                    <form method="POST" action="{{ route('lost-found.destroy', $item) }}" onsubmit="return confirm('Delete this item record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Delete</button>
                                    </form>
                                </div>
                            @endif

                            @if(auth()->user()->isStudent() && !in_array($item->status, ['returned', 'closed']))
                                <form method="POST" action="{{ route('lost-found.claim', $item) }}" class="claim-form-box">
                                    @csrf
                                    <input type="text" name="proof_details" placeholder="Enter proof of ownership..." required style="width: 100%; margin-bottom: 6px; padding: 7px 10px; font-size: 0.8rem;">
                                    <div style="display: flex; gap: 6px; align-items: center;">
                                        <input type="date" name="claim_date" value="{{ now()->toDateString() }}" required style="padding: 6px 8px; font-size: 0.78rem; flex: 1; white-space: nowrap;">
                                        <button type="submit" class="btn-grad" style="padding: 6px 12px; font-size: 0.78rem; white-space: nowrap;">Submit Claim</button>
                                    </div>
                                </form>
                            @elseif(auth()->user()->isStudent())
                                <span style="font-size: 0.78rem; color: var(--muted);">Item is {{ $item->status }}.</span>
                            @endif

                            @if(auth()->user()->isFaculty())
                                <form method="POST" action="{{ route('lost-found.status', $item) }}" style="display: flex; gap: 6px;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" style="flex: 1; padding: 7px 9px; font-size: 0.8rem;">
                                        <option value="reported" @selected($item->status === 'reported')>Reported</option>
                                        <option value="verified" @selected($item->status === 'verified')>Verified Report</option>
                                        <option value="claim_pending" @selected($item->status === 'claim_pending')>Claim Pending</option>
                                        <option value="returned" @selected($item->status === 'returned')>Returned</option>
                                        <option value="closed" @selected($item->status === 'closed')>Closed</option>
                                    </select>
                                    <button type="submit" class="btn-grad" style="padding: 7px 12px; font-size: 0.8rem;">Update</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 28px; color: var(--muted);">
                            No lost or found records available yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
const gradients = [
    'linear-gradient(135deg, #3b0764 0%, #6d28d9 52%, #9333ea 100%)',
    'linear-gradient(135deg, #4c1d95 0%, #7e22ce 55%, #c026d3 100%)',
    'linear-gradient(135deg, #1e1b4b 0%, #5b21b6 54%, #7e22ce 100%)'
];

const aestheticCardPalettes = [
    'linear-gradient(135deg, #4f46e5 0%, #7c3aed 55%, #9333ea 100%)',
    'linear-gradient(135deg, #9d174d 0%, #c026d3 55%, #7e22ce 100%)',
    'linear-gradient(135deg, #4338ca 0%, #6d28d9 55%, #9333ea 100%)',
    'linear-gradient(135deg, #312e81 0%, #581c87 55%, #86198f 100%)'
];

let gradIndex = 0;

function toggleGradientTheme() {
    gradIndex = (gradIndex + 1) % gradients.length;
    const banner = document.getElementById('mainBanner');
    if (banner) {
        banner.style.background = gradients[gradIndex];
    }
}

function cycleCardGradient(card) {
    const step = parseInt(card.dataset.paletteStep || '0', 10);
    const nextStep = (step + 1) % aestheticCardPalettes.length;
    card.dataset.paletteStep = String(nextStep);
    card.style.background = aestheticCardPalettes[nextStep];
    card.style.borderColor = '#ffffff';
}

function cycleAllCardsGradient() {
    document.querySelectorAll('.monitor-card').forEach((card) => {
        cycleCardGradient(card);
    });
}
</script>
@endsection  