
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fffaf7">
    <meta name="description" content="@yield('meta-description', 'JAITIN - Layanan jahit profesional, praktis, dan terpercaya.')">

    <title>@yield('title', 'JAITIN - Layanan Jahit')</title>

    <link rel="icon" type="image/png" href="{{ asset('storage/logo2.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        :root {
            --rose: #b8898d;
            --rose-dark: #96696e;
            --rose-deep: #80575d;
            --rose-light: #f5e7e7;
            --rose-pale: #fcf4f2;

            --cream: #fffaf7;
            --cream-dark: #f8f1eb;
            --white: #ffffff;

            --brown: #493936;
            --brown-light: #705b55;
            --muted: #927f7b;

            --border: #eee1da;

            --shadow-sm: 0 4px 15px rgba(91, 65, 57, .05);
            --shadow-md: 0 10px 30px rgba(91, 65, 57, .09);

            --navbar-height: 82px;
            --container: 1400px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 105px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--brown);
            line-height: 1.65;
            overflow-x: hidden;
        }

        body.menu-open {
            overflow: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        /* =================================
           NAVBAR
        ================================= */

        .user-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            background: rgba(255, 250, 247, .94);
            border-bottom: 1px solid rgba(234, 219, 210, .8);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            transition: box-shadow .25s ease;
        }

        .user-navbar.scrolled {
            box-shadow: 0 7px 25px rgba(73, 57, 54, .08);
        }

        .navbar-container {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;

            width: 100%;
            max-width: var(--container);
            min-height: var(--navbar-height);

            padding: 10px 5%;
            margin: 0 auto;
        }

        /* LOGO */

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            min-width: 145px;
        }

        .navbar-brand img {
            width: 150px;
            height: 58px;
            object-fit: contain;
            object-position: left center;
        }

        .navbar-brand-fallback {
            display: none;
            align-items: center;
            gap: 9px;
            color: var(--rose-dark);
        }

        .navbar-brand-fallback i {
            font-size: 23px;
        }

        .navbar-brand-fallback span {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* DESKTOP MENU */

        .navbar-menu {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            list-style: none;
        }

        .navbar-menu li {
            list-style: none;
        }

        .navbar-menu a {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            min-height: 42px;
            padding: 10px 12px;

            border-radius: 10px;

            color: #806c67;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;

            transition: .2s ease;
        }

        .navbar-menu a:hover {
            color: var(--rose-dark);
            background: var(--rose-pale);
        }

        .navbar-menu a.active {
            color: var(--rose-deep);
            background: linear-gradient(120deg, #f5e6e6, #fbf1ed);
            font-weight: 800;
        }

        .navbar-menu a.active::after {
            content: "";
            position: absolute;
            bottom: 4px;
            left: 50%;
            width: 15px;
            height: 2px;
            border-radius: 5px;
            background: var(--rose);
            transform: translateX(-50%);
        }

        /* ACTION BUTTON */

        .navbar-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-shrink: 0;
        }

        .btn-navbar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            min-height: 42px;
            padding: 10px 16px;

            border: 1px solid transparent;
            border-radius: 11px;

            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;

            transition: .22s ease;
        }

        .btn-login {
            color: var(--rose-dark);
            background: #fff;
            border-color: var(--border);
        }

        .btn-login:hover {
            color: var(--rose-deep);
            background: var(--rose-pale);
            border-color: #d9b9b7;
        }

        .btn-register {
            color: #fff;
            background: linear-gradient(135deg, var(--rose), var(--rose-dark));
            border-color: var(--rose-dark);
            box-shadow: 0 5px 13px rgba(150, 105, 110, .16);
        }

        .btn-register:hover {
            color: #fff;
            background: var(--rose-deep);
            border-color: var(--rose-deep);
            box-shadow: 0 7px 17px rgba(128, 87, 93, .2);
            transform: translateY(-2px);
        }

        .btn-navbar i {
            font-size: 12px;
        }

        /* USER ACCOUNT */

        .btn-account {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            min-height: 43px;
            padding: 5px 13px 5px 6px;
            border: 1px solid var(--border);
            border-radius: 30px;
            background: #fff;
            color: var(--brown);
            transition: .2s ease;
        }

        .btn-account:hover {
            border-color: var(--rose);
            background: var(--rose-pale);
        }

        .account-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 31px;
            height: 31px;
            border-radius: 50%;
            color: #fff;
            background: linear-gradient(135deg, #c99a9d, #96696e);
            font-size: 12px;
        }

        .account-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            line-height: 1.3;
        }

        .account-name {
            max-width: 105px;
            overflow: hidden;
            color: var(--brown);
            font-size: 11px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .account-label {
            color: var(--muted);
            font-size: 9px;
        }

        .account-chevron {
            color: var(--muted);
            font-size: 10px;
        }

        /* MOBILE TOGGLE */

        .navbar-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;

            width: 42px;
            height: 42px;

            border: 1px solid var(--border);
            border-radius: 11px;

            color: var(--rose-dark);
            background: #fff;

            font-size: 17px;
            cursor: pointer;
            transition: .2s ease;
        }

        .navbar-toggle:hover {
            background: var(--rose-pale);
            border-color: var(--rose);
        }

        /* =================================
           MAIN CONTENT
        ================================= */

        .user-main {
            width: 100%;
            min-height: calc(100vh - var(--navbar-height));
        }

        .user-content {
            width: 100%;
            max-width: var(--container);
            padding: 32px 5%;
            margin: 0 auto;
        }

        /* =================================
           FOOTER
        ================================= */

        .user-footer {
            position: relative;
            overflow: hidden;
            padding: 48px 5% 22px;
            background: #fff;
            border-top: 1px solid var(--border);
        }

        .footer-container {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            gap: 35px;

            width: 100%;
            max-width: var(--container);
            margin: 0 auto;
        }

        .footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;

            color: var(--rose-dark);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .footer-brand i {
            font-family: 'DM Sans', sans-serif;
            font-size: 19px;
        }

        .footer-description {
            max-width: 320px;
            margin-top: 11px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .footer-heading {
            margin-bottom: 13px;
            color: var(--brown);
            font-size: 13px;
            font-weight: 800;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
            list-style: none;
        }

        .footer-links a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            color: var(--muted);
            font-size: 12px;
            transition: .2s ease;
        }

        .footer-links a:hover {
            color: var(--rose-dark);
            transform: translateX(3px);
        }

        .footer-links i {
            width: 14px;
            color: var(--rose);
            font-size: 11px;
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            max-width: var(--container);
            margin: 35px auto 0;
            padding-top: 18px;

            border-top: 1px solid var(--border);
        }

        .footer-copy {
            color: var(--muted);
            font-size: 11px;
        }

        .footer-socials {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-socials a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 31px;
            height: 31px;
            border-radius: 9px;
            color: var(--rose-dark);
            background: var(--rose-pale);
            transition: .2s ease;
        }

        .footer-socials a:hover {
            color: #fff;
            background: var(--rose-dark);
            transform: translateY(-2px);
        }

        /* =================================
           RESPONSIVE TABLET
        ================================= */

        @media (max-width: 1150px) {
            .navbar-container {
                gap: 12px;
                padding-right: 3%;
                padding-left: 3%;
            }

            .navbar-brand {
                min-width: 115px;
            }

            .navbar-brand img {
                width: 120px;
            }

            .navbar-menu {
                gap: 1px;
            }

            .navbar-menu a {
                padding: 9px 8px;
                font-size: 11px;
            }

            .btn-navbar {
                padding: 9px 11px;
                font-size: 11px;
            }
        }

        /* =================================
           RESPONSIVE MOBILE
        ================================= */

        @media (max-width: 900px) {
            :root {
                --navbar-height: 72px;
            }

            .navbar-container {
                min-height: var(--navbar-height);
                padding: 8px 5%;
            }

            .navbar-brand {
                min-width: 0;
            }

            .navbar-brand img {
                width: 125px;
                height: 51px;
            }

            .navbar-toggle {
                display: inline-flex;
                order: 3;
            }

            .navbar-actions {
                margin-left: auto;
            }

            .navbar-menu {
                position: absolute;
                top: calc(100% + 1px);
                right: 0;
                left: 0;

                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 5px;

                max-height: 0;
                padding: 0 5%;
                overflow: hidden;

                border-bottom: 0 solid var(--border);
                background: rgba(255, 250, 247, .99);

                box-shadow: none;
                visibility: hidden;
                opacity: 0;

                transition:
                    max-height .3s ease,
                    padding .3s ease,
                    opacity .2s ease,
                    visibility .2s ease;
            }

            .navbar-menu.open {
                max-height: calc(100vh - var(--navbar-height));
                padding: 15px 5% 20px;
                overflow-y: auto;
                border-bottom-width: 1px;
                box-shadow: 0 15px 25px rgba(65, 42, 39, .08);
                visibility: visible;
                opacity: 1;
            }

            .navbar-menu li {
                width: 100%;
            }

            .navbar-menu a {
                display: flex;
                justify-content: flex-start;
                width: 100%;
                min-height: 45px;
                padding: 12px 15px;
                border-radius: 10px;
                font-size: 13px;
            }

            .navbar-menu a.active::after {
                display: none;
            }

            .navbar-menu a.active::before {
                position: absolute;
                top: 10px;
                bottom: 10px;
                left: 0;
                width: 3px;
                border-radius: 0 4px 4px 0;
                background: var(--rose);
                content: "";
            }

            .user-content {
                padding: 27px 5%;
            }

            .footer-container {
                grid-template-columns: 1fr 1fr;
            }

            .footer-about {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 520px) {
            .navbar-container {
                gap: 7px;
                padding-right: 4%;
                padding-left: 4%;
            }

            .navbar-brand img {
                width: 100px;
                height: 46px;
            }

            .navbar-actions {
                gap: 6px;
            }

            .btn-navbar {
                min-height: 37px;
                gap: 5px;
                padding: 8px 10px;
                border-radius: 9px;
                font-size: 10px;
            }

            .btn-navbar i {
                font-size: 10px;
            }

            .navbar-toggle {
                width: 37px;
                height: 37px;
                border-radius: 9px;
                font-size: 15px;
            }

            .btn-account {
                min-height: 37px;
                padding: 4px 8px 4px 4px;
                gap: 6px;
            }

            .account-avatar {
                width: 27px;
                height: 27px;
                font-size: 10px;
            }

            .account-name {
                max-width: 65px;
                font-size: 10px;
            }

            .account-label,
            .account-chevron {
                display: none;
            }

            .user-content {
                padding: 21px 4%;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .footer-about {
                grid-column: auto;
            }

            .user-footer {
                padding: 32px 5% 18px;
            }

            .footer-bottom {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 25px;
            }
        }

        @media (max-width: 370px) {
            .navbar-container {
                gap: 5px;
            }

            .navbar-brand img {
                width: 82px;
            }

            .btn-navbar {
                padding: 8px;
                font-size: 9px;
            }

            .navbar-toggle {
                width: 34px;
                height: 34px;
            }
        }

        /* ACCESSIBILITY */

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid rgba(184, 137, 141, .45);
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }

       
    </style>
     
        @yield('styles')
</head>

<body>

    {{-- NAVBAR --}}
    <header class="user-navbar" id="userNavbar">
        <nav class="navbar-container" aria-label="Navigasi utama">

            {{-- LOGO --}}
            <a href="{{ url('/') }}"
               class="navbar-brand"
               aria-label="JAITIN Beranda">

                <img
                    src="{{ asset('storage/logo2.png') }}"
                    alt="Logo JAITIN"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                >

                <span class="navbar-brand-fallback">
                    <i class="fas fa-scissors"></i>
                    <span>JAITIN</span>
                </span>
            </a>

            {{-- MENU --}}
            <ul class="navbar-menu" id="userNavbarMenu">

                <li>
                    <a href="{{ url('/') }}"
                       class="{{ request()->is('/') ? 'active' : '' }}">
                        Beranda
                    </a>
                </li>

                <li>
                    <a href="{{ url('/katalog-model') }}"
                       class="{{ request()->is('katalog-model*') ? 'active' : '' }}">
                        Katalog Model
                    </a>
                </li>

                <li>
                    <a href="{{ url('/layanan-jahit') }}"
                       class="{{ request()->is('layanan-jahit*') ? 'active' : '' }}">
                        Layanan Jahit
                    </a>
                </li>

                <li>
                    <a href="{{ url('/cara-pemesanan') }}"
                       class="{{ request()->is('cara-pemesanan*') ? 'active' : '' }}">
                        Cara Pemesanan
                    </a>
                </li>

                <li>
                    <a href="{{ url('/tentang-kami') }}"
                       class="{{ request()->is('tentang-kami*') ? 'active' : '' }}">
                        Tentang Kami
                    </a>
                </li>

                <li>
                    <a href="{{ url('/kontak') }}"
                       class="{{ request()->is('kontak*') ? 'active' : '' }}">
                        Kontak
                    </a>
                </li>

            </ul>

            {{-- ACTION --}}
            <div class="navbar-actions">

                @guest

                    <a href="{{ route('login') }}" class="btn-navbar btn-login">
                        <i class="fas fa-right-to-bracket"></i>
                        <span>Masuk</span>
                    </a>

                    <a href="{{ route('register') }}" class="btn-navbar btn-register">
                        <i class="fas fa-user-plus"></i>
                        <span>Daftar</span>
                    </a>

                @else

                    @php
                        $user = Auth::user();

                        $dashboardUrl = match($user->role ?? '') {
                            'admin' => route('admin.dashboard'),
                            'karyawan' => route('karyawan.dashboard'),
                            'pelanggan' => route('pelanggan.dashboard'),
                            default => url('/')
                        };
                    @endphp

                    <a href="{{ $dashboardUrl }}" class="btn-account">

                        <span class="account-avatar">
                            <i class="fas fa-user"></i>
                        </span>

                        <span class="account-text">
                            <span class="account-name">
                                {{ Auth::user()->nama ?? 'Akun Saya' }}
                            </span>

                            <span class="account-label">
                                Dashboard Saya
                            </span>
                        </span>

                        <i class="fas fa-chevron-down account-chevron"></i>

                    </a>

                @endguest

            </div>

            {{-- MOBILE TOGGLE --}}
            <button
                type="button"
                class="navbar-toggle"
                id="userNavbarToggle"
                aria-label="Buka menu navigasi"
                aria-controls="userNavbarMenu"
                aria-expanded="false"
            >
                <i class="fas fa-bars"></i>
            </button>

        </nav>
    </header>

    {{-- KONTEN HALAMAN --}}
    <main class="user-main">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="user-footer">

        <div class="footer-container">

            <div class="footer-about">

                <a href="{{ url('/') }}" class="footer-brand">
                    <i class="fas fa-scissors"></i>
                    JAITIN
                </a>

                <p class="footer-description">
                    Solusi pemesanan jahitan yang mudah, praktis, dan terpercaya.
                    Wujudkan pakaian sesuai gaya dan ukuran yang Anda inginkan
                    bersama JAITIN.
                </p>

            </div>

            <div>
                <h4 class="footer-heading">Navigasi</h4>

                <ul class="footer-links">
                    <li>
                        <a href="{{ url('/') }}">
                            <i class="fas fa-house"></i>
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/katalog-model') }}">
                            <i class="fas fa-shirt"></i>
                            Katalog Model
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/layanan-jahit') }}">
                            <i class="fas fa-scissors"></i>
                            Layanan Jahit
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/cara-pemesanan') }}">
                            <i class="fas fa-list-check"></i>
                            Cara Pemesanan
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="footer-heading">Informasi</h4>

                <ul class="footer-links">
                    <li>
                        <a href="{{ url('/tentang-kami') }}">
                            <i class="fas fa-circle-info"></i>
                            Tentang Kami
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/kontak') }}">
                            <i class="fas fa-envelope"></i>
                            Kontak
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('login') }}">
                            <i class="fas fa-right-to-bracket"></i>
                            Masuk Akun
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i>
                            Daftar Akun
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">

            <p class="footer-copy">
                &copy; {{ date('Y') }} JAITIN. Hak cipta dilindungi.
            </p>

            <div class="footer-socials">
                <a href="{{ url('/kontak') }}" aria-label="Kontak">
                    <i class="fas fa-envelope"></i>
                </a>

                <a href="{{ url('/tentang-kami') }}" aria-label="Tentang JAITIN">
                    <i class="fas fa-heart"></i>
                </a>
            </div>

        </div>

    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const navbar = document.getElementById('userNavbar');
            const toggle = document.getElementById('userNavbarToggle');
            const menu = document.getElementById('userNavbarMenu');

            if (!navbar || !toggle || !menu) {
                return;
            }

            const icon = toggle.querySelector('i');

            function openMenu() {
                menu.classList.add('open');
                document.body.classList.add('menu-open');

                toggle.setAttribute('aria-expanded', 'true');
                toggle.setAttribute('aria-label', 'Tutup menu navigasi');

                icon.classList.remove('fa-bars');
                icon.classList.add('fa-xmark');
            }

            function closeMenu() {
                menu.classList.remove('open');
                document.body.classList.remove('menu-open');

                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Buka menu navigasi');

                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
            }

            toggle.addEventListener('click', function () {
                const isOpen = menu.classList.contains('open');

                if (isOpen) {
                    closeMenu();
                } else {
                    openMenu();
                }
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('click', function (event) {
                if (
                    menu.classList.contains('open') &&
                    !navbar.contains(event.target)
                ) {
                    closeMenu();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMenu();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 900) {
                    closeMenu();
                }
            });

            function handleNavbarScroll() {
                navbar.classList.toggle('scrolled', window.scrollY > 10);
            }

            handleNavbarScroll();

            window.addEventListener('scroll', handleNavbarScroll, {
                passive: true
            });

        });

        @yield('scripts')
    </script>

</body>
</html>
