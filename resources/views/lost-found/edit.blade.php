@extends('layouts.gradient')

@section('content')
<div style="max-width: 740px; margin: 0 auto;">
    <div class="banner">
        <div>
            <span class="brand-pill">Update Record</span>
            <h2 style="margin: 6px 0 3px; font-size: 1.38rem; font-weight: 800;">Edit Item Report</h2>
            <p style="margin: 0; font-size: 0.86rem; color: #cbd5e1;">{{ $lostFoundItem->title }}</p>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('lost-found.update', $lostFoundItem) }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 14px;">
                <label>Item Title</label>
                <input type="text" name="title" value="{{ old('title', $lostFoundItem->title) }}" required style="width: 100%;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label>Report Type</label>
                    <select name="type" style="width: 100%;">
                        <option value="lost" @selected(old('type', $lostFoundItem->type) === 'lost')>Lost</option>
                        <option value="found" @selected(old('type', $lostFoundItem->type) === 'found')>Found</option>
                    </select>
                </div>
                <div>
                    <label>Category</label>
                    <input type="text" name="category" value="{{ old('category', $lostFoundItem->category) }}" required style="width: 100%;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                <div>
                    <label>Location</label>
                    <input type="text" name="location" value="{{ old('location', $lostFoundItem->location) }}" required style="width: 100%;">
                </div>
                <div>
                    <label>Incident Date</label>
                    <input type="date" name="incident_date" value="{{ old('incident_date', $lostFoundItem->incident_date->toDateString()) }}" required style="width: 100%;">
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <label>Public Description</label>
                <textarea name="public_description" rows="3" style="width: 100%;">{{ old('public_description', $lostFoundItem->public_description) }}</textarea>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-grad">Update Item</button>
                <a href="{{ route('lost-found.index') }}" class="btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection