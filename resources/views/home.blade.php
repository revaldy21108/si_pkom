
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#a30d26">

    <title>SI-PKOM | Pusat Karier Mahasiswa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <style>
        :root {
            --primary: #a30d26;
            --primary-dark: #79091c;
            --primary-light: #fff0f2;
            --dark: #191923;
            --muted: #777785;
            --white: #ffffff;
            --background: #faf9f9;
            --border: #eee9ea;
            --shadow: 0 15px 45px rgba(80, 10, 25, .08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--dark);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font: inherit;
        }

        .container {
            width: min(1160px, 90%);
            margin: auto;
        }

        /* NAVBAR */

        .navbar {
            position: fixed;
            z-index: 1000;
            top: 0;
            width: 100%;
            padding: 20px 0;
            transition: .3s ease;
        }

        .navbar.scrolled {
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(15px);
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
            padding: 13px 0;
        }

        .nav-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        }

        .brand-logo {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #be123c, #9f1239);
        border-radius: 15px;
        box-shadow: 0 7px 18px rgba(190, 18, 60, 0.2);
        transition: transform .3s ease, box-shadow .3s ease;
        }

        .brand-logo svg {
            width: 36px;
            height: 36px;
        }

        .brand:hover .brand-logo {
            transform: translateY(-3px) rotate(-4deg);
            box-shadow: 0 11px 24px rgba(190, 18, 60, 0.3);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-text strong {
            font-size: 21px;
            color: #181824;
            font-weight: 800;
            letter-spacing: -0.7px;
        }

        .brand-text small {
            margin-top: 3px;
            font-size: 10px;
            color: #858595;
            font-weight: 700;
            letter-spacing: 1.1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            font-size: 13px;
            font-weight: 700;
            color: #55515a;
        }

        .nav-links a {
            transition: .25s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 21px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 7px 18px rgba(163,13,38,.16);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(163,13,38,.25);
        }

        .btn-outline {
            border-color: var(--border);
            background: white;
            color: var(--dark);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 27px;
            cursor: pointer;
            color: var(--dark);
        }

        /* HERO */

        .hero {
            position: relative;
            padding: 155px 0 90px;
            overflow: hidden;
            background:
                radial-gradient(circle at 85% 25%, #ffe1e6 0, transparent 28%),
                radial-gradient(circle at 5% 90%, #fff0f2 0, transparent 30%),
                #fff;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 380px;
            height: 380px;
            border: 1px solid rgba(163,13,38,.08);
            border-radius: 50%;
            right: -140px;
            top: 100px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 55px;
            position: relative;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 14px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            margin-bottom: 25px;
        }

        .eyebrow span {
            width: 7px;
            height: 7px;
            background: var(--primary);
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(163,13,38,.1);
        }

        .hero h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(38px, 5vw, 62px);
            line-height: 1.13;
            letter-spacing: -2.5px;
            font-weight: 800;
            margin-bottom: 23px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero-description {
            max-width: 520px;
            color: var(--muted);
            line-height: 1.9;
            font-size: 15px;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-note {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 35px;
            color: var(--muted);
            font-size: 12px;
        }

        .avatar-stack {
            display: flex;
            padding-left: 8px;
        }

        .avatar-stack span {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            margin-left: -8px;
            border: 2px solid white;
            border-radius: 50%;
            background: #f5d4da;
            color: var(--primary);
            font-weight: 800;
            font-size: 10px;
        }

        /* HERO VISUAL */

        .hero-visual {
            position: relative;
            min-height: 410px;
            display: grid;
            place-items: center;
        }

        .visual-circle {
            width: 340px;
            height: 340px;
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(145deg, #a30d26, #d64b60);
            box-shadow: 0 30px 80px rgba(163,13,38,.23);
        }

        .visual-circle::before {
            content: "";
            position: absolute;
            inset: 17px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 50%;
        }

        .visual-center {
            z-index: 1;
            width: 260px;
            padding: 28px;
            background: white;
            border-radius: 22px;
            box-shadow: 0 20px 60px rgba(0,0,0,.15);
            animation: float 5s ease-in-out infinite;
        }

        .visual-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .visual-top strong {
            font-size: 13px;
        }

        .visual-badge {
            padding: 6px 9px;
            background: #e8f8ee;
            color: #24884c;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
        }

        .profile-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .profile-avatar {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            background: #ffe4e8;
            border-radius: 13px;
            color: var(--primary);
            font-size: 21px;
        }

        .profile-row strong {
            display: block;
            font-size: 12px;
        }

        .profile-row small {
            color: var(--muted);
            font-size: 10px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .progress {
            height: 7px;
            background: #f0edef;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress span {
            display: block;
            width: 85%;
            height: 100%;
            background: var(--primary);
            border-radius: 20px;
        }

        .floating-card {
            position: absolute;
            z-index: 2;
            padding: 14px 17px;
            background: white;
            border-radius: 13px;
            box-shadow: var(--shadow);
            animation: float 4s ease-in-out infinite;
        }

        .floating-card.one {
            left: 0;
            top: 65px;
        }

        .floating-card.two {
            right: 0;
            bottom: 65px;
            animation-delay: 1s;
        }

        .floating-card strong {
            display: block;
            font-size: 15px;
            color: var(--primary);
        }

        .floating-card small {
            font-size: 10px;
            color: var(--muted);
        }

        /* STATS */

        .stats {
            position: relative;
            margin-top: -1px;
            padding: 28px 0;
            background: var(--primary);
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
        }

        .stat-item {
            text-align: center;
            border-right: 1px solid rgba(255,255,255,.2);
        }

        .stat-item:last-child {
            border: none;
        }

        .stat-item h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 27px;
            font-weight: 800;
        }

        .stat-item p {
            margin-top: 5px;
            color: rgba(255,255,255,.75);
            font-size: 11px;
        }

        /* GENERAL SECTION */

        .section {
            padding: 100px 0;
        }

        .section-heading {
            max-width: 650px;
            margin: 0 auto 48px;
            text-align: center;
        }

        .section-tag {
            display: inline-block;
            margin-bottom: 13px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(27px, 3vw, 38px);
            line-height: 1.3;
            letter-spacing: -1px;
            margin-bottom: 14px;
        }

        .section-heading p {
            color: var(--muted);
            line-height: 1.8;
            font-size: 14px;
        }

        /* FEATURES */

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .feature-card {
            padding: 27px 23px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            transition: .3s ease;
        }

        .feature-card:hover {
            transform: translateY(-9px);
            border-color: #e9b7c0;
            box-shadow: var(--shadow);
        }

        .feature-icon {
            width: 49px;
            height: 49px;
            display: grid;
            place-items: center;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 14px;
            font-size: 22px;
            margin-bottom: 22px;
        }

        .feature-card h3 {
            font-size: 15px;
            margin-bottom: 11px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* JOBS */

        .jobs-section {
            background: #fff;
        }

        .jobs-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 35px;
        }

        .jobs-heading h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 32px;
            letter-spacing: -1px;
            margin-top: 10px;
        }

        .jobs-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .job-card {
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 16px;
            transition: .3s ease;
        }

        .job-card:hover {
            transform: translateY(-7px);
            border-color: #e9b7c0;
            box-shadow: var(--shadow);
        }

        .company-icon {
            width: 47px;
            height: 47px;
            display: grid;
            place-items: center;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 13px;
            font-size: 19px;
            margin-bottom: 18px;
        }

        .job-type {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff0f2;
            color: var(--primary);
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .job-card h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .job-card .company {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 19px;
        }

        .job-info {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding-top: 15px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 10px;
        }

        /* CTA */

        .cta {
            padding: 75px 30px;
            border-radius: 23px;
            text-align: center;
            color: white;
            background: linear-gradient(120deg, #79091c, #b51b37);
            position: relative;
            overflow: hidden;
        }

        .cta::before,
        .cta::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
        }

        .cta::before {
            width: 270px;
            height: 270px;
            top: -160px;
            left: -60px;
        }

        .cta::after {
            width: 350px;
            height: 350px;
            right: -150px;
            bottom: -250px;
        }

        .cta h2 {
            position: relative;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(25px, 4vw, 38px);
            margin-bottom: 15px;
        }

        .cta p {
            position: relative;
            max-width: 560px;
            margin: 0 auto 25px;
            color: rgba(255,255,255,.78);
            font-size: 13px;
            line-height: 1.8;
        }

        .cta .btn {
            position: relative;
            background: white;
            color: var(--primary);
        }

        .cta .btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,.18);
        }

        /* FOOTER */

        footer {
            margin-top: 100px;
            padding: 55px 0 25px;
            background: #191923;
            color: white;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 50px;
            padding-bottom: 40px;
        }

        .footer-brand p {
            max-width: 340px;
            margin-top: 18px;
            color: #aaa9b2;
            font-size: 12px;
            line-height: 1.9;
        }

        .footer-column h4 {
            font-size: 13px;
            margin-bottom: 17px;
        }

        .footer-column a {
            display: block;
            margin-bottom: 12px;
            color: #aaa9b2;
            font-size: 12px;
            transition: .2s;
        }

        .footer-column a:hover {
            color: white;
            padding-left: 4px;
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #ffffff;
            background: #A90F32;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(169, 15, 50, 0.2);
            transition: all 0.3s ease;
        }

        .brand-mark svg {
            width: 38px;
            height: 38px;
        }

        .brand-mark:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 24px rgba(169, 15, 50, 0.3);
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer-brand strong {
            display: block;
            color: #ffffff;
            font-size: 20px;
            font-weight: 800;
        }

        .footer-brand span {
            display: block;
            color: #aeb1c2;
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 700;
        }
        .copyright {
            padding-top: 22px;
            border-top: 1px solid #33333c;
            text-align: center;
            color: #aaa9b2;
            font-size: 11px;
        }

        /* ANIMATION */

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .nav-links {
                gap: 17px;
            }

            .hero-grid {
                gap: 20px;
            }

            .visual-circle {
                width: 280px;
                height: 280px;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .navbar {
                padding: 14px 0;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 75px;
                left: 5%;
                width: 90%;
                padding: 22px;
                flex-direction: column;
                align-items: stretch;
                gap: 20px;
                background: white;
                border: 1px solid var(--border);
                border-radius: 15px;
                box-shadow: var(--shadow);
            }

            .nav-links.active {
                display: flex;
            }

            .nav-actions .btn-outline {
                display: none;
            }

            .nav-actions .btn {
                padding: 10px 13px;
                font-size: 11px;
            }

            .hero {
                padding: 125px 0 65px;
            }

            .hero-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 42px;
            }

            .hero-visual {
                min-height: 350px;
                margin-top: 20px;
            }

            .visual-circle {
                width: 270px;
                height: 270px;
            }

            .visual-center {
                width: 235px;
            }

            .floating-card.one {
                left: 0;
            }

            .floating-card.two {
                right: 0;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                row-gap: 25px;
            }

            .stat-item:nth-child(2) {
                border: none;
            }

            .section {
                padding: 70px 0;
            }

            .features-grid,
            .jobs-grid {
                grid-template-columns: 1fr;
            }

            .jobs-heading {
                align-items: start;
                flex-direction: column;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
            }

            .footer-brand {
                grid-column: 1 / -1;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }

        /* THEME TOGGLE */

        .theme-toggle {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--white);
            color: var(--dark);
            font-size: 21px;
            cursor: pointer;
            transition: .3s ease;
        }

        .theme-toggle:hover {
            color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        /* DARK MODE */

        body[data-theme="dark"] {
            --dark: #f4f4f7;
            --muted: #aaaab8;
            --white: #22222e;
            --background: #171720;
            --border: #353542;
            --primary-light: #3b202a;
            --shadow: 0 15px 45px rgba(0, 0, 0, .25);

            color-scheme: dark;
        }

        body[data-theme="dark"] .navbar.scrolled {
            background: rgba(29, 29, 40, .94);
        }

        body[data-theme="dark"] .brand-text strong {
            color: #f4f4f7;
        }

        body[data-theme="dark"] .brand-text small {
            color: #aaaab8;
        }

        body[data-theme="dark"] .nav-links {
            color: #d0ced8;
        }

        body[data-theme="dark"] .btn-outline {
            background: #22222e;
            color: #f4f4f7;
            border-color: #41414f;
        }

        body[data-theme="dark"] .btn-outline:hover {
            color: #ff718b;
            border-color: #ff718b;
        }

        body[data-theme="dark"] .theme-toggle {
            background: #292936;
            color: #ffd166;
            border-color: #41414f;
        }

        body[data-theme="dark"] .hero {
            background:
                radial-gradient(circle at 85% 25%, #43212e 0, transparent 28%),
                radial-gradient(circle at 5% 90%, #30202b 0, transparent 30%),
                #171720;
        }

        body[data-theme="dark"] .hero::before {
            border-color: rgba(255,255,255,.08);
        }

        body[data-theme="dark"] .hero h1 {
            color: #f4f4f7;
        }

        body[data-theme="dark"] .eyebrow {
            background: #3b202a;
            color: #ff8198;
        }

        body[data-theme="dark"] .visual-center,
        body[data-theme="dark"] .floating-card,
        body[data-theme="dark"] .feature-card,
        body[data-theme="dark"] .job-card {
            background: #252532;
            color: #f4f4f7;
            border-color: #393947;
        }

        body[data-theme="dark"] .visual-center > div[style] {
            background: #38232d !important;
        }

        body[data-theme="dark"] .profile-avatar {
            background: #472532;
        }

        body[data-theme="dark"] .progress {
            background: #41414e;
        }

        body[data-theme="dark"] .section {
            background: #171720;
        }

        body[data-theme="dark"] .jobs-section {
            background: #1d1d28;
        }

        body[data-theme="dark"] .jobs-section .job-type {
            background: #3b202a;
            color: #ff8198;
        }

        body[data-theme="dark"] .feature-icon,
        body[data-theme="dark"] .company-icon {
            background: #3b202a;
            color: #ff8198;
        }

        body[data-theme="dark"] .section-heading h2,
        body[data-theme="dark"] .jobs-heading h2 {
            color: #f4f4f7;
        }

        body[data-theme="dark"] .nav-links.active {
            background: #252532;
            border-color: #393947;
        }

        body[data-theme="dark"] .footer-column a:hover {
            color: #ffffff;
        }

        /* RESPONSIVE THEME BUTTON */

        @media(max-width: 700px) {
            .nav-actions {
                gap: 7px;
            }

            .theme-toggle {
                width: 38px;
                height: 38px;
            }
        }

    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar" id="navbar">
        <div class="container nav-content">

            <a href="#beranda" class="brand">
                <span class="brand-logo">
                    <svg viewBox="0 0 48 48" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                        <rect x="5" y="4" width="38" height="40" rx="12"
                        fill="white" fill-opacity="0.13"/>
                        <path d="M30 12H19C15.7 12 13 14.7 13 18
                         C13 21.3 15.7 24 19 24H27
                         C30.3 24 33 26.7 33 30
                         C33 33.3 30.3 36 27 36H16"
                        stroke="white" stroke-width="4"
                        stroke-linecap="round"/>
                        <path d="M27 10L32 15L38 9"
                        stroke="#FFD6DE" stroke-width="3"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                        <path d="M29 9H38V18"
                        stroke="#FFD6DE" stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                    </svg>
                </span>

                <span class="brand-text">
                    <strong>SI-PKOM</strong>
                    <small>PUSAT KARIER MAHASISWA</small>
                </span>
            </a>

            <div class="nav-links" id="navLinks">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#fitur">Fitur</a>
                <a href="#lowongan">Lowongan</a>
            </div>

            <div class="nav-actions">
                <button class="theme-toggle" id="themeToggle"
                    type="button" aria-label="Aktifkan mode gelap"
                    title="Ganti tema">
                    <span id="themeIcon">☾</span>
                </button>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Mulai Sekarang</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                @endguest
            </div>

            <button class="menu-toggle" id="menuToggle"
                aria-label="Buka menu navigasi">☰</button>

        </div>
    </nav>


    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="container hero-grid">

            <div class="hero-content reveal">

                <div class="eyebrow">
                    <span></span>
                    CAREER & COMPETENCY DEVELOPMENT
                </div>

                <h1>
                    Bangun Potensi,<br>
                    Temukan <span>Peluang.</span>
                </h1>

                <p class="hero-description">
                    Platform pusat karier dan pengembangan kompetensi
                    mahasiswa Pendidikan Ilmu Komputer. Temukan peluang
                    karier, kembangkan portofolio, dan persiapkan masa
                    depan profesionalmu dalam satu tempat.
                </p>

                <div class="hero-buttons">
                    <a href="#lowongan" class="btn btn-primary">
                        Jelajahi Peluang →
                    </a>

                    <a href="#tentang" class="btn btn-outline">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                <div class="hero-note">
                    <div class="avatar-stack">
                        <span>SI</span>
                        <span>PK</span>
                        <span>OM</span>
                    </div>
                    <p>Satu platform untuk perjalanan karier yang lebih terarah.</p>
                </div>

            </div>

            <div class="hero-visual reveal">

                <div class="visual-circle"></div>

                <div class="floating-card one">
                    <strong>✦ Career Growth</strong>
                    <small>Terus kembangkan kompetensimu</small>
                </div>

                <div class="visual-center">

                    <div class="visual-top">
                        <strong>Profil Mahasiswa</strong>
                        <span class="visual-badge">AKTIF</span>
                    </div>

                    <div class="profile-row">
                        <div class="profile-avatar">♙</div>
                        <div>
                            <strong>Mahasiswa PKOM</strong>
                            <small>Calon Profesional Digital</small>
                        </div>
                    </div>

                    <div class="progress-label">
                        <span>Kelengkapan profil</span>
                        <strong>85%</strong>
                    </div>

                    <div class="progress">
                        <span></span>
                    </div>

                    <div style="margin-top:23px; padding:14px; background:#fff5f6; border-radius:12px;">
                        <small style="color:#777; font-size:10px;">Rekomendasi</small>
                        <strong style="display:block; font-size:12px; margin-top:5px;">
                            Tingkatkan portofolio profesionalmu!
                        </strong>
                    </div>

                </div>

                <div class="floating-card two">
                    <strong>✓ Your Future</strong>
                    <small>Start building today</small>
                </div>

            </div>
        </div>
    </section>


    <!-- STATISTIK -->
    <section class="stats">
        <div class="container stats-grid">

            <div class="stat-item">
                <h3>01</h3>
                <p>Platform Terintegrasi</p>
            </div>

            <div class="stat-item">
                <h3>04</h3>
                <p>Jenis Pengguna</p>
            </div>

            <div class="stat-item">
                <h3>08</h3>
                <p>Fitur Utama</p>
            </div>

            <div class="stat-item">
                <h3>∞</h3>
                <p>Peluang Pengembangan</p>
            </div>

        </div>
    </section>


    <!-- TENTANG -->
    <section class="section" id="tentang">
        <div class="container">

            <div class="section-heading reveal">
                <span class="section-tag">Tentang SI-PKOM</span>

                <h2>
                    Satu Platform untuk
                    <span style="color:var(--primary)">Masa Depan Kariermu</span>
                </h2>

                <p>
                    SI-PKOM hadir untuk membantu mahasiswa dan alumni
                    mengelola kompetensi, membangun portofolio, serta
                    menjangkau kesempatan kerja dan magang secara lebih
                    terstruktur.
                </p>
            </div>

            <div class="features-grid" id="fitur">

                <div class="feature-card reveal">
                    <div class="feature-icon">♙</div>
                    <h3>Profil Kompetensi</h3>
                    <p>
                        Kelola informasi diri, keahlian, pengalaman,
                        dan kompetensi untuk membangun profil profesional.
                    </p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon">▤</div>
                    <h3>Portofolio & Sertifikat</h3>
                    <p>
                        Dokumentasikan hasil karya, pengalaman proyek,
                        serta sertifikat sebagai bukti kemampuan.
                    </p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon">⌕</div>
                    <h3>Informasi Lowongan</h3>
                    <p>
                        Temukan informasi lowongan kerja dan magang
                        dari perusahaan atau instansi mitra.
                    </p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon">▣</div>
                    <h3>Pemantauan Lamaran</h3>
                    <p>
                        Ajukan lamaran dan pantau perkembangan
                        proses seleksi secara lebih terorganisasi.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- LOWONGAN -->
    <section class="section jobs-section" id="lowongan">
        <div class="container">

            <div class="jobs-heading reveal">
                <div>
                    <span class="section-tag">Career Opportunities</span>
                    <h2>Jelajahi Peluang Karier</h2>
                    <p style="color:var(--muted); font-size:13px; margin-top:10px;">
                        Contoh tampilan peluang kerja dan magang di SI-PKOM.
                    </p>
                </div>

                <a href="#daftar" class="btn btn-outline">
                    Lihat Peluang →
                </a>
            </div>

            <div class="jobs-grid">

                <div class="job-card reveal">
                    <div class="company-icon">⌘</div>
                    <span class="job-type">MAGANG</span>
                    <h3>Web Developer Intern</h3>
                    <p class="company">Perusahaan Teknologi</p>
                    <div class="job-info">
                        <span>⌖ Indonesia</span>
                        <span>Full Time / Intern</span>
                    </div>
                </div>

                <div class="job-card reveal">
                    <div class="company-icon">✧</div>
                    <span class="job-type">FULL TIME</span>
                    <h3>UI/UX Designer</h3>
                    <p class="company">Digital Creative Agency</p>
                    <div class="job-info">
                        <span>⌖ Indonesia</span>
                        <span>Full Time</span>
                    </div>
                </div>

                <div class="job-card reveal">
                    <div class="company-icon">▧</div>
                    <span class="job-type">MAGANG</span>
                    <h3>IT Support Intern</h3>
                    <p class="company">Technology Solutions</p>
                    <div class="job-info">
                        <span>⌖ Indonesia</span>
                        <span>Internship</span>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- CALL TO ACTION -->
    <section class="container">
        <div class="cta reveal" id="daftar">

            <h2>Siap Mengembangkan Potensimu?</h2>

            <p>
                Mulai perjalanan kariermu dengan mengelola kompetensi,
                membangun portofolio, dan menemukan peluang profesional
                melalui SI-PKOM.
            </p>

            <a href="{{ route('login') }}" class="btn">
                Bergabung Sekarang →
            </a>

        </div>
    </section>


    <!-- FOOTER -->
    <footer>
        <div class="container">

            <div class="footer-grid">

                <div class="footer-brand">
                    <div class="brand-mark">
                        <svg viewBox="0 0 64 64" aria-hidden="true">
                            <path d="M43 19H24C17 19 14 23 14 28C14 33 18 36 24 36H39C45 36 49 39 49 44C49 49 45 53 39 53H18"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="5"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                            <path d="M39 14H52V27M52 14L42 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <div>
                        <strong>SI-PKOM</strong>
                        <span>PUSAT KARIER MAHASISWA</span>
                    </div>
                </div>

                <div class="footer-column">
                    <h4>Navigasi</h4>
                    <a href="#beranda">Beranda</a>
                    <a href="#tentang">Tentang Kami</a>
                    <a href="#fitur">Fitur</a>
                    <a href="#lowongan">Lowongan</a>
                </div>

                <div class="footer-column">
                    <h4>Informasi</h4>
                    <a href="#tentang">Tentang SI-PKOM</a>
                    <a href="#fitur">Layanan</a>
                    <a href="#daftar">Bergabung</a>
                </div>

            </div>

            <div class="copyright">
                © 2026 SI-PKOM. Sistem Informasi Pusat Karier dan
                Pengembangan Kompetensi Mahasiswa.
            </div>

        </div>
    </footer>


    <script>
        // Navbar berubah ketika halaman digulir
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 30);
        });

        // Menu navigasi mobile
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            menuToggle.textContent =
                navLinks.classList.contains('active') ? '✕' : '☰';
        });

        // Tutup menu setelah memilih navigasi
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                menuToggle.textContent = '☰';
            });
        });

        // Animasi elemen ketika masuk ke layar
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        document.querySelectorAll('.reveal').forEach(element => {
            observer.observe(element);
        });

        // LIGHT MODE & DARK MODE
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        function applyTheme(theme) {
            document.body.setAttribute('data-theme', theme);

            themeIcon.textContent = theme === 'dark' ? '☀' : '☾';

            themeToggle.setAttribute(
                'aria-label',
                theme === 'dark'
                    ? 'Aktifkan mode terang'
                    : 'Aktifkan mode gelap'
            );

            document.querySelector('meta[name="theme-color"]')
                .setAttribute(
                    'content',
                    theme === 'dark' ? '#171720' : '#a30d26'
                );

            localStorage.setItem('si-pkom-theme', theme);
        }

        // Ambil tema yang pernah dipilih
        const savedTheme = localStorage.getItem('si-pkom-theme') || 'light';

        applyTheme(savedTheme);

        // Ganti tema ketika tombol diklik
        themeToggle.addEventListener('click', () => {
            const currentTheme = document.body.getAttribute('data-theme');

            applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });

    </script>

</body>
</html>
