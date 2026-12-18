
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin JAITIN')</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #c99791;
            --primary-dark: #98676d;
            --primary-deep: #80575d;
            --primary-light: #f7e9e6;
            --primary-soft: #fcf4f1;

            --cream: #faf7f4;
            --white: #fffdfb;
            --text: #493936;
            --muted: #95817c;
            --border: #eee3dd;

            --sidebar-width: 278px;
            --sidebar-mini-width: 88px;

            --shadow-sm: 0 4px 14px rgba(91, 62, 57, .045);
            --shadow-md: 0 12px 35px rgba(91, 62, 57, .09);
            --shadow-lg: 0 20px 55px rgba(91, 62, 57, .14);

            --transition: .28s cubic-bezier(.4, 0, .2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body.sidebar-open {
            overflow: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        button:focus-visible,
        a:focus-visible {
            outline: 3px solid rgba(201, 151, 145, .45);
            outline-offset: 3px;
        }

        /* ========================================
           MAIN LAYOUT
        ======================================== */

        .layout {
            min-height: 100vh;
        }

        .main {
            min-width: 0;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            padding: 32px 38px;
            transition: margin-left var(--transition);
        }

        /* ========================================
           SIDEBAR
        ======================================== */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1001;

            display: flex;
            flex-direction: column;

            width: var(--sidebar-width);
            height: 100vh;
            height: 100dvh;
            min-height: 0;

            padding: 23px 17px 19px;

            overflow-x: hidden;
            overflow-y: auto;
            overscroll-behavior-y: contain;

            background:
                radial-gradient(
                    circle at 0% 0%,
                    rgba(248, 229, 225, .85),
                    transparent 34%
                ),
                linear-gradient(180deg, #fffdfb 0%, #fffaf7 100%);

            border-right: 1px solid rgba(235, 219, 211, .8);

            box-shadow: 8px 0 35px rgba(92, 63, 58, .035);

            transition:
                width var(--transition),
                transform var(--transition),
                padding var(--transition),
                box-shadow var(--transition);

            scrollbar-width: thin;
            scrollbar-color: #dfc4c0 transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            border-radius: 20px;
            background: #dfc4c0;
        }

        .sidebar > * {
            flex-shrink: 0;
        }

        /* ========================================
           SIDEBAR BRAND
        ======================================== */

        .logo-area {
            position: relative;

            display: flex;
            flex-direction: column;
            align-items: center;

            flex-shrink: 0;

            padding: 7px 7px 21px;
            margin-bottom: 25px;

            border-bottom: 1px solid var(--border);
        }

        .logo-circle {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: center;

            width: 100%;
            min-height: 105px;
            padding: 10px;

            overflow: hidden;

            border: 1px solid #f0e1da;
            border-radius: 19px;

            background: linear-gradient(
                145deg,
                #fffaf7,
                #f9eeea
            );

            box-shadow: 0 5px 18px rgba(128, 87, 93, .055);

            transition: var(--transition);
        }

        .logo-circle::before {
            position: absolute;
            top: -45px;
            right: -35px;

            width: 110px;
            height: 110px;

            border-radius: 50%;
            background: rgba(201, 151, 145, .08);

            content: "";
        }

        .logo-circle:hover {
            border-color: #dfc0bb;
            box-shadow: 0 9px 23px rgba(128, 87, 93, .11);
            transform: translateY(-2px);
        }

        .logo-circle img {
            position: relative;
            z-index: 1;

            display: block;
            width: 100%;
            max-width: 190px;
            height: 88px;

            object-fit: contain;
            object-position: center;

            transition: transform .35s ease;
        }

        .logo-circle:hover img {
            transform: scale(1.045);
        }

        .brand-caption {
            margin-top: 12px;

            color: #aa8983;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2.1px;
            text-transform: uppercase;
        }

        /* ========================================
           SIDEBAR SECTION
        ======================================== */

        .menu-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;

            flex-shrink: 0;

            padding: 0 12px;
            margin-bottom: 12px;

            color: #b29c96;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.7px;
            text-transform: uppercase;
        }

        .menu-heading::after {
            width: 25px;
            height: 1px;
            background: #eadbd5;
            content: "";
        }

        /* ========================================
           MENU
        ======================================== */

        .menu {
            display: flex;
            flex-direction: column;
            gap: 6px;

            flex-shrink: 0;

            list-style: none;
        }

        .menu li {
            position: relative;
            width: 100%;
        }

        .menu a {
            position: relative;

            display: flex;
            align-items: center;
            gap: 13px;

            width: 100%;
            min-height: 49px;
            padding: 11px 13px;

            overflow: hidden;

            border: 1px solid transparent;
            border-radius: 14px;

            color: #806d67;
            font-size: 12.5px;
            font-weight: 600;

            transition:
                background var(--transition),
                color var(--transition),
                border-color var(--transition),
                transform var(--transition),
                box-shadow var(--transition);
        }

        .menu a i {
            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            width: 25px;
            height: 25px;

            border-radius: 9px;

            color: #aa8581;
            font-size: 15px;

            transition: var(--transition);
        }

        .menu a span {
            flex: 1;
            min-width: 0;

            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;

            transition: opacity .2s ease;
        }

        .menu a:hover {
            border-color: #f0e0dc;
            background: #fcf2ef;
            color: var(--primary-deep);
            transform: translateX(3px);
        }

        .menu a:hover i {
            color: var(--primary-deep);
            transform: scale(1.12);
        }

        .menu a.active {
            border-color: #ecd9d5;

            background: linear-gradient(
                110deg,
                #f5e6e4 0%,
                #fcf1ed 100%
            );

            color: #875c62;
            font-weight: 800;

            box-shadow: 0 5px 14px rgba(152, 103, 109, .065);
        }

        .menu a.active i {
            color: #98676d;
            background: rgba(255, 255, 255, .5);
        }

        .menu a.active::before {
            position: absolute;
            top: 10px;
            bottom: 10px;
            left: 0;

            width: 4px;

            border-radius: 0 5px 5px 0;

            background: linear-gradient(
                180deg,
                #d2a09a,
                #98676d
            );

            content: "";
        }

        /* ========================================
           DIVIDER
        ======================================== */

        .menu-divider {
            height: 1px;
            flex-shrink: 0;

            margin: 21px 7px;

            background: linear-gradient(
                90deg,
                transparent,
                #eadbd5,
                transparent
            );
        }

        /* ========================================
           SIDEBAR INFORMATION
        ======================================== */

        .sidebar-info {
            position: relative;
            overflow: hidden;

            flex-shrink: 0;
            min-height: 125px;

            margin-top: 17px;
            padding: 17px;

            border: 1px solid #efdfdb;
            border-radius: 17px;

            background: linear-gradient(
                145deg,
                #f7e8e5,
                #fff7f2
            );

            box-shadow: 0 5px 17px rgba(128, 87, 93, .045);
        }

        .sidebar-info::after {
            position: absolute;
            right: -30px;
            bottom: -42px;

            width: 115px;
            height: 115px;

            border-radius: 50%;
            background: rgba(184, 137, 141, .1);

            content: "";
        }

        .sidebar-info-icon {
            position: relative;
            z-index: 1;

            display: flex;
            align-items: center;
            justify-content: center;

            width: 38px;
            height: 38px;
            margin-bottom: 11px;

            border: 1px solid rgba(184, 137, 141, .15);
            border-radius: 12px;

            background: rgba(255, 255, 255, .75);
            color: var(--primary-dark);

            font-size: 16px;
        }

        .sidebar-info h4 {
            position: relative;
            z-index: 1;

            margin-bottom: 6px;

            color: #79575a;
            font-size: 12px;
            font-weight: 800;
        }

        .sidebar-info p {
            position: relative;
            z-index: 1;

            color: #927876;
            font-size: 10.5px;
            line-height: 1.8;
        }

        /* ========================================
           SIDEBAR FOOTER
        ======================================== */

        .sidebar-footer {
            flex-shrink: 0;

            margin-top: auto;
            padding-top: 20px;
        }

        .sidebar-version {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            padding-top: 12px;

            color: #b09c96;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .5px;
        }

        .sidebar-version i {
            color: #b88d89;
            font-size: 8px;
        }

        /* ========================================
           LOGOUT
        ======================================== */

        .logout {
            flex-shrink: 0;
            padding-top: 17px;
        }

        .logout button {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;

            width: 100%;
            min-height: 47px;
            padding: 12px 15px;

            border: 1px solid #efdddd;
            border-radius: 13px;

            background: #fff7f5;
            color: #a26469;

            font-size: 12px;
            font-weight: 800;

            cursor: pointer;

            transition: var(--transition);
        }

        .logout button i {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 22px;

            font-size: 15px;
        }

        .logout button:hover {
            border-color: var(--primary-dark);

            background: linear-gradient(
                110deg,
                #98676d,
                #80575d
            );

            color: #fff;

            box-shadow: 0 8px 19px rgba(128, 87, 93, .2);
            transform: translateY(-2px);
        }

        /* ========================================
           COLLAPSED DESKTOP SIDEBAR
        ======================================== */

        .layout.sidebar-collapsed .sidebar {
            width: var(--sidebar-mini-width);
            padding-right: 11px;
            padding-left: 11px;
        }

        .layout.sidebar-collapsed .main {
            margin-left: var(--sidebar-mini-width);
        }

        .layout.sidebar-collapsed .logo-area {
            padding-right: 0;
            padding-left: 0;
        }

        .layout.sidebar-collapsed .logo-circle {
            min-height: 55px;
            padding: 5px;
            border-radius: 13px;
        }

        .layout.sidebar-collapsed .logo-circle img {
            width: 48px;
            height: 43px;
        }

        .layout.sidebar-collapsed .brand-caption,
        .layout.sidebar-collapsed .menu-heading,
        .layout.sidebar-collapsed .menu a span,
        .layout.sidebar-collapsed .sidebar-info,
        .layout.sidebar-collapsed .menu-divider,
        .layout.sidebar-collapsed .sidebar-version,
        .layout.sidebar-collapsed .logout button span {
            display: none;
        }

        .layout.sidebar-collapsed .logo-area {
            margin-bottom: 23px;
            padding-bottom: 16px;
        }

        .layout.sidebar-collapsed .menu {
            gap: 9px;
        }

        .layout.sidebar-collapsed .menu a {
            justify-content: center;
            padding: 9px 4px;
        }

        .layout.sidebar-collapsed .menu a i {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            font-size: 17px;
        }

        .layout.sidebar-collapsed .menu a:hover {
            transform: translateY(-2px);
        }

        .layout.sidebar-collapsed .logout button {
            justify-content: center;
            padding: 10px 5px;
        }

        .layout.sidebar-collapsed .logout button i {
            font-size: 16px;
        }

        /* ========================================
           PREMIUM PAGE HEADING
        ======================================== */

        .topbar {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;

            min-height: 90px;
            margin-bottom: 32px;
            padding: 4px 0 20px;

            border-bottom: 1px solid #eee3dd;
        }

        .topbar .heading {
            position: relative;

            display: flex;
            flex-direction: column;
            align-items: flex-start;

            flex: 1;
            min-width: 0;
        }

        /* LABEL KECIL */

        .page-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 7px;

            color: #b18b85;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .page-eyebrow::before {
            width: 19px;
            height: 2px;

            border-radius: 10px;

            background: linear-gradient(
                90deg,
                #c99791,
                #e7c5bf
            );

            content: "";
        }

        /* JUDUL HALAMAN */

        .topbar h1 {
            position: relative;

            margin: 0;

            color: #493936;

            font-family: 'Playfair Display', serif;
            font-size: clamp(27px, 3vw, 35px);
            font-weight: 700;
            letter-spacing: -.7px;
            line-height: 1.25;

            overflow-wrap: anywhere;
        }

        /* DESKRIPSI */

        .topbar p {
            display: flex;
            align-items: center;
            gap: 9px;

            margin-top: 9px;

            color: #95817c;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.7;
        }

        .topbar p::before {
            flex-shrink: 0;

            width: 25px;
            height: 2px;

            border-radius: 10px;

            background: #d5aaa3;

            content: "";
        }

        .topbar h1,
        .topbar p {
            transition: color .25s ease;
        }

        /* ========================================
           SIDEBAR TOGGLE
        ======================================== */

        .sidebar-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            width: 44px;
            height: 44px;

            border: 1px solid var(--border);
            border-radius: 14px;

            background: var(--white);
            color: var(--primary-dark);

            box-shadow: var(--shadow-sm);

            font-size: 17px;
            cursor: pointer;

            transition: var(--transition);
        }

        .sidebar-toggle:hover {
            border-color: #d9b8b5;
            background: var(--primary-light);
            color: var(--primary-deep);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .sidebar-toggle:active {
            transform: scale(.94);
        }

        /* ========================================
           ADMIN PROFILE
        ======================================== */

        .admin-info {
            display: flex;
            align-items: center;
            gap: 11px;

            flex-shrink: 0;

            min-height: 48px;
            padding: 7px 15px 7px 9px;

            border: 1px solid var(--border);
            border-radius: 15px;

            background: var(--white);
            color: var(--primary-dark);

            box-shadow: var(--shadow-sm);

            font-size: 12px;
            font-weight: 700;

            transition: var(--transition);
        }

        .admin-info:hover {
            border-color: #e2c8c3;
            box-shadow: var(--shadow-md);
        }

        .admin-avatar {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 34px;
            height: 34px;

            border-radius: 11px;

            background: linear-gradient(
                145deg,
                #f4dfdc,
                #e9c9c5
            );

            color: #875d62;
            font-size: 17px;
        }

        .admin-details {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .admin-details strong {
            max-width: 160px;
            overflow: hidden;
            color: #72565a;
            font-size: 11.5px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-details small {
            color: #ad9993;
            font-size: 9px;
            font-weight: 600;
        }

        /* ========================================
           CONTENT
        ======================================== */

        .content-box {
            padding: 26px;

            border: 1px solid var(--border);
            border-radius: 18px;

            background: var(--white);
            box-shadow: var(--shadow-sm);
        }

        /* ========================================
           MOBILE OVERLAY
        ======================================== */

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            z-index: 1000;

            display: none;

            background: rgba(48, 33, 31, .42);

            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        /* ========================================
           TABLET
        ======================================== */

        @media (max-width: 1100px) {
            :root {
                --sidebar-width: 250px;
            }

            .main {
                padding: 27px 25px;
            }
        }

        /* ========================================
           MOBILE / DRAWER SIDEBAR
        ======================================== */

        @media (max-width: 800px) {
            .sidebar {
                width: 285px;
                max-width: 87vw;

                height: 100vh;
                height: 100dvh;

                padding: 22px 17px 18px;

                overflow-y: auto;
                overscroll-behavior-y: contain;

                border-right: none;
                border-radius: 0 20px 20px 0;

                box-shadow: 15px 0 45px rgba(65, 42, 39, .14);

                transform: translateX(-105%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .sidebar > * {
                flex-shrink: 0;
            }

            .main,
            .layout.sidebar-collapsed .main {
                margin-left: 0;
                padding: 23px 22px;
            }

            .layout.sidebar-collapsed .sidebar {
                width: 285px;
            }

            .layout.sidebar-collapsed .brand-caption,
            .layout.sidebar-collapsed .menu-heading,
            .layout.sidebar-collapsed .menu a span,
            .layout.sidebar-collapsed .sidebar-info,
            .layout.sidebar-collapsed .menu-divider,
            .layout.sidebar-collapsed .sidebar-version,
            .layout.sidebar-collapsed .logout button span {
                display: initial;
            }

            .layout.sidebar-collapsed .logo-circle {
                min-height: 105px;
                padding: 10px;
            }

            .layout.sidebar-collapsed .logo-circle img {
                width: 100%;
                max-width: 190px;
                height: 88px;
            }

            .layout.sidebar-collapsed .menu a {
                justify-content: flex-start;
                padding: 11px 13px;
            }

            .layout.sidebar-collapsed .menu a i {
                width: 25px;
                height: 25px;
            }

            .layout.sidebar-collapsed .logout button {
                justify-content: flex-start;
                padding: 12px 15px;
            }

            .sidebar-toggle {
                width: 43px;
                height: 43px;
            }

            .topbar {
                justify-content: flex-start;
                flex-wrap: wrap;
                gap: 13px;

                min-height: auto;
                padding-bottom: 17px;
                margin-bottom: 25px;
            }

            .topbar .heading {
                flex: 1;
                min-width: 140px;
            }

            .topbar h1 {
                font-size: 27px;
            }

            .topbar p {
                font-size: 11.5px;
            }

            .admin-info {
                margin-left: auto;
            }
        }

        /* ========================================
           SMALL MOBILE
        ======================================== */

        @media (max-width: 520px) {
            .main,
            .layout.sidebar-collapsed .main {
                padding: 18px 14px;
            }

            .topbar {
                gap: 11px;
                margin-bottom: 23px;
            }

            .topbar h1 {
                font-size: 24px;
            }

            .topbar p {
                font-size: 11px;
            }

            .page-eyebrow {
                font-size: 8px;
                letter-spacing: 1.5px;
            }

            .sidebar-toggle {
                width: 41px;
                height: 41px;
                border-radius: 12px;
            }

            .admin-info {
                width: 100%;
                margin-left: 0;
                padding: 8px 11px;
            }

            .admin-details strong {
                max-width: 220px;
            }

            .content-box {
                padding: 16px;
                border-radius: 14px;
            }

            .sidebar {
                width: 280px;
                max-width: 88vw;
            }
        }

        /* ========================================
           VERY SMALL SCREEN
        ======================================== */

        @media (max-width: 360px) {
            .main {
                padding-right: 11px;
                padding-left: 11px;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .topbar .heading {
                min-width: 110px;
            }
        }

        /* ========================================
           REDUCED MOTION
        ======================================== */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    {{-- CSS HALAMAN TURUNAN --}}
    @yield('styles')
</head>

<body>

<div class="layout" id="adminLayout">

    {{-- ========================================
         SIDEBAR ADMIN
    ======================================== --}}

    <aside class="sidebar" id="adminSidebar">

        {{-- BRAND --}}
        <div class="logo-area">
            <div class="logo-circle">
                <img
                    src="{{ asset('storage/logo-jaitin.png') }}"
                    alt="Logo JAITIN"
                    onerror="this.onerror=null; this.src='{{ asset('images/logo-jaitin.png') }}';"
                >
            </div>

            <div class="brand-caption">
                Fashion & Tailoring Management
            </div>
        </div>

        {{-- MENU HEADING --}}
        <div class="menu-heading">
            Menu Utama
        </div>

        {{-- NAVIGATION --}}
        <ul class="menu">

            <li>
                <a href="{{ route('admin.dashboard') }}"
                   title="Dashboard"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.pelanggan.index') }}"
                   title="Data Pelanggan"
                   class="{{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Data Pelanggan</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.pesanan.index') }}"
                   title="Data Pesanan"
                   class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>Data Pesanan</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/admin/ukuran') }}"
                   title="Data Ukuran"
                   class="{{ request()->is('admin/ukuran*') ? 'active' : '' }}">
                    <i class="fa-solid fa-ruler-combined"></i>
                    <span>Data Ukuran</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/admin/referensi-model') }}"
                   title="Referensi Model"
                   class="{{ request()->is('admin/referensi-model*') ? 'active' : '' }}">
                    <i class="fa-solid fa-shirt"></i>
                    <span>Referensi Model</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.pembayaran.index') }}"
                   title="Pembayaran"
                   class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Pembayaran</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/admin/status-pengerjaan') }}"
                   title="Status Pengerjaan"
                   class="{{ request()->is('admin/status-pengerjaan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Status Pengerjaan</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.laporan.index') }}"
                   title="Laporan Pesanan"
                   class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Laporan Pesanan</span>
                </a>
            </li>

        </ul>

        <div class="menu-divider"></div>

        {{-- INFORMATION CARD --}}
        <div class="sidebar-info">
            <div class="sidebar-info-icon">
                <i class="fa-solid fa-scissors"></i>
            </div>

            <h4>Kelola JAITIN</h4>

            <p>
                Kelola data pelanggan, pesanan, ukuran,
                pembayaran, dan seluruh proses pengerjaan jahitan
                dalam satu sistem.
            </p>
        </div>

        {{-- SIDEBAR FOOTER --}}
        <div class="sidebar-footer">

            <div class="logout">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar dari Akun</span>
                    </button>
                </form>
            </div>

            <div class="sidebar-version">
                <i class="fa-solid fa-circle"></i>
                <span>JAITIN ADMIN PANEL</span>
            </div>

        </div>

    </aside>

    {{-- MOBILE OVERLAY --}}
    <div class="sidebar-overlay" id="adminSidebarOverlay"></div>

    {{-- ========================================
         MAIN CONTENT
    ======================================== --}}

    <main class="main">

        <header class="topbar">

            {{-- SIDEBAR TOGGLE --}}
            <button
                type="button"
                class="sidebar-toggle"
                id="adminSidebarToggle"
                aria-label="Buka menu navigasi"
                aria-controls="adminSidebar"
                aria-expanded="false"
                title="Tampilkan atau sembunyikan menu"
            >
                <i class="fa-solid fa-bars"></i>
            </button>

            {{-- PREMIUM PAGE HEADING --}}
            <div class="heading">

                <div class="page-eyebrow">
                    JAITIN / ADMIN PANEL
                </div>

                <h1>
                    @yield('page-title', 'Dashboard')
                </h1>

                <p>
                    @yield('page-description', 'Selamat datang di sistem JAITIN.')
                </p>

            </div>

            {{-- ADMIN PROFILE --}}
            @auth
                <div class="admin-info">

                    <div class="admin-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div class="admin-details">
                        <strong>{{ Auth::user()->nama }}</strong>
                        <small>Administrator</small>
                    </div>

                </div>
            @endauth

        </header>

        {{-- PAGE CONTENT --}}
        @yield('content')

    </main>

</div>

{{-- ========================================
     SIDEBAR INTERACTION
======================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const layout = document.getElementById('adminLayout');
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.getElementById('adminSidebarToggle');
    const overlay = document.getElementById('adminSidebarOverlay');

    if (!layout || !sidebar || !toggle || !overlay) {
        return;
    }

    const icon = toggle.querySelector('i');

    const isMobile = () => window.innerWidth <= 800;

    function updateToggleIcon(className) {
        if (icon) {
            icon.className = className;
        }
    }

    function openMobileSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
        document.body.classList.add('sidebar-open');

        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu navigasi');

        updateToggleIcon('fa-solid fa-xmark');
    }

    function closeMobileSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        document.body.classList.remove('sidebar-open');

        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');

        updateToggleIcon('fa-solid fa-bars');
    }

    function toggleDesktopSidebar() {
        const isCollapsed = layout.classList.toggle('sidebar-collapsed');

        toggle.setAttribute('aria-expanded', String(!isCollapsed));

        if (isCollapsed) {
            updateToggleIcon('fa-solid fa-bars');
        } else {
            updateToggleIcon('fa-solid fa-angles-left');
        }
    }

    toggle.addEventListener('click', function () {
        if (isMobile()) {
            if (sidebar.classList.contains('open')) {
                closeMobileSidebar();
            } else {
                openMobileSidebar();
            }
        } else {
            toggleDesktopSidebar();
        }
    });

    overlay.addEventListener('click', closeMobileSidebar);

    sidebar.querySelectorAll('.menu a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobile()) {
                closeMobileSidebar();
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && isMobile()) {
            closeMobileSidebar();
        }
    });

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            closeMobileSidebar();

            if (layout.classList.contains('sidebar-collapsed')) {
                updateToggleIcon('fa-solid fa-bars');
                toggle.setAttribute('aria-expanded', 'false');
            } else {
                updateToggleIcon('fa-solid fa-angles-left');
                toggle.setAttribute('aria-expanded', 'true');
            }
        } else {
            layout.classList.remove('sidebar-collapsed');
            closeMobileSidebar();
        }
    });

    // Inisialisasi ikon desktop
    if (!isMobile()) {
        updateToggleIcon('fa-solid fa-angles-left');
        toggle.setAttribute('aria-expanded', 'true');
    }

});
</script>

@yield('scripts')

</body>
</html>
