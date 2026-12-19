
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Pelanggan - JAITIN')</title>

    <meta name="theme-color" content="#faf7f4">
    <meta name="description" content="JAITIN - Layanan jahit dan pengelolaan pesanan pelanggan.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">

    <style>
        :root {
            color-scheme: light;

            --primary: #b87983;
            --primary-dark: #96696e;
            --primary-deep: #80575d;
            --primary-light: #f5e6e4;
            --primary-soft: #fcf4f1;

            --mauve: #94718f;
            --mauve-dark: #785a76;
            --mauve-soft: #f1eaf1;

            --peach: #e8b49f;
            --peach-soft: #fff0e8;

            --gold: #c7a96b;
            --gold-soft: #faf3e4;

            --sage: #849b87;
            --sage-soft: #edf3ed;

            --cream: #faf7f4;
            --white: #fffdfb;

            --text: #493936;
            --text-soft: #725b56;
            --muted: #95817c;
            --border: #eee3dd;

            --sidebar-width: 278px;

            --shadow-xs: 0 2px 8px rgba(91, 62, 57, .035);
            --shadow-sm: 0 5px 16px rgba(91, 62, 57, .055);
            --shadow-md: 0 12px 32px rgba(91, 62, 57, .085);
            --shadow-lg: 0 20px 55px rgba(91, 62, 57, .13);

            --transition: .28s cubic-bezier(.4, 0, .2, 1);
        }

        /* ==========================================
           RESET & BASE
        ========================================== */

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
            scrollbar-gutter: stable;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            overflow-x: hidden;

            background:
                radial-gradient(
                    ellipse at 95% 0%,
                    rgba(232, 180, 159, .15),
                    transparent 33%
                ),
                radial-gradient(
                    ellipse at 0% 100%,
                    rgba(148, 113, 143, .09),
                    transparent 34%
                ),
                linear-gradient(135deg, #faf7f4 0%, #fcf8f5 50%, #f9f5f2 100%);

            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        body.sidebar-open {
            overflow: hidden;
            touch-action: none;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        button:focus-visible,
        a:focus-visible {
            outline: 3px solid rgba(184, 121, 131, .48);
            outline-offset: 3px;
        }

        .material-symbols-rounded {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            font-family: 'Material Symbols Rounded';
            font-weight: normal;
            font-style: normal;
            font-size: 24px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            font-feature-settings: 'liga';
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;

            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24;
        }

        /* ==========================================
           MAIN LAYOUT
        ========================================== */

        .layout {
            min-height: 100vh;
            min-height: 100dvh;
        }

        .main {
            min-width: 0;
            min-height: 100vh;
            min-height: 100dvh;

            margin-left: var(--sidebar-width);
            padding: 34px 42px 45px;

            transition: margin-left var(--transition);
        }

        /* ==========================================
           SIDEBAR
        ========================================== */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1100;

            display: flex;
            flex-direction: column;

            width: var(--sidebar-width);
            height: 100vh;
            height: 100dvh;
            min-height: 0;

            padding: 24px 18px 19px;

            overflow-x: hidden;
            overflow-y: auto;
            overscroll-behavior-y: contain;

            background:
                radial-gradient(
                    ellipse at 0% 0%,
                    rgba(248, 229, 225, .82),
                    transparent 38%
                ),
                radial-gradient(
                    ellipse at 100% 65%,
                    rgba(241, 234, 241, .3),
                    transparent 38%
                ),
                linear-gradient(
                    180deg,
                    #fffdfb 0%,
                    #fffaf7 52%,
                    #faf4f0 100%
                );

            border-right: 1px solid rgba(235, 219, 211, .8);

            box-shadow: 8px 0 35px rgba(92, 63, 58, .035);

            transition:
                transform var(--transition),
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

        /* ==========================================
           BRAND
        ========================================== */

        .logo-area {
            display: flex;
            flex-direction: column;
            align-items: center;

            padding: 5px 5px 23px;
            margin-bottom: 25px;

            border-bottom: 1px solid rgba(234, 219, 213, .85);
        }

        .logo-circle {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: center;

            width: 100%;
            min-height: 112px;
            padding: 12px;

            overflow: hidden;

            border: 1px solid #efdfd9;
            border-radius: 21px;

            background:
                radial-gradient(
                    circle at 85% 10%,
                    rgba(255, 255, 255, .95),
                    transparent 42%
                ),
                linear-gradient(145deg, #fffaf7, #f8eeea);

            box-shadow:
                0 5px 18px rgba(128, 87, 93, .045),
                inset 0 1px 0 rgba(255, 255, 255, .9);

            transition: var(--transition);
        }

        .logo-circle::before,
        .logo-circle::after {
            position: absolute;
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .logo-circle::before {
            top: -53px;
            right: -35px;

            width: 125px;
            height: 125px;

            background: rgba(201, 151, 145, .09);
        }

        .logo-circle::after {
            bottom: -65px;
            left: -35px;

            width: 125px;
            height: 125px;

            background: rgba(148, 113, 143, .08);
        }

        .logo-circle:hover {
            border-color: #dfc0bb;
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .logo-circle img {
            position: relative;
            z-index: 1;

            display: block;

            width: 100%;
            max-width: 195px;
            height: 88px;

            object-fit: contain;
            object-position: center;

            transition: transform .35s ease;
        }

        .logo-circle:hover img {
            transform: scale(1.045);
        }

        .brand-caption {
            margin-top: 13px;

            color: #aa8983;

            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;

            text-align: center;
            text-transform: uppercase;
        }

        /* ==========================================
           MENU HEADING
        ========================================== */

        .menu-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 12px;
            margin-bottom: 12px;

            color: #b29c96;

            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.7px;

            text-transform: uppercase;
        }

        .menu-heading::after {
            width: 27px;
            height: 1px;

            background: linear-gradient(90deg, #eadbd5, transparent);

            content: "";
        }

        /* ==========================================
           NAVIGATION
        ========================================== */

        .menu {
            display: flex;
            flex-direction: column;
            gap: 6px;

            padding: 0;
            margin: 0;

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
            min-height: 50px;

            padding: 10px 13px;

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

        .menu-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            width: 33px;
            height: 33px;

            border: 1px solid rgba(239, 224, 218, .7);
            border-radius: 11px;

            background: linear-gradient(145deg, #fbf3ef, #f6eae6);
            color: #aa8581;

            transition: var(--transition);
        }

        .menu-icon .material-symbols-rounded {
            font-size: 19px;
        }

        .menu a > span:last-child {
            flex: 1;
            min-width: 0;

            overflow: hidden;

            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .menu a:hover {
            border-color: #f0e0dc;
            background: linear-gradient(110deg, #fcf2ef, #fff9f6);

            color: var(--primary-deep);

            transform: translateX(3px);
        }

        .menu a:hover .menu-icon {
            border-color: #ecd7d2;
            background: #f1dfdc;
            color: var(--primary-deep);

            transform: scale(1.07);
        }

        .menu a.active {
            border-color: #ecd9d5;

            background:
                linear-gradient(
                    110deg,
                    rgba(245, 230, 228, .98),
                    rgba(252, 241, 237, .98)
                );

            color: #875c62;

            font-weight: 800;

            box-shadow:
                0 5px 14px rgba(152, 103, 109, .065),
                inset 0 1px 0 rgba(255, 255, 255, .8);
        }

        .menu a.active .menu-icon {
            border-color: rgba(255, 255, 255, .8);
            background: rgba(255, 255, 255, .85);
            color: #98676d;
        }

        .menu a.active::before {
            position: absolute;

            top: 10px;
            bottom: 10px;
            left: 0;

            width: 4px;

            border-radius: 0 5px 5px 0;

            background: linear-gradient(180deg, #d2a09a, #98676d);

            content: "";
        }

        .menu a:active {
            transform: scale(.985);
        }

        /* ==========================================
           MENU DIVIDER
        ========================================== */

        .menu-divider {
            height: 1px;

            margin: 21px 7px;

            background: linear-gradient(
                90deg,
                transparent,
                #eadbd5 25%,
                #eadbd5 75%,
                transparent
            );
        }

        /* ==========================================
           SIDEBAR PROMO
        ========================================== */

        .sidebar-promo {
            position: relative;

            margin-top: 20px;
            padding: 18px;

            overflow: hidden;

            border: 1px solid #efdfdb;
            border-radius: 18px;

            background:
                radial-gradient(
                    circle at 100% 0%,
                    rgba(255, 255, 255, .9),
                    transparent 48%
                ),
                linear-gradient(145deg, #f7e8e5, #fff7f2);

            box-shadow: 0 5px 17px rgba(128, 87, 93, .045);

            transition: var(--transition);
        }

        .sidebar-promo::after {
            position: absolute;

            right: -39px;
            bottom: -47px;

            width: 130px;
            height: 130px;

            border-radius: 50%;

            background: rgba(184, 137, 141, .1);

            content: "";
        }

        .sidebar-promo:hover {
            border-color: #e4c9c3;
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .promo-icon {
            position: relative;
            z-index: 1;

            display: flex;
            align-items: center;
            justify-content: center;

            width: 41px;
            height: 41px;

            margin-bottom: 13px;

            border: 1px solid rgba(184, 137, 141, .15);
            border-radius: 13px;

            background: rgba(255, 255, 255, .8);
            color: var(--primary-dark);
        }

        .promo-icon .material-symbols-rounded {
            font-size: 22px;
        }

        .sidebar-promo h4 {
            position: relative;
            z-index: 1;

            margin: 0 0 7px;

            color: #79575a;

            font-size: 12px;
            font-weight: 800;
        }

        .sidebar-promo p {
            position: relative;
            z-index: 1;

            margin: 0;

            color: #927876;

            font-size: 10.5px;
            line-height: 1.85;
        }

        /* ==========================================
           SIDEBAR BOTTOM
        ========================================== */

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 22px;
        }

        .profile-card {
            display: flex;
            align-items: center;
            gap: 11px;

            padding: 12px;
            margin-bottom: 11px;

            border: 1px solid var(--border);
            border-radius: 15px;

            background: rgba(255, 253, 251, .88);

            box-shadow: var(--shadow-xs);

            transition: var(--transition);
        }

        .profile-card:hover {
            border-color: #e4c9c3;
            background: #fff9f6;
            box-shadow: var(--shadow-sm);
        }

        .profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;

            flex: 0 0 43px;

            width: 43px;
            height: 43px;

            border: 1px solid #ead5d1;
            border-radius: 14px;

            background: linear-gradient(145deg, #f4dfdc, #e9c9c5);
            color: #875d62;
        }

        .profile-avatar .material-symbols-rounded {
            font-size: 23px;
        }

        .profile-details {
            flex: 1;
            min-width: 0;
        }

        .profile-name {
            overflow: hidden;

            color: #624b47;

            font-size: 11.5px;
            font-weight: 800;

            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .profile-role {
            display: flex;
            align-items: center;
            gap: 6px;

            margin-top: 5px;

            color: #a18d87;

            font-size: 9.5px;
            font-weight: 600;
        }

        .profile-role::before {
            width: 6px;
            height: 6px;

            border-radius: 50%;
            background: #8ba58c;

            box-shadow: 0 0 0 3px rgba(139, 165, 140, .12);

            content: "";
        }

        /* ==========================================
           LOGOUT
        ========================================== */

        .logout button {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 11px;

            width: 100%;
            min-height: 48px;

            padding: 11px 14px;

            border: 1px solid #efdddd;
            border-radius: 14px;

            background: #fff7f5;
            color: #a26469;

            font-size: 12px;
            font-weight: 800;

            cursor: pointer;

            transition: var(--transition);
        }

        .logout button .material-symbols-rounded {
            font-size: 20px;
        }

        .logout button:hover {
            border-color: var(--primary-dark);

            background: linear-gradient(110deg, #98676d, #80575d);
            color: #fff;

            box-shadow: 0 8px 19px rgba(128, 87, 93, .2);

            transform: translateY(-2px);
        }

        .logout button:active {
            transform: scale(.98);
        }

        /* ==========================================
           MAIN TOPBAR
        ========================================== */

        .topbar {
            display: flex;
            align-items: center;
            gap: 18px;

            min-width: 0;
            min-height: 68px;

            margin-bottom: 32px;
        }

        /* ==========================================
           MOBILE SIDEBAR BUTTON
        ========================================== */

        .sidebar-toggle {
            display: none;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            width: 46px;
            height: 46px;

            border: 1px solid var(--border);
            border-radius: 15px;

            background: var(--white);
            color: var(--primary-dark);

            box-shadow: var(--shadow-sm);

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

        .sidebar-toggle .material-symbols-rounded {
            font-size: 24px;
        }

        /* ==========================================
           PAGE HEADING
        ========================================== */

        .heading {
            position: relative;

            flex: 1;
            min-width: 0;

            padding: 3px 0 3px 19px;
        }

        .heading::before {
            position: absolute;

            top: 3px;
            bottom: 3px;
            left: 0;

            width: 4px;

            border-radius: 10px;

            background: linear-gradient(180deg, #d6aaa3, #98676d);

            content: "";
        }

        .page-kicker {
            display: flex;
            align-items: center;
            gap: 7px;

            margin-bottom: 7px;

            color: #b08a84;

            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.8px;

            text-transform: uppercase;
        }

        .page-kicker .material-symbols-rounded {
            font-size: 15px;
            color: var(--gold);
        }

        .topbar h1 {
            margin: 0;

            color: var(--text);

            font-family: 'Playfair Display', serif;

            font-size: clamp(24px, 2.1vw, 32px);
            font-weight: 700;

            line-height: 1.3;
            letter-spacing: -.6px;

            overflow-wrap: anywhere;
        }

        .topbar p {
            max-width: 650px;

            margin: 7px 0 0;

            color: var(--muted);

            font-size: 12.5px;
            font-weight: 500;

            line-height: 1.75;
        }

        /* ==========================================
           USER INFO
        ========================================== */

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;

            flex-shrink: 0;

            max-width: 235px;
            min-height: 52px;

            padding: 7px 15px 7px 9px;

            border: 1px solid var(--border);
            border-radius: 16px;

            background: rgba(255, 253, 251, .94);
            color: var(--primary-dark);

            box-shadow: var(--shadow-sm);

            transition: var(--transition);
        }

        .user-info:hover {
            border-color: #e2c8c3;
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }

        .user-avatar {
            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            width: 36px;
            height: 36px;

            border: 1px solid #ead5d1;
            border-radius: 12px;

            background: linear-gradient(145deg, #f4dfdc, #e9c9c5);
            color: #875d62;
        }

        .user-avatar .material-symbols-rounded {
            font-size: 21px;
        }

        .user-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;

            min-width: 0;
        }

        .user-meta strong {
            overflow: hidden;

            color: #72565a;

            font-size: 11px;
            font-weight: 800;

            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-meta small {
            color: #ad9993;

            font-size: 9px;
            font-weight: 600;
        }

        /* ==========================================
           PAGE CONTENT
        ========================================== */

        .page-content {
            width: 100%;
            min-width: 0;

            animation: pageEnter .45s ease both;
        }

        @keyframes pageEnter {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==========================================
           SCROLLBAR
        ========================================== */

        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            border-radius: 20px;
            background: #dfc9c3;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #c9a39d;
        }

        /* ==========================================
           MOBILE OVERLAY
        ========================================== */

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            z-index: 1090;

            display: block;

            width: 100%;
            height: 100%;
            padding: 0;

            border: 0;

            background: rgba(39, 27, 26, .45);

            -webkit-backdrop-filter: blur(5px);
            backdrop-filter: blur(5px);

            opacity: 0;
            visibility: hidden;
            pointer-events: none;

            transition:
                opacity .25s ease,
                visibility .25s ease;
        }

        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        /* ==========================================
           TABLET
        ========================================== */

        @media (max-width: 1100px) {
            :root {
                --sidebar-width: 250px;
            }

            .main {
                padding: 28px 27px 38px;
            }

            .topbar {
                gap: 15px;
            }

            .user-info {
                max-width: 205px;
            }
        }

        /* ==========================================
           MOBILE
        ========================================== */

        @media (max-width: 800px) {
            .sidebar {
                width: 285px;
                max-width: 88vw;

                padding: 22px 17px 18px;

                border-right: none;
                border-radius: 0 21px 21px 0;

                box-shadow: 15px 0 45px rgba(65, 42, 39, .14);

                transform: translateX(-105%);
                visibility: hidden;

                transition:
                    transform var(--transition),
                    visibility var(--transition),
                    box-shadow var(--transition);
            }

            .sidebar.open {
                transform: translateX(0);
                visibility: visible;
            }

            .main {
                margin-left: 0;
                padding: 24px 22px 35px;
            }

            .sidebar-toggle {
                display: inline-flex;
            }

            .topbar {
                align-items: flex-start;
                flex-wrap: wrap;

                gap: 14px;
                margin-bottom: 27px;
            }

            .heading {
                padding-top: 3px;
            }

            .topbar h1 {
                font-size: 26px;
            }

            .user-info {
                margin-left: auto;
            }
        }

        /* ==========================================
           SMALL MOBILE
        ========================================== */

        @media (max-width: 520px) {
            .main {
                padding: 19px 14px 28px;
            }

            .topbar {
                gap: 11px;
                margin-bottom: 23px;
            }

            .sidebar-toggle {
                width: 42px;
                height: 42px;
                border-radius: 13px;
            }

            .heading {
                padding-left: 13px;
            }

            .heading::before {
                width: 3px;
            }

            .page-kicker {
                gap: 5px;
                margin-bottom: 5px;

                font-size: 8px;
                letter-spacing: 1.3px;
            }

            .page-kicker .material-symbols-rounded {
                font-size: 13px;
            }

            .topbar h1 {
                font-size: 22px;
                line-height: 1.35;
            }

            .topbar p {
                margin-top: 5px;

                font-size: 11px;
                line-height: 1.65;
            }

            .user-info {
                flex: 0 0 100%;
                max-width: none;

                margin-left: 53px;
                margin-top: -1px;

                padding: 8px 11px;
            }

            .user-meta strong {
                max-width: 230px;
            }
        }

        /* ==========================================
           VERY SMALL SCREEN
        ========================================== */

        @media (max-width: 360px) {
            .main {
                padding-right: 11px;
                padding-left: 11px;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .topbar p {
                font-size: 10.5px;
            }

            .heading {
                min-width: 0;
            }
        }

        /* ==========================================
           SHORT SCREEN
        ========================================== */

        @media (max-height: 700px) {
            .sidebar {
                padding-top: 16px;
                padding-bottom: 13px;
            }

            .logo-area {
                padding-bottom: 15px;
                margin-bottom: 17px;
            }

            .logo-circle {
                min-height: 80px;
            }

            .logo-circle img {
                height: 70px;
            }

            .sidebar-promo {
                margin-top: 12px;
                padding: 13px;
            }

            .sidebar-bottom {
                padding-top: 14px;
            }
        }

        /* ==========================================
           REDUCED MOTION
        ========================================== */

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

    @yield('styles')
</head>

<body>

<div class="layout">

    {{-- SIDEBAR PELANGGAN --}}
    <aside
        class="sidebar"
        id="sidebar"
        aria-label="Navigasi pelanggan"
        aria-hidden="false"
        inert
    >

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

        {{-- MENU UTAMA --}}
        <div class="menu-heading">
            Menu Utama
        </div>

        <ul class="menu">

            <li>
                <a
                    href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    @if(request()->routeIs('dashboard')) aria-current="page" @endif
                >
                    <span class="menu-icon">
                        <span class="material-symbols-rounded" aria-hidden="true">space_dashboard</span>
                    </span>

                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a
                    href="{{ route('pelanggan.pesanan.create') }}"
                    class="{{ request()->routeIs('pelanggan.pesanan.create') ? 'active' : '' }}"
                    @if(request()->routeIs('pelanggan.pesanan.create')) aria-current="page" @endif
                >
                    <span class="menu-icon">
                        <span class="material-symbols-rounded" aria-hidden="true">content_cut</span>
                    </span>

                    <span>Pesan Jasa Jahit</span>
                </a>
            </li>

            <li>
                <a
                    href="{{ route('pelanggan.pesanan.index') }}"
                    class="{{ request()->routeIs('pelanggan.pesanan.index') ? 'active' : '' }}"
                    @if(request()->routeIs('pelanggan.pesanan.index')) aria-current="page" @endif
                >
                    <span class="menu-icon">
                        <span class="material-symbols-rounded" aria-hidden="true">receipt_long</span>
                    </span>

                    <span>Pesanan Saya</span>
                </a>
            </li>

        </ul>

        <div class="menu-divider"></div>

        {{-- LAYANAN SAYA --}}
        <div class="menu-heading">
            Layanan Saya
        </div>

        <ul class="menu">

            <li>
                <a
                    href="{{ route('pelanggan.ukuran.index') }}"
                    class="{{ request()->routeIs('pelanggan.ukuran.*') ? 'active' : '' }}"
                    @if(request()->routeIs('pelanggan.ukuran.*')) aria-current="page" @endif
                >
                    <span class="menu-icon">
                        <span class="material-symbols-rounded" aria-hidden="true">straighten</span>
                    </span>

                    <span>Ukuran Saya</span>
                </a>
            </li>

            <li>
                <a
                    href="{{ route('pelanggan.pembayaran.index') }}"
                    class="{{ request()->routeIs('pelanggan.pembayaran.*') ? 'active' : '' }}"
                    @if(request()->routeIs('pelanggan.pembayaran.*')) aria-current="page" @endif
                >
                    <span class="menu-icon">
                        <span class="material-symbols-rounded" aria-hidden="true">payments</span>
                    </span>

                    <span>Pembayaran</span>
                </a>
            </li>

            <li>
                <a
                    href="{{ route('pelanggan.revisi.index') }}"
                    class="{{ request()->routeIs('pelanggan.revisi.*') ? 'active' : '' }}"
                    @if(request()->routeIs('pelanggan.revisi.*')) aria-current="page" @endif
                >
                    <span class="menu-icon">
                        <span class="material-symbols-rounded" aria-hidden="true">history</span>
                    </span>

                    <span>Riwayat Revisi</span>
                </a>
            </li>

            <li>
                <a
                    href="{{ route('pelanggan.pengambilan.index') }}"
                    class="{{ request()->routeIs('pelanggan.pengambilan.*') ? 'active' : '' }}"
                    @if(request()->routeIs('pelanggan.pengambilan.*')) aria-current="page" @endif
                >
                    <span class="menu-icon">
                        <span class="material-symbols-rounded" aria-hidden="true">inventory_2</span>
                    </span>

                    <span>Pengambilan</span>
                </a>
            </li>

        </ul>

        {{-- PROMO SIDEBAR --}}
        <div class="sidebar-promo">

            <div class="promo-icon">
                <span class="material-symbols-rounded" aria-hidden="true">styler</span>
            </div>

            <h4>Jahitan Sesuai Keinginan</h4>

            <p>
                Pesan jahitan Anda dengan mudah dan pantau
                setiap prosesnya melalui layanan JAITIN.
            </p>

        </div>

        {{-- SIDEBAR BOTTOM --}}
        <div class="sidebar-bottom">

            {{-- PROFILE --}}
            <div class="profile-card">

                <div class="profile-avatar">
                    <span class="material-symbols-rounded" aria-hidden="true">person</span>
                </div>

                <div class="profile-details">

                    <div class="profile-name">
                        {{ Auth::user()->nama ?? 'Pelanggan' }}
                    </div>

                    <div class="profile-role">
                        Pelanggan JAITIN
                    </div>

                </div>

            </div>

            {{-- LOGOUT --}}
            <div class="logout">

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit">
                        <span class="material-symbols-rounded" aria-hidden="true">
                            logout
                        </span>

                        <span>Keluar dari Akun</span>
                    </button>

                </form>

            </div>

        </div>

    </aside>

    {{-- MOBILE OVERLAY --}}
    <button
        type="button"
        class="sidebar-overlay"
        id="sidebarOverlay"
        aria-label="Tutup menu navigasi"
        tabindex="-1"
        aria-hidden="true"
        inert
    ></button>

    {{-- MAIN CONTENT --}}
    <main class="main">

        <header class="topbar">

            {{-- SIDEBAR TOGGLE --}}
            <button
                type="button"
                class="sidebar-toggle"
                id="sidebarToggle"
                aria-label="Buka menu navigasi"
                aria-controls="sidebar"
                aria-expanded="false"
            >
                <span
                    class="material-symbols-rounded"
                    aria-hidden="true"
                >
                    menu
                </span>
            </button>

            {{-- PAGE HEADING --}}
            <div class="heading">

                <div class="page-kicker">
                    <span class="material-symbols-rounded" aria-hidden="true">
                        auto_awesome
                    </span>

                    @yield('page-kicker', 'AREA PELANGGAN')
                </div>

                <h1>
                    @yield('page-title', 'Dashboard Pelanggan')
                </h1>

                <p>
                    @yield('page-description', 'Kelola pesanan dan layanan jahit Anda dengan mudah melalui JAITIN.')
                </p>

            </div>

            {{-- USER PROFILE --}}
            <div class="user-info">

                <div class="user-avatar">
                    <span class="material-symbols-rounded" aria-hidden="true">
                        account_circle
                    </span>
                </div>

                <div class="user-meta">

                    <strong>
                        {{ Auth::user()->nama ?? 'Pelanggan' }}
                    </strong>

                    <small>
                        Akun Pelanggan
                    </small>

                </div>

            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <div class="page-content">
            @yield('content')
        </div>

    </main>

</div>

{{-- ==========================================
     SIDEBAR INTERACTION
========================================== --}}

<script>
(function () {
    'use strict';

    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    if (!sidebar || !toggle || !overlay) {
        return;
    }

    const icon = toggle.querySelector('.material-symbols-rounded');
    const mobileQuery = window.matchMedia('(max-width: 800px)');

    let previousFocus = null;

    function setIcon(name) {
        if (icon) {
            icon.textContent = name;
        }
    }

    function openSidebar() {
        if (!mobileQuery.matches) return;

        previousFocus = document.activeElement;

        sidebar.classList.add('open');
        overlay.classList.add('show');

        sidebar.removeAttribute('inert');
        overlay.removeAttribute('inert');

        sidebar.setAttribute('aria-hidden', 'false');

        document.body.classList.add('sidebar-open');

        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu navigasi');

        setIcon('close');

        const firstLink = sidebar.querySelector('.menu a');

        if (firstLink) {
            firstLink.focus();
        }
    }

    function closeSidebar(restoreFocus = false) {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');

        document.body.classList.remove('sidebar-open');

        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');

        setIcon('menu');

        if (mobileQuery.matches) {
            sidebar.setAttribute('aria-hidden', 'true');
            sidebar.setAttribute('inert', '');

            overlay.setAttribute('inert', '');
        } else {
            sidebar.setAttribute('aria-hidden', 'false');

            sidebar.removeAttribute('inert');
            overlay.removeAttribute('inert');
        }

        if (restoreFocus && mobileQuery.matches) {
            toggle.focus();
        } else if (
            previousFocus &&
            typeof previousFocus.focus === 'function' &&
            !sidebar.contains(previousFocus)
        ) {
            previousFocus.focus();
        }

        previousFocus = null;
    }

    /* Toggle sidebar */
    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            closeSidebar(false);
        } else {
            openSidebar();
        }
    });

    /* Click outside sidebar */
    overlay.addEventListener('click', function () {
        closeSidebar(true);
    });

    /* Close with Escape and manage focus */
    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            sidebar.classList.contains('open')
        ) {
            closeSidebar(true);
        }

        /* Keep keyboard focus inside the open mobile sidebar */
        if (
            event.key === 'Tab' &&
            sidebar.classList.contains('open') &&
            mobileQuery.matches
        ) {
            const focusable = sidebar.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            );

            const elements = Array.from(focusable).filter(function (element) {
                return element.offsetWidth > 0 || element.offsetHeight > 0;
            });

            if (!elements.length) return;

            const first = elements[0];
            const last = elements[elements.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    /* Close after selecting menu */
    sidebar.querySelectorAll('.menu a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (mobileQuery.matches) {
                closeSidebar(false);
            }
        });
    });

    /* Responsive viewport */
    function handleViewportChange() {
        if (mobileQuery.matches) {
            if (!sidebar.classList.contains('open')) {
                sidebar.setAttribute('aria-hidden', 'true');
                sidebar.setAttribute('inert', '');

                overlay.setAttribute('inert', '');
            }
        } else {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');

            document.body.classList.remove('sidebar-open');

            sidebar.setAttribute('aria-hidden', 'false');

            sidebar.removeAttribute('inert');
            overlay.removeAttribute('inert');

            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu navigasi');

            setIcon('menu');
            previousFocus = null;
        }
    }

    if (typeof mobileQuery.addEventListener === 'function') {
        mobileQuery.addEventListener('change', handleViewportChange);
    } else {
        mobileQuery.addListener(handleViewportChange);
    }

    handleViewportChange();

})();
</script>

@yield('scripts')
@stack('scripts')

</body>
</html>
