<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group 6 | Lost &amp; Found System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --grad-purple-dark: linear-gradient(160deg, #1e0b36 0%, #3b0764 48%, #581c87 100%);
            --grad-purple-main: linear-gradient(135deg, #4c1d95 0%, #7e22ce 52%, #a21caf 100%);
            --grad-purple-alt: linear-gradient(135deg, #6d28d9 0%, #c026d3 55%, #e11d48 100%);
            --grad-bg: radial-gradient(circle at top left, rgba(126, 34, 206, 0.16), transparent 42%),
                       radial-gradient(circle at bottom right, rgba(192, 38, 211, 0.14), transparent 45%),
                       #faf5ff;
            --surface: #ffffff;
            --surface-soft: linear-gradient(135deg, #ffffff 0%, #faf5ff 60%, #f3e8ff 100%);
            --text: #1e1b4b;
            --muted: #6b7280;
            --border: #c084fc;
            --input-bg: #ffffff;
            --input-border: #d8b4fe;
            --ring: rgba(126, 34, 206, 0.24);
            --btn-light-bg: #faf5ff;
            --btn-light-text: #3b0764;
            --btn-light-border: #c084fc;
        }

        body.dark-mode {
            --grad-bg: radial-gradient(circle at top left, rgba(147, 51, 234, 0.25), transparent 45%),
                       radial-gradient(circle at bottom right, rgba(219, 39, 119, 0.2), transparent 45%),
                       #0f071d;
            --surface: #1a0d2e;
            --surface-soft: linear-gradient(135deg, #1f1038 0%, #2b134d 60%, #38155e 100%);
            --text: #f5d0fe;
            --muted: #c4b5fd;
            --border: #9333ea;
            --input-bg: #120824;
            --input-border: #7e22ce;
            --ring: rgba(217, 70, 239, 0.35);
            --btn-light-bg: #2e1065;
            --btn-light-text: #f5d0fe;
            --btn-light-border: #a855f7;
        }

        * {
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            margin: 0;
            background: var(--grad-bg);
            color: var(--text);
            min-height: 100vh;
            transition: background 0.25s ease, color 0.25s ease;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 268px;
            background: var(--grad-purple-dark);
            color: #fff;
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 8px 0 32px rgba(59, 7, 100, 0.25);
            border-right: 1.5px solid rgba(216, 180, 254, 0.3);
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .brand-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1.5px solid rgba(216, 180, 254, 0.38);
            border-radius: 16px;
            padding: 14px;
            backdrop-filter: blur(8px);
        }

        .brand-pill {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            background: rgba(233, 213, 255, 0.22);
            border: 1px solid rgba(233, 213, 255, 0.38);
            padding: 3px 9px;
            border-radius: 999px;
            margin-bottom: 6px;
            color: #ffffff;
        }

        .brand-title {
            font-weight: 800;
            font-size: 1.05rem;
            line-height: 1.25;
        }

        .brand-sub {
            font-size: 0.78rem;
            color: #e9d5ff;
            margin-top: 3px;
        }

        .nav-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #e9d5ff;
            margin: 22px 0 10px 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #f3e8ff;
            text-decoration: none;
            padding: 11px 14px;
            border-radius: 12px;
            margin-bottom: 6px;
            border: 1px solid transparent;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.38), rgba(217, 70, 239, 0.38));
            border-color: rgba(233, 213, 255, 0.45);
            color: #fff;
            font-weight: 700;
            transform: translateX(2px);
        }

        .nav-link:active,
        .nav-link.is-clicked {
            background: var(--grad-purple-alt);
            transform: scale(0.98);
        }

        .user-box {
            background: rgba(30, 11, 54, 0.65);
            border: 1.5px solid rgba(216, 180, 254, 0.35);
            border-radius: 16px;
            padding: 14px;
            font-size: 0.84rem;
        }

        .role-chip {
            display: inline-block;
            margin-top: 6px;
            margin-bottom: 12px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            background: linear-gradient(135deg, #f3e8ff, #e879f9);
            color: #3b0764;
        }

        .main-content {
            flex: 1;
            padding: 28px 32px;
            max-width: 100%;
            overflow-x: hidden;
        }

        .main-content.guest-mode {
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .banner {
            background: var(--grad-purple-main);
            color: #fff;
            border: 2px solid rgba(240, 171, 252, 0.55);
            border-radius: 22px;
            padding: 24px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            box-shadow: 0 14px 32px rgba(107, 33, 168, 0.25);
            margin-bottom: 22px;
            transition: background 0.25s ease, transform 0.15s ease;
        }

        .card {
            background: var(--surface-soft);
            border: 2px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 12px 28px rgba(88, 28, 135, 0.1);
            margin-bottom: 20px;
        }

        .btn-grad {
            background: var(--grad-purple-main);
            color: #fff;
            border: 1.5px solid rgba(240, 171, 252, 0.5);
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.88rem;
            box-shadow: 0 6px 18px rgba(126, 34, 206, 0.3);
            transition: all 0.18s ease;
        }

        .btn-grad:hover {
            transform: translateY(-1px);
            box-shadow: 0 9px 22px rgba(147, 51, 234, 0.4);
        }

        .btn-grad:active,
        .btn-grad.is-clicked {
            background: var(--grad-purple-alt);
            border-color: #fbcfe8;
            transform: scale(0.97);
        }

        .btn-light {
            background: var(--btn-light-bg);
            color: var(--btn-light-text);
            border: 1.5px solid var(--btn-light-border);
            padding: 9px 14px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.18s ease;
        }

        .btn-light:hover {
            filter: brightness(0.97);
            border-color: #c026d3;
        }

        .btn-light:active,
        .btn-light.is-clicked {
            background: var(--grad-purple-main);
            color: #ffffff;
            border-color: #f0abfc;
            transform: scale(0.97);
        }

        .btn-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: 1.5px solid #fecaca;
            padding: 8px 13px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .btn-danger:active,
        .btn-danger.is-clicked {
            background: linear-gradient(135deg, #be123c 0%, #9f1239 100%);
            color: #fff;
            transform: scale(0.97);
        }

        label {
            font-size: 0.82rem;
            font-weight: 800;
            color: var(--text);
            display: inline-block;
            margin-bottom: 6px;
        }

        input, select, textarea {
            padding: 10px 13px;
            border: 1.5px solid var(--input-border);
            border-radius: 12px;
            font-size: 0.88rem;
            background: var(--input-bg);
            color: var(--text);
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.2s ease;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #c026d3;
            box-shadow: 0 0 0 3px var(--ring);
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 12px; border-bottom: 1px solid rgba(192, 132, 252, 0.25); text-align: left; font-size: 0.88rem; vertical-align: top; }
        th { color: #581c87; font-size: 0.74rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; background: #faf5ff; }

        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; }
        .badge-lost { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
        .badge-found { background: #d1fae5; color: #047857; border: 1px solid #6ee7b7; }
        .badge-status { background: linear-gradient(135deg, rgba(126, 34, 206, 0.16), rgba(192, 38, 211, 0.2)); color: var(--text); border: 1px solid #c084fc; }

        .alert-success { background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%); border: 1.5px solid #a855f7; color: #4c1d95; padding: 12px 16px; border-radius: 13px; margin-bottom: 18px; font-weight: 600; font-size: 0.88rem; }
        .alert-error { background: #fef2f2; border: 1.5px solid #f87171; color: #991b1b; padding: 12px 16px; border-radius: 13px; margin-bottom: 18px; font-weight: 600; font-size: 0.88rem; }

        @media (max-width: 900px) {
            .app-shell { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; }
            .main-content { padding: 18px; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    @auth
    <aside class="sidebar">
        <div>
            <div class="brand-card">
                <div class="brand-pill">Campus Portal</div>
                <div class="brand-title">GROUP 6 | LOST &amp; FOUND</div>
                <div class="brand-sub">Item Tracking &amp; Claim Verification</div>
            </div>

            <div class="nav-label">Workspace</div>
            <a href="{{ route('lost-found.index') }}" class="nav-link {{ request()->routeIs('lost-found.index') ? 'active' : '' }}">
                <span>Available Records</span>
            </a>
            <a href="{{ route('lost-found.create') }}" class="nav-link {{ request()->routeIs('lost-found.create') ? 'active' : '' }}">
                <span>Report Lost / Found</span>
            </a>

            <div class="nav-label">Appearance</div>
            <button type="button" class="btn-light" style="width: 100%;" id="themeModeBtn" onclick="toggleDarkLightMode()">
                Dark Mode
            </button>
        </div>

        <div class="user-box">
            <div style="font-weight: 700; font-size: 0.9rem;">{{ auth()->user()->name }}</div>
            <div style="font-size: 0.76rem; color: #e9d5ff;">{{ auth()->user()->email }}</div>
            <div class="role-chip">{{ auth()->user()->role }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-light" style="width: 100%;">Logout</button>
            </form>
        </div>
    </aside>
    @endauth

    <main class="main-content @guest guest-mode @endguest">
        <div style="width: 100%; max-width: @guest 980px @else 1240px @endguest; margin: 0 auto;">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script>
function applySavedTheme() {
    const isDark = localStorage.getItem('lf_theme_mode') === 'dark';
    document.body.classList.toggle('dark-mode', isDark);
    const btn = document.getElementById('themeModeBtn');
    if (btn) {
        btn.textContent = isDark ? 'Light Mode' : 'Dark Mode';
    }
}

function toggleDarkLightMode() {
    const nextDark = !document.body.classList.contains('dark-mode');
    localStorage.setItem('lf_theme_mode', nextDark ? 'dark' : 'light');
    applySavedTheme();
}

applySavedTheme();

document.addEventListener('click', function (e) {
    const target = e.target.closest('button, a.btn-grad, a.btn-light, .nav-link, .monitor-card, .type-pill');
    if (!target) return;

    target.classList.add('is-clicked');
    setTimeout(() => {
        target.classList.remove('is-clicked');
    }, 320);
});
</script>
</body>
</html>