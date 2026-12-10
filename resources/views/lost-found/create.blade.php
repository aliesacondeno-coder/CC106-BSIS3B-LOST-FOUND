@extends('layouts.gradient')

@section('content')
<style>
    .report-hero {
        background: linear-gradient(135deg, #3b0764 0%, #6d28d9 48%, #a21caf 80%, #db2777 100%);
        border: 2px solid #f0abfc;
        border-radius: 22px;
        padding: 22px 26px;
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 22px;
        box-shadow: 0 16px 34px rgba(107, 33, 168, 0.25);
        transition: background 0.25s ease;
    }

    .report-form-card {
        background: var(--surface-soft);
        border: 2px solid var(--border);
        border-radius: 24px;
        padding: 26px;
        box-shadow: 0 16px 36px rgba(88, 28, 135, 0.14);
        position: relative;
        overflow: hidden;
    }

    .report-form-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #4f46e5 0%, #9333ea 50%, #ec4899 100%);
    }

    .type-pill-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 6px;
    }

    .type-pill {
        border: 2px solid var(--input-border);
        background: var(--input-bg);
        color: var(--text);
        border-radius: 13px;
        padding: 10px 12px;
        font-size: 0.85rem;
        font-weight: 800;
        cursor: pointer;
        text-align: center;
        transition: all 0.2s ease;
    }

    .type-pill.active-lost {
        background: linear-gradient(135deg, #e11d48 0%, #db2777 55%, #9333ea 100%);
        color: #ffffff;
        border-color: #fbcfe8;
        box-shadow: 0 8px 18px rgba(225, 29, 72, 0.25);
    }

    .type-pill.active-found {
        background: linear-gradient(135deg, #059669 0%, #0d9488 55%, #7c3aed 100%);
        color: #ffffff;
        border-color: #a7f3d0;
        box-shadow: 0 8px 18px rgba(5, 150, 105, 0.25);
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }

    @media (max-width: 720px) {
        .form-grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="report-hero" id="createBanner">
    <div>
        <span class="brand-pill">Item Submission Portal</span>
        <h2 style="margin: 6px 0 4px; font-size: 1.42rem; font-weight: 800;">Report Lost or Found Item</h2>
        <p style="margin: 0; font-size: 0.86rem; color: #f5d0fe;">
            Fill in clear item details so campus users and faculty can verify and process claims quickly.
        </p>
    </div>

    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <button type="button" class="btn-light" onclick="toggleDarkLightMode()">Dark / Light</button>
        <button type="button" class="btn-light" onclick="cycleCreateGradient()">Change Gradient</button>
        <a href="{{ route('lost-found.index') }}" class="btn-light">Back to Records</a>
    </div>
</div>

<div class="report-form-card">
    <form method="POST" action="{{ route('lost-found.store') }}" id="createItemForm">
        @csrf

        <div style="margin-bottom: 16px;">
            <label for="title">Item Title</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}"
                   placeholder="e.g. Vivo Y11 Smartphone (Red Case)" required style="width: 100%;">
        </div>

        <div class="form-grid-2">
            <div>
                <label>Report Type</label>
                <div class="type-pill-group">
                    <button type="button" id="pillLost"
                            class="type-pill {{ old('type', 'lost') === 'lost' ? 'active-lost' : '' }}"
                            onclick="setReportType('lost')">
                        Lost Item
                    </button>
                    <button type="button" id="pillFound"
                            class="type-pill {{ old('type') === 'found' ? 'active-found' : '' }}"
                            onclick="setReportType('found')">
                        Found Item
                    </button>
                </div>
                <select name="type" id="typeSelect" required style="width: 100%; margin-top: 6px;" onchange="setReportType(this.value)">
                    <option value="lost" @selected(old('type', 'lost') === 'lost')>Lost</option>
                    <option value="found" @selected(old('type') === 'found')>Found</option>
                </select>
            </div>

            <div>
                <label for="category">Category</label>
                <select name="category" id="category" required style="width: 100%;">
                    @foreach(['Electronics', 'ID & Cards', 'Bags & Wallets', 'Books & Notes', 'Keys & Accessories', 'Others'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', 'Electronics') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-grid-2">
            <div>
                <label for="location">Location</label>
                <input type="text" name="location" id="location" value="{{ old('location') }}"
                       placeholder="e.g. CatSU Main Campus" required style="width: 100%;">
            </div>

            <div>
                <label for="incident_date">Incident Date</label>
                <input type="date" name="incident_date" id="incident_date"
                       value="{{ old('incident_date', now()->toDateString()) }}" required style="width: 100%;">
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="public_description">Public Description</label>
            <textarea name="public_description" id="public_description" rows="4"
                      placeholder="Visible details only (color, brand, general area)..." style="width: 100%;">{{ old('public_description') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <button type="submit" class="btn-grad" style="padding: 11px 22px;">Save Item Report</button>
            <a href="{{ route('lost-found.index') }}" class="btn-light" style="padding: 11px 18px;">Cancel</a>
        </div>
    </form>
</div>

<script>
const createGradients = [
    'linear-gradient(135deg, #3b0764 0%, #6d28d9 48%, #a21caf 80%, #db2777 100%)',
    'linear-gradient(135deg, #4c1d95 0%, #7c3aed 50%, #ec4899 100%)',
    'linear-gradient(135deg, #1e1b4b 0%, #6d28d9 52%, #c026d3 100%)'
];
let createGradIdx = 0;

function cycleCreateGradient() {
    createGradIdx = (createGradIdx + 1) % createGradients.length;
    const banner = document.getElementById('createBanner');
    if (banner) {
        banner.style.background = createGradients[createGradIdx];
    }
}

function setReportType(type) {
    const select = document.getElementById('typeSelect');
    const pillLost = document.getElementById('pillLost');
    const pillFound = document.getElementById('pillFound');

    if (select) select.value = type;
    if (pillLost) pillLost.classList.toggle('active-lost', type === 'lost');
    if (pillFound) pillFound.classList.toggle('active-found', type === 'found');
}
</script>
@endsection