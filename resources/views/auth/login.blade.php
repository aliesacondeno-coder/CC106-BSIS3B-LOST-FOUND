@extends('layouts.gradient')

@section('content')
<style>
    .auth-split {
        display: grid;
        grid-template-columns: 1.08fr 1fr;
        background: var(--surface);
        border-radius: 26px;
        overflow: hidden;
        border: 2px solid rgba(192, 132, 252, 0.75);
        box-shadow: 0 22px 48px rgba(59, 7, 100, 0.18);
    }

    .auth-visual {
        background: linear-gradient(155deg, #2e1065 0%, #581c87 52%, #7e22ce 100%);
        color: #ffffff;
        padding: 34px 32px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        border-right: 2px solid rgba(216, 180, 254, 0.55);
        transition: background 0.3s ease;
    }

    .orb-1 {
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(216, 180, 254, 0.22), transparent 72%);
        border: 1.5px solid rgba(233, 213, 255, 0.2);
        top: -75px;
        right: -75px;
        pointer-events: none;
    }

    .orb-2 {
        position: absolute;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        border: 1.5px dashed rgba(233, 213, 255, 0.32);
        bottom: 65px;
        right: -45px;
        pointer-events: none;
    }

    .lf-hero-title {
        margin: 14px 0 10px;
        font-size: 2.05rem;
        font-weight: 800;
        line-height: 1.12;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .lf-hero-desc {
        margin: 0 0 22px;
        font-size: 0.94rem;
        line-height: 1.55;
        color: #f3e8ff;
        max-width: 96%;
    }

    .lf-role-cards {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .lf-role-panel {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.12) 0%, rgba(216, 180, 254, 0.08) 100%);
        border: 1.5px solid rgba(233, 213, 255, 0.45);
        border-left: 4px solid #e879f9;
        border-radius: 18px;
        padding: 15px 18px;
        backdrop-filter: blur(8px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16);
        cursor: pointer;
        transition: all 0.22s ease;
    }

    .lf-role-panel:hover,
    .lf-role-panel.highlighted {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.18) 0%, rgba(216, 180, 254, 0.14) 100%);
        border-color: #f3e8ff;
        border-left-color: #ffffff;
        transform: translateY(-2px);
    }

    .lf-role-panel strong {
        color: #ffffff;
        font-weight: 800;
    }

    .lf-role-panel-text {
        font-size: 0.88rem;
        line-height: 1.48;
        color: #f5d0fe;
        margin: 0;
    }

    .auth-form-pane {
        padding: 34px 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: var(--surface-soft);
    }

    .role-selector-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 16px;
    }

    .role-option-btn {
        border: 1.5px solid #c084fc;
        background: var(--input-bg);
        border-radius: 14px;
        padding: 12px 13px;
        text-align: left;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .role-option-btn:hover {
        border-color: #9333ea;
    }

    .role-option-btn.active {
        border-color: #e9d5ff;
        background: linear-gradient(135deg, #5b21b6 0%, #7e22ce 60%, #9333ea 100%);
        box-shadow: 0 8px 18px rgba(107, 33, 168, 0.24);
    }

    .role-option-btn.active .role-option-title,
    .role-option-btn.active .role-option-desc {
        color: #ffffff;
    }

    .role-option-title {
        font-weight: 800;
        font-size: 0.9rem;
        color: var(--text);
    }

    .role-option-desc {
        font-size: 0.74rem;
        color: var(--muted);
        margin-top: 2px;
    }

    .auth-form-pane input[type="email"],
    .auth-form-pane input[type="password"] {
        border: 1.5px solid #c084fc;
    }

    @media (max-width: 840px) {
        .auth-split {
            grid-template-columns: 1fr;
        }
        .auth-visual {
            border-right: none;
            border-bottom: 2px solid rgba(216, 180, 254, 0.55);
        }
    }
</style>

<div class="auth-split">
    <div class="auth-visual" id="loginVisualPane">
        <div class="orb-1"></div>
        <div class="orb-2"></div>

        <div style="position: relative; z-index: 1;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;">
                <span class="brand-pill">Group 6 Project</span>
                <div style="display: flex; gap: 6px;">
                    <button type="button" class="btn-light" style="padding: 5px 10px; font-size: 0.72rem;" onclick="toggleDarkLightMode()">
                        Dark / Light
                    </button>
                    <button type="button" class="btn-light" style="padding: 5px 10px; font-size: 0.72rem;" onclick="cycleLoginGradient()">
                        Gradient
                    </button>
                </div>
            </div>

            <h1 class="lf-hero-title">Lost &amp; Found Management System</h1>
            <p class="lf-hero-desc">
                Report lost or found items, submit ownership proof for found items, and track claim approvals with live status updates.
            </p>

            <div class="lf-role-cards">
                <div class="lf-role-panel highlighted" id="infoPanelStudent" onclick="selectRole('student')">
                    <p class="lf-role-panel-text">
                        <strong>Student:</strong> Report items, browse records, claim found items, and receive approval notifications.
                    </p>
                </div>

                <div class="lf-role-panel" id="infoPanelFaculty" onclick="selectRole('faculty')">
                    <p class="lf-role-panel-text">
                        <strong>Faculty:</strong> Verify reports, inspect ownership proof, approve/reject claims, and update status to Returned or Closed.
                    </p>
                </div>
            </div>
        </div>

        <div style="position: relative; z-index: 1; display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 0.75rem; color: #e9d5ff; font-weight: 600; border-top: 1.5px solid rgba(233, 213, 255, 0.35); padding-top: 12px; margin-top: 20px;">
            <span>Soft Violet &bull; Lavender &bull; Plum</span>
            <span>Student &amp; Faculty Portal</span>
        </div>
    </div>

    <div class="auth-form-pane">
        <h2 style="margin: 0 0 4px; font-size: 1.42rem; font-weight: 800; color: var(--text);">Sign In</h2>
        <p style="margin: 0 0 18px; font-size: 0.86rem; color: var(--muted);">Select Student or Faculty to continue.</p>

        <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
            @csrf
            <label>Select Role</label>
            <div class="role-selector-grid">
                <button type="button" class="role-option-btn {{ old('role', 'student') === 'student' ? 'active' : '' }}" id="btnRoleStudent" onclick="selectRole('student')">
                    <div class="role-option-title">Student</div>
                    <div class="role-option-desc">Report, claim &amp; get alerts</div>
                </button>
                <button type="button" class="role-option-btn {{ old('role') === 'faculty' ? 'active' : '' }}" id="btnRoleFaculty" onclick="selectRole('faculty')">
                    <div class="role-option-title">Faculty</div>
                    <div class="role-option-desc">Verify &amp; manage status</div>
                </button>
            </div>
            <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'student') }}">

            <div style="margin-bottom: 12px;">
                <label for="emailInput">Email Address</label>
                <input type="email" name="email" id="emailInput" value="{{ old('email') }}" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 18px;">
                <label for="passwordInput">Password</label>
                <input type="password" name="password" id="passwordInput" required style="width: 100%;">
            </div>

            <button type="submit" class="btn-grad" style="width: 100%; padding: 11px 18px; margin-bottom: 12px;">Sign In</button>
        </form>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 16px;">
            <button type="button" class="btn-light" onclick="fillDemo('student')">Fill Student</button>
            <button type="button" class="btn-light" onclick="fillDemo('faculty')">Fill Faculty</button>
        </div>

        <div style="text-align: center; font-size: 0.85rem; color: var(--muted);">
            No account yet? <a href="{{ route('register') }}" style="color: #9333ea; font-weight: 800; text-decoration: none;">Register</a>
        </div>
    </div>
</div>

<script>
const loginGradients = [
    'linear-gradient(155deg, #2e1065 0%, #581c87 52%, #7e22ce 100%)',
    'linear-gradient(155deg, #3b0764 0%, #6d28d9 52%, #9333ea 100%)',
    'linear-gradient(155deg, #1e1b4b 0%, #5b21b6 54%, #7e22ce 100%)'
];

let loginGradIdx = 0;

function cycleLoginGradient() {
    loginGradIdx = (loginGradIdx + 1) % loginGradients.length;
    const pane = document.getElementById('loginVisualPane');
    if (pane) {
        pane.style.background = loginGradients[loginGradIdx];
    }
}

function selectRole(role) {
    document.getElementById('roleInput').value = role;
    document.getElementById('btnRoleStudent').classList.toggle('active', role === 'student');
    document.getElementById('btnRoleFaculty').classList.toggle('active', role === 'faculty');

    const studentPanel = document.getElementById('infoPanelStudent');
    const facultyPanel = document.getElementById('infoPanelFaculty');
    if (studentPanel) studentPanel.classList.toggle('highlighted', role === 'student');
    if (facultyPanel) facultyPanel.classList.toggle('highlighted', role === 'faculty');
}

function fillDemo(role) {
    selectRole(role);
    document.getElementById('emailInput').value = role === 'faculty'
        ? 'faculty@catsu.edu.ph'
        : 'student@catsu.edu.ph';
    document.getElementById('passwordInput').value = 'password123';
}
</script>
@endsection