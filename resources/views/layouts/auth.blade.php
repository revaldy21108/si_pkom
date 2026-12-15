<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#b91c2b">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <title>@yield('title') - SI-PKOM</title>

    <script>
        (() => {
            const theme = localStorage.getItem('sipkom-theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #bd1e2d;
            --primary-dark: #941525;
            --bg: #f5f6fa;
            --surface: #ffffff;
            --text: #202333;
            --muted: #777d8e;
            --border: #e5e7ee;
            --input: #fafbfc;
            --shadow: 0 20px 65px rgba(20, 25, 45, .09);
        }

        html[data-theme="dark"] {
            --bg: #10121b;
            --surface: #1b1e2b;
            --text: #f2f3f8;
            --muted: #a1a5b5;
            --border: #343849;
            --input: #252938;
            --shadow: 0 20px 65px rgba(0, 0, 0, .28);
        }

        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            transition: background .3s, color .3s;
        }

        .auth-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(460px, .95fr);
        }

        /* LEFT CAMPUS PANEL */

        .campus-panel {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
            padding: 65px;
            color: white;
            background:
                linear-gradient(
                    180deg,
                    rgba(20, 12, 20, .12) 0%,
                    rgba(40, 8, 18, .35) 40%,
                    rgba(67, 5, 19, .92) 100%
                ),
                url('/images/fpmipa-campus.jpg') center / cover no-repeat,
                #681725;
        }

        .campus-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(255,255,255,.18),
                    transparent 35%
                );
            pointer-events: none;
        }

        .campus-panel::after {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            top: -190px;
            right: -150px;
            box-shadow:
                0 0 0 35px rgba(255,255,255,.035),
                0 0 0 75px rgba(255,255,255,.025);
        }

        .campus-content {
            position: relative;
            z-index: 2;
            max-width: 590px;
            animation: revealLeft .9s ease both;
        }

        .campus-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 45px;
        }

        .campus-logo {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            background: linear-gradient(145deg, #ffffff, #f1f1f1);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 0 8px 22px rgba(0, 0, 0, .22);
            overflow: hidden;
        }

        .logo-letter {
            color: #c8102e;
            font-size: 31px;
            font-weight: 900;
            font-family: Arial, sans-serif;
            line-height: 1;
            transform: translateX(-2px);
        }

        .logo-arrow {
            color: #c8102e;
            font-size: 18px;
            font-weight: 900;
            position: absolute;
            right: 8px;
            bottom: 7px;
        }

        .campus-brand strong {
            font-size: 19px;
            letter-spacing: 1.5px;
        }

        .campus-brand small {
            display: block;
            margin-top: 4px;
            font-size: 10px;
            letter-spacing: 2px;
            opacity: .75;
        }

        .campus-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 30px;
            background: rgba(255,255,255,.12);
            backdrop-filter: blur(10px);
            font-size: 11px;
            letter-spacing: 1.2px;
            margin-bottom: 23px;
        }

        .campus-content h1 {
            font-size: clamp(34px, 4vw, 55px);
            line-height: 1.12;
            letter-spacing: -1.8px;
            max-width: 570px;
            margin-bottom: 20px;
        }

        .campus-content h1 span {
            color: #ffb9c0;
        }

        .campus-content > p {
            font-size: 15px;
            line-height: 1.85;
            color: rgba(255,255,255,.82);
            max-width: 480px;
        }

        .campus-bottom {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 43px;
            font-size: 12px;
            color: rgba(255,255,255,.8);
        }

        .campus-line {
            width: 38px;
            height: 2px;
            background: #ff9da9;
        }

        /* RIGHT FORM PANEL */

        .auth-side {
            min-height: 100vh;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 75px 55px 35px;
            background: var(--bg);
        }

        .auth-theme-toggle {
            position: absolute;
            top: 25px;
            right: 28px;
            width: 43px;
            height: 43px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            color: var(--text);
            cursor: pointer;
            font-size: 18px;
            transition: .25s;
        }

        .auth-theme-toggle:hover {
            transform: rotate(12deg) scale(1.07);
            border-color: var(--primary);
        }

        .auth-container {
            width: 100%;
            max-width: 440px;
            animation: revealRight .75s ease both;
        }

        .mobile-brand {
            display: none;
        }

        .auth-heading {
            margin-bottom: 29px;
        }

        .auth-heading h2 {
            font-size: 29px;
            letter-spacing: -.7px;
            margin-bottom: 9px;
        }

        .auth-heading p {
            font-size: 13px;
            line-height: 1.7;
            color: var(--muted);
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input, select {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border);
            border-radius: 11px;
            font-size: 13px;
            outline: none;
            background: var(--input);
            color: var(--text);
            transition: .2s;
        }

        input:focus, select:focus {
            border-color: var(--primary);
            background: var(--surface);
            box-shadow: 0 0 0 4px rgba(189,30,45,.09);
        }

        input::placeholder {
            color: #9a9eaa;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #d52b3c, #a80e20);
            color: white;
            border: none;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 750;
            cursor: pointer;
            margin-top: 25px;
            box-shadow: 0 9px 20px rgba(189,30,45,.2);
            transition: .25s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 13px 27px rgba(189,30,45,.28);
        }

        .footer-text {
            text-align: center;
            font-size: 12px;
            color: var(--muted);
            margin-top: 25px;
        }

        a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: var(--muted);
        }

        .back-home:hover {
            color: var(--primary);
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            padding: 13px 15px;
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .auth-bottom {
            margin-top: 38px;
            font-size: 10px;
            color: var(--muted);
            text-align: center;
        }

        /* DARK MODE */

        html[data-theme="dark"] .auth-side {
            background:
                radial-gradient(
                    circle at 80% 15%,
                    rgba(189,30,45,.08),
                    transparent 35%
                ),
                var(--bg);
        }

        html[data-theme="dark"] .alert {
            background: #3b2028;
            color: #ffb7c0;
            border-color: #63303a;
        }

        /* ANIMATIONS */

        @keyframes revealLeft {
            from {
                opacity: 0;
                transform: translateX(-25px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes revealRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* RESPONSIVE */

        @media(max-width: 1000px) {
            .auth-page {
                grid-template-columns: .85fr 1fr;
            }

            .campus-panel {
                padding: 38px;
            }

            .auth-side {
                padding-left: 35px;
                padding-right: 35px;
            }
        }

        @media(max-width: 760px) {
            .auth-page {
                display: block;
            }

            .campus-panel {
                min-height: 250px;
                padding: 30px 25px;
                align-items: flex-end;
            }

            .campus-brand {
                margin-bottom: 23px;
            }

            .campus-content h1 {
                font-size: 31px;
            }

            .campus-content > p {
                font-size: 12px;
            }

            .campus-bottom {
                margin-top: 18px;
            }

            .auth-side {
                min-height: auto;
                padding: 55px 25px 35px;
            }

            .auth-theme-toggle {
                top: 17px;
                right: 18px;
            }

            .auth-container {
                max-width: 480px;
            }

            .auth-heading h2 {
                font-size: 25px;
            }
        }

        @media(max-width: 400px) {
            .campus-panel {
                min-height: 220px;
            }

            .campus-content h1 {
                font-size: 27px;
            }

            .auth-side {
                padding-left: 20px;
                padding-right: 20px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    <div class="auth-page">

        <section class="campus-panel">
            <div class="campus-content">

                <div class="campus-brand">
                    <div class="campus-logo">
                        <span class="logo-letter">S</span>
                        <span class="logo-arrow">›</span>
                    </div>

                    <div>
                        <strong>SI-PKOM</strong>
                        <small>CAREER & COMPETENCY CENTER</small>
                    </div>
                </div>

                <div class="campus-tag">
                    <span>✦</span>
                    PENDIDIKAN ILMU KOMPUTER
                </div>

                <h1>
                    Bangun Masa Depan.
                    <span>Temukan Potensimu.</span>
                </h1>

                <p>
                    Platform pusat karier dan pengembangan kompetensi
                    mahasiswa untuk menghubungkan potensi, pengalaman,
                    dan peluang profesional.
                </p>

                <div class="campus-bottom">
                    <span class="campus-line"></span>
                    <span>FPMIPA · UNIVERSITAS PENDIDIKAN INDONESIA</span>
                </div>

            </div>
        </section>

        <main class="auth-side">

            <button
                type="button"
                class="auth-theme-toggle"
                id="authThemeToggle"
                aria-label="Ganti tema"
                title="Ganti mode terang atau gelap"
            >🌙</button>

            <div class="auth-container">

                <div class="mobile-brand">
                    <div class="campus-logo">
                        <span class="logo-letter">S</span>
                        <span class="logo-arrow">›</span>
                    </div>
                    <strong>SI-PKOM</strong>
                </div>

                @yield('content')

                <div class="auth-bottom">
                    © {{ date('Y') }} SI-PKOM · Sistem Informasi Pusat Karier
                </div>

            </div>
        </main>

    </div>

    <script>
        const authThemeToggle = document.getElementById('authThemeToggle');

        function updateAuthTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('sipkom-theme', theme);

            authThemeToggle.textContent =
                theme === 'dark' ? '☀️' : '🌙';
        }

        updateAuthTheme(
            localStorage.getItem('sipkom-theme') || 'light'
        );

        authThemeToggle.addEventListener('click', () => {
            const current =
                document.documentElement.getAttribute('data-theme');

            updateAuthTheme(
                current === 'dark' ? 'light' : 'dark'
            );
        });
    </script>
</body>
</html>
