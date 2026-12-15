<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SI-PKOM</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <script>
        // Terapkan tema tersimpan sebelum halaman ditampilkan.
        const savedTheme = localStorage.getItem('sipkom-theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            color-scheme: light;
            --bg: #f5f6fa;
            --surface: #ffffff;
            --surface-hover: #fff0f1;
            --text: #252735;
            --muted: #85899a;
            --border: #e9eaf0;
            --primary: #bd1e2d;
            --primary-dark: #991b2b;
            --shadow: 0 8px 25px rgba(30, 35, 60, .05);
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --bg: #11131c;
            --surface: #1b1e2b;
            --surface-hover: #30202a;
            --text: #f2f2f7;
            --muted: #a1a5b5;
            --border: #303343;
            --primary: #e04454;
            --primary-dark: #b91c2b;
            --shadow: 0 8px 25px rgba(0, 0, 0, .15);
        }

        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            transition: background .3s ease, color .3s ease;
        }

        a { text-decoration: none; }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 250px;
            height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            z-index: 10;
            transition: background .3s ease, border-color .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 25px;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: linear-gradient(145deg, #d52b3c, #a80e20);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 900;
            box-shadow: 0 5px 13px rgba(189, 30, 45, .25);
            flex-shrink: 0;
        }

        .brand-logo span {
            font-size: 17px;
            margin-left: -2px;
            transform: translateY(2px);
        }

        .brand h2 {
            color: var(--primary);
            font-size: 20px;
            letter-spacing: -.7px;
        }

        .brand small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .menu-title {
            font-size: 10px;
            color: var(--muted);
            font-weight: 800;
            letter-spacing: 1.2px;
            margin: 27px 10px 12px;
            text-transform: uppercase;
        }

        .nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 13px;
            margin-bottom: 6px;
            border-radius: 10px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            overflow: hidden;
            transition: all .25s ease;
        }

        .nav-link::before {
            content: "";
            position: absolute;
            left: 0;
            top: 20%;
            height: 60%;
            width: 3px;
            border-radius: 5px;
            background: var(--primary);
            transform: scaleY(0);
            transition: transform .25s ease;
        }

        .nav-link:hover {
            color: var(--primary);
            background: var(--surface-hover);
            transform: translateX(5px);
            box-shadow: 0 4px 13px rgba(189, 30, 45, .07);
        }

        .nav-link.active {
            color: var(--primary);
            background: var(--surface-hover);
            font-weight: 700;
        }

        .nav-link.active::before {
            transform: scaleY(1);
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
            transition: transform .25s ease;
        }

        .nav-link:hover .nav-icon {
            transform: scale(1.2);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 15px;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            min-height: 72px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 35px;
            transition: background .3s ease, border-color .3s ease;
        }

        .topbar h3 {
            font-size: 17px;
            font-weight: 750;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .theme-toggle {
            width: 40px;
            height: 40px;
            border: 1px solid var(--border);
            background: var(--bg);
            color: var(--text);
            border-radius: 11px;
            cursor: pointer;
            font-size: 18px;
            transition: all .25s ease;
        }

        .theme-toggle:hover {
            transform: rotate(12deg) scale(1.08);
            border-color: var(--primary);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
        }

        .user-info small {
            color: var(--muted);
        }

        .avatar {
            width: 39px;
            height: 39px;
            background: linear-gradient(145deg, #d52b3c, #a80e20);
            color: white;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .content {
            padding: 32px 35px;
        }

        .welcome {
            background: linear-gradient(115deg, #a91425, #df3d50);
            color: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 28px;
            box-shadow: 0 10px 25px rgba(189, 30, 45, .14);
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: "S";
            position: absolute;
            right: 35px;
            top: -35px;
            font-size: 150px;
            font-weight: 900;
            opacity: .07;
            transform: rotate(-10deg);
        }

        .welcome h1 {
            font-size: 24px;
            margin-bottom: 9px;
            position: relative;
            z-index: 1;
        }

        .welcome p {
            font-size: 14px;
            opacity: .92;
            position: relative;
            z-index: 1;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 17px;
            font-weight: 750;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .stat-card, .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 21px;
            box-shadow: var(--shadow);
            transition: transform .25s ease, background .3s ease, border-color .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card small {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .stat-card h2 {
            font-size: 29px;
            margin-top: 12px;
            color: var(--text);
            font-weight: 800;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .panel-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 18px;
        }

        .panel h3 {
            font-size: 15px;
            margin-bottom: 17px;
        }

        .empty {
            padding: 22px 10px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .item {
            padding: 13px 0;
            border-top: 1px solid var(--border);
        }

        .item strong { font-size: 13px; }
        .item p { color: var(--muted); font-size: 12px; margin-top: 5px; }

        .logout-btn {
            width: 100%;
            padding: 12px;
            background: var(--surface-hover);
            color: var(--primary);
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 700;
            transition: all .25s ease;
        }

        .logout-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .user-profile-link {
            text-decoration: none;
            color: var(--text);
            cursor: pointer;
            padding: 7px 10px;
            border-radius: 12px;
            transition: background .25s ease, transform .25s ease;
        }

        .user-profile-link:hover {
            background: var(--surface-hover);
            transform: translateY(-2px);
        }

        .user-profile-link:hover strong {
            color: var(--primary);
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            overflow: hidden;
            background: linear-gradient(145deg, #d52b3c, #a80e20);
            color: white;
            display: grid;
            place-items: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media(max-width: 1050px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .panel-grid { grid-template-columns: 1fr; }
        }

        @media(max-width: 700px) {
            .sidebar { width: 70px; padding: 18px 9px; }
            .brand { justify-content: center; padding: 0 0 20px; }
            .brand > div:last-child, .menu-title, .nav-text,
            .logout-text { display: none; }
            .nav-link { justify-content: center; padding: 12px 5px; }
            .nav-icon { width: auto; }
            .main { margin-left: 70px; }
            .topbar { padding: 12px 15px; }
            .content { padding: 22px 15px; }
            .stats { gap: 10px; }
            .stat-card { padding: 15px; }
            .welcome { padding: 22px; }
            .welcome h1 { font-size: 20px; }
            .topbar-actions { gap: 10px; }
        }
    </style>
    @stack('styles')
</head>

<body>
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">S<span>›</span></div>
            <div>
                <h2>SI-PKOM</h2>
                <small>Career & Competency Center</small>
            </div>
        </div>

        @yield('sidebar')

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    ↪ <span class="logout-text">Keluar dari Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <h3>@yield('page-heading')</h3>

            <div class="topbar-actions">
                <button
                    type="button"
                    class="theme-toggle"
                    id="themeToggle"
                    aria-label="Ganti tema"
                    title="Ganti mode terang/gelap"
                >🌙</button>

                <a href="{{ route('settings.edit') }}" class="user-info user-profile-link">
                    <div>
                        <strong>{{ auth()->user()->name }}</strong><br>
                        <small>{{ ucfirst(auth()->user()->role) }}</small>
                    </div>

                    <div class="avatar">
                        @if(auth()->user()->avatar_path)
                            <img
                                src="{{ asset('storage/' . auth()->user()->avatar_path) }}"
                                alt="Foto profil"
                            >
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>
                </a>
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>
    </main>

    <script>
        const themeToggle = document.getElementById('themeToggle');

        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('sipkom-theme', theme);

            themeToggle.textContent = theme === 'dark' ? '☀️' : '🌙';
            themeToggle.title = theme === 'dark'
                ? 'Aktifkan mode terang'
                : 'Aktifkan mode gelap';
        }

        applyTheme(localStorage.getItem('sipkom-theme') || 'light');

        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme');
            applyTheme(current === 'dark' ? 'light' : 'dark');
        });

        // Animasi angka statistik selama tepat 1 detik.
        document.querySelectorAll('.count-up').forEach(element => {
            const target = Number(element.dataset.count) || 0;
            const duration = 1000;
            const startTime = performance.now();

            function animateNumber(now) {
                const progress = Math.min((now - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                element.textContent = Math.floor(target * eased).toLocaleString('id-ID');

                if (progress < 1) {
                    requestAnimationFrame(animateNumber);
                } else {
                    element.textContent = target.toLocaleString('id-ID');
                }
            }

            element.textContent = '0';
            requestAnimationFrame(animateNumber);
        });
    </script>
    @stack('scripts')
</body>
</html>
