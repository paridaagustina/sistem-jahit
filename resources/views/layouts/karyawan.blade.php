
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Workspace Karyawan - JAITIN')</title>

    <meta name="theme-color" content="#faf7f4">
    <meta name="description" content="Workspace karyawan JAITIN untuk mengelola ukuran pelanggan, revisi, dan pengerjaan jahitan.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">

    <style>
        :root {
            --rose: #b8898d;
            --rose-dark: #96696e;
            --rose-deep: #80575d;
            --rose-soft: #f5e8e6;
            --rose-pale: #fcf5f2;

            --ivory: #faf7f4;
            --white: #ffffff;
            --white-warm: #fffdfb;

            --ink: #493936;
            --ink-soft: #705d58;
            --muted: #95817b;

            --border: #eee3dc;
            --border-dark: #e5d3ca;

            --champagne: #c6a77d;

            --success: #47785c;
            --success-bg: #f0f8f1;

            --danger: #a45151;
            --danger-bg: #fff3f2;

            --shadow-xs: 0 2px 8px rgba(76, 51, 47, .035);
            --shadow-sm: 0 5px 16px rgba(76, 51, 47, .045);
            --shadow-md: 0 12px 32px rgba(76, 51, 47, .065);
            --shadow-lg: 0 20px 48px rgba(76, 51, 47, .11);

            --sidebar-width: 278px;
            --radius-sm: 10px;
            --radius-md: 15px;
            --radius-lg: 20px;
        }

        /* ========================================
           RESET & GLOBAL
        ======================================== */

        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scrollbar-color: #d8c1ba transparent;
            scrollbar-width: thin;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;

            font-family: 'DM Sans', Arial, sans-serif;
            font-size: 14px;
            line-height: 1.65;

            color: var(--ink);

            background:
                radial-gradient(
                    ellipse at 88% 0%,
                    rgba(184, 137, 141, .075),
                    transparent 32%
                ),
                var(--ivory);

            -webkit-font-smoothing: antialiased;
        }

        body.sidebar-open {
            overflow: hidden;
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

        a {
            color: inherit;
        }

        button:focus-visible,
        a:focus-visible {
            outline: 3px solid rgba(184, 137, 141, .5);
            outline-offset: 3px;
        }

        ::selection {
            background: #ead0d0;
            color: var(--rose-deep);
        }

        .material-symbols-rounded {
            display: inline-block;

            font-weight: normal;
            font-style: normal;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            white-space: nowrap;
            direction: ltr;

            font-feature-settings: 'liga';
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;

            user-select: none;
        }

        /* ========================================
           MAIN LAYOUT
        ======================================== */

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* ========================================
           MOBILE MENU
        ======================================== */

        .mobile-menu-toggle {
            display: none;
        }

        .sidebar-overlay {
            display: none;
        }

        /* ========================================
           SIDEBAR
        ======================================== */

        .sidebar {
            position: sticky;
            top: 0;
            z-index: 100;

            display: flex;
            flex-direction: column;
            flex-shrink: 0;

            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            height: 100vh;
            min-height: 100vh;

            padding: 25px 19px 21px;

            overflow-y: auto;
            overscroll-behavior: contain;

            background: var(--white-warm);
            border-right: 1px solid var(--border);

            scrollbar-width: thin;
            scrollbar-color: #dfcbc5 transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #dfcbc5;
            border-radius: 10px;
        }

        /* BRAND */

        .logo-area {
            display: flex;
            align-items: center;
            justify-content: center;

            padding: 5px 0 24px;
            margin-bottom: 26px;

            border-bottom: 1px solid var(--border);
        }

        .logo-circle {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: center;

            width: 100%;
            height: 105px;
            padding: 8px;

            overflow: hidden;

            border: 1px solid #f0e7e1;
            border-radius: 17px;

            background:
                radial-gradient(
                    circle at 50% 50%,
                    #fff 0%,
                    #fffaf7 75%
                );
        }

        .logo-circle::after {
            content: '';

            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;

            height: 2px;

            background: linear-gradient(
                90deg,
                transparent,
                var(--rose),
                var(--champagne),
                transparent
            );

            opacity: .65;
        }

        .logo-circle img {
            display: block;

            width: 100%;
            max-width: 195px;
            height: 96px;

            object-fit: contain;
            object-position: center;

            transition: transform .35s ease;
        }

        .logo-circle:hover img {
            transform: scale(1.035);
        }

        /* BRAND CAPTION */

        .brand-caption {
            margin-top: 13px;
            color: #aa8983;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            line-height: 1.6;
            text-align: center;
            text-transform: uppercase;
        }

        /* NAVIGATION LABEL */

        .menu-label {
            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 11px;
            margin-bottom: 12px;

            color: #a18b84;

            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .menu-label::after {
            content: '';

            width: 28px;
            height: 1px;

            background: #eaded7;
        }

        /* NAVIGATION */

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;

            width: 100%;
            list-style: none;
        }

        .menu li {
            width: 100%;
            list-style: none;
        }

        .menu li a {
            position: relative;

            display: flex;
            align-items: center;
            gap: 13px;

            width: 100%;
            min-height: 49px;
            padding: 12px 14px;

            border: 1px solid transparent;
            border-radius: 13px;

            color: #806e68;
            text-decoration: none;

            font-size: 12px;
            font-weight: 600;

            transition:
                background .22s ease,
                color .22s ease,
                border-color .22s ease,
                transform .22s ease;
        }

        .menu li a .material-symbols-rounded {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 23px;
            flex-shrink: 0;

            color: #a48d86;
            font-size: 21px;

            transition: color .22s ease;
        }

        .menu li a:hover {
            color: var(--rose-deep);
            background: #fbf4f1;
            border-color: #f0e5e0;

            transform: translateX(3px);
        }

        .menu li a:hover .material-symbols-rounded {
            color: var(--rose-dark);
        }

        .menu li a.active {
            color: var(--rose-deep);

            background:
                linear-gradient(
                    110deg,
                    #f5e6e4,
                    #fcf3ef
                );

            border-color: #ead7d5;

            font-weight: 800;
        }

        .menu li a.active .material-symbols-rounded {
            color: var(--rose-deep);
        }

        .menu li a.active::before {
            content: '';

            position: absolute;
            top: 23%;
            left: -1px;

            width: 4px;
            height: 54%;

            border-radius: 0 5px 5px 0;
            background: var(--rose-dark);
        }

        /* ========================================
           SIDEBAR BOTTOM
        ======================================== */

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 30px;
        }

        .sidebar-note {
            position: relative;
            isolation: isolate;
            overflow: hidden;

            padding: 17px;
            margin-bottom: 16px;

            border: 1px solid #edddda;
            border-radius: 16px;

            background:
                radial-gradient(
                    circle at 100% 100%,
                    rgba(184, 137, 141, .14),
                    transparent 43%
                ),
                linear-gradient(145deg, #f7eae7, #fcf5ef);

            color: #826d68;

            font-size: 10px;
            line-height: 1.85;
        }

        .sidebar-note::after {
            content: '✂';

            position: absolute;
            right: 5px;
            bottom: -17px;
            z-index: -1;

            color: rgba(128, 87, 93, .085);
            font-size: 68px;

            transform: rotate(-20deg);
            pointer-events: none;
        }

        .sidebar-note strong {
            display: flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 7px;

            color: #76545a;
            font-size: 11px;
            font-weight: 800;
        }

        .sidebar-note strong .material-symbols-rounded {
            font-size: 19px;
        }

        /* LOGOUT */

        .logout,
        .logout form {
            width: 100%;
        }

        .logout button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            width: 100%;
            min-height: 46px;
            padding: 12px;

            border: 1px solid #ecd8d6;
            border-radius: 12px;

            background: #fff8f6;
            color: #965d64;

            cursor: pointer;

            font-size: 11px;
            font-weight: 800;

            transition: all .22s ease;
        }

        .logout button:hover {
            border-color: var(--rose-dark);
            background: var(--rose-dark);
            color: #fff;

            box-shadow: 0 7px 18px rgba(150, 105, 110, .2);

            transform: translateY(-2px);
        }

        .logout button .material-symbols-rounded {
            font-size: 19px;
        }

        /* ========================================
           MAIN AREA
        ======================================== */

        .main {
            flex: 1;
            min-width: 0;

            padding: 32px 40px 45px;
        }

        /* ========================================
           TOPBAR
        ======================================== */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;

            margin-bottom: 31px;
        }

        .topbar-heading {
            min-width: 0;
        }

        .topbar h1 {
            color: var(--ink);

            font-family: 'Playfair Display', Georgia, serif;
            font-size: 30px;
            font-weight: 700;
            line-height: 1.35;
            letter-spacing: -.6px;

            overflow-wrap: anywhere;
        }

        .topbar p {
            margin-top: 7px;

            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
        }

        /* USER PROFILE */

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;

            max-width: 290px;
            padding: 9px 16px 9px 9px;

            border: 1px solid var(--border);
            border-radius: 15px;

            background: rgba(255, 255, 255, .9);
            box-shadow: var(--shadow-xs);

            transition:
                border-color .2s ease,
                box-shadow .2s ease;
        }

        .user-info:hover {
            border-color: #e2cbca;
            box-shadow: var(--shadow-sm);
        }

        .user-avatar {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;

            width: 44px;
            height: 44px;

            border: 1px solid #ead8d6;
            border-radius: 13px;

            background: linear-gradient(145deg, #f5e6e4, #fcf3ef);
            color: var(--rose-deep);
        }

        .user-avatar .material-symbols-rounded {
            font-size: 24px;
        }

        .user-text {
            min-width: 0;
        }

        .user-text strong {
            display: block;

            max-width: 190px;
            overflow: hidden;

            color: var(--ink);
            font-size: 11px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-text span {
            display: block;
            margin-top: 2px;

            color: var(--muted);
            font-size: 10px;
        }

        /* ========================================
           CONTENT AREA
        ======================================== */

        .content-area {
            width: 100%;
            min-width: 0;
        }

        /* ========================================
           WELCOME BANNER
        ======================================== */

        .welcome {
            position: relative;
            isolation: isolate;
            overflow: hidden;

            padding: 34px 36px;
            margin-bottom: 27px;

            border: 1px solid #e8d1d0;
            border-radius: 21px;

            background:
                radial-gradient(
                    circle at 88% 20%,
                    rgba(255, 255, 255, .85),
                    transparent 27%
                ),
                radial-gradient(
                    circle at 100% 100%,
                    rgba(198, 167, 125, .13),
                    transparent 34%
                ),
                linear-gradient(
                    115deg,
                    #f2e1df 0%,
                    #fff7f1 100%
                );

            box-shadow: 0 8px 25px rgba(120, 82, 81, .045);
        }

        .welcome::after {
            content: '✂';

            position: absolute;
            top: 50%;
            right: 50px;
            z-index: -1;

            transform: translateY(-50%) rotate(-18deg);

            color: rgba(159, 115, 120, .13);
            font-size: 112px;
            line-height: 1;

            pointer-events: none;
        }

        .welcome::before {
            content: '';

            position: absolute;
            right: 0;
            bottom: 0;

            width: 230px;
            height: 4px;

            border-radius: 10px 0 0 0;

            background: linear-gradient(
                90deg,
                transparent,
                rgba(184, 137, 141, .42),
                rgba(198, 167, 125, .65)
            );
        }

        .welcome-content {
            position: relative;
            z-index: 1;

            max-width: 78%;
        }

        .welcome-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 11px;

            color: var(--rose-deep);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.7px;
            text-transform: uppercase;
        }

        .welcome-label::before {
            content: '';

            width: 22px;
            height: 1px;

            background: var(--rose-dark);
        }

        .welcome h2 {
            margin-bottom: 9px;

            color: #563e42;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 27px;
            font-weight: 700;
            line-height: 1.4;
        }

        .welcome p {
            max-width: 650px;

            color: #806b6b;
            font-size: 11px;
            line-height: 1.95;
        }

        /* ========================================
           STATISTIC CARDS
        ======================================== */

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;

            margin-bottom: 28px;
        }

        .card {
            position: relative;
            isolation: isolate;
            overflow: hidden;

            min-width: 0;
            padding: 23px;

            border: 1px solid var(--border);
            border-radius: 17px;

            background: var(--white);
            box-shadow: var(--shadow-sm);

            transition:
                transform .25s ease,
                box-shadow .25s ease,
                border-color .25s ease;
        }

        .card::before {
            content: '';

            position: absolute;
            top: 0;
            right: 0;
            left: 0;

            height: 3px;

            background: linear-gradient(
                90deg,
                var(--rose),
                #dfc2b1,
                var(--champagne)
            );

            opacity: .75;
        }

        .card::after {
            content: '';

            position: absolute;
            top: -40px;
            right: -38px;
            z-index: -1;

            width: 115px;
            height: 115px;

            border-radius: 50%;
            background: rgba(184, 137, 141, .055);

            transition: transform .3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #e4caca;
            box-shadow: var(--shadow-lg);
        }

        .card:hover::after {
            transform: scale(1.35);
        }

        .card-top {
            position: relative;
            z-index: 1;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;

            margin-bottom: 18px;
        }

        .card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;

            width: 46px;
            height: 46px;

            border: 1px solid #efdfdd;
            border-radius: 14px;

            background: linear-gradient(145deg, #f7eae8, #fcf2ef);
            color: var(--rose-deep);
        }

        .card-icon .material-symbols-rounded {
            font-size: 24px;
        }

        .card-number {
            position: relative;
            z-index: 1;

            color: var(--rose-deep);
            font-size: 32px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -1px;

            overflow-wrap: anywhere;
        }

        .card h3 {
            position: relative;
            z-index: 1;

            margin-bottom: 5px;

            color: var(--ink);
            font-size: 12px;
            font-weight: 800;
        }

        .card p {
            position: relative;
            z-index: 1;

            color: var(--muted);
            font-size: 10px;
            line-height: 1.8;
        }

        /* ========================================
           GENERAL PANELS
        ======================================== */

        .section,
        .table-box {
            min-width: 0;
            padding: 27px;
            margin-bottom: 27px;

            border: 1px solid var(--border);
            border-radius: 18px;

            background: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            margin-bottom: 22px;
        }

        .section-heading h2,
        .table-box h2 {
            color: var(--ink);

            font-family: 'Playfair Display', Georgia, serif;
            font-size: 20px;
            font-weight: 700;
        }

        .section-heading p {
            margin-top: 5px;

            color: var(--muted);
            font-size: 11px;
        }

        .section-tag {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;

            padding: 7px 12px;

            border: 1px solid #ead8d5;
            border-radius: 9px;

            background: #fbf1ef;
            color: var(--rose-deep);

            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* ========================================
           QUICK MENU
        ======================================== */

        .quick-menu {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .quick-menu a {
            position: relative;

            display: flex;
            align-items: center;
            gap: 14px;

            min-width: 0;
            min-height: 92px;
            padding: 18px;

            border: 1px solid var(--border);
            border-radius: 15px;

            background: linear-gradient(145deg, #fff, #fffdfb);
            color: var(--ink);
            text-decoration: none;

            transition:
                border-color .22s ease,
                background .22s ease,
                transform .22s ease,
                box-shadow .22s ease;
        }

        .quick-menu a:hover {
            transform: translateY(-4px);

            border-color: #dfbfc0;
            background: #fff8f6;

            box-shadow: var(--shadow-md);
        }

        .quick-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;

            width: 48px;
            height: 48px;

            border: 1px solid #efdfdd;
            border-radius: 14px;

            background: linear-gradient(145deg, #f7eae8, #fcf2ef);
            color: var(--rose-deep);
        }

        .quick-icon .material-symbols-rounded {
            font-size: 25px;
        }

        .quick-text {
            flex: 1;
            min-width: 0;
        }

        .quick-text strong {
            display: block;
            margin-bottom: 4px;

            color: var(--ink);
            font-size: 11px;
            font-weight: 800;
        }

        .quick-text span {
            display: block;

            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .quick-arrow {
            flex-shrink: 0;

            color: #b89a9a;
            font-size: 20px;

            transition:
                transform .22s ease,
                color .22s ease;
        }

        .quick-menu a:hover .quick-arrow {
            transform: translateX(4px);
            color: var(--rose-dark);
        }

        /* ========================================
           TABLE
        ======================================== */

        .table-box {
            overflow: hidden;
        }

        .table-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;

            margin-bottom: 21px;
        }

        .table-heading p {
            margin-top: 5px;

            color: var(--muted);
            font-size: 11px;
        }

        .table-count {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;

            padding: 7px 12px;

            border: 1px solid var(--border);
            border-radius: 10px;

            color: var(--rose-deep);
            background: #fffaf8;

            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .table-count .material-symbols-rounded {
            font-size: 16px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;

            border: 1px solid var(--border);
            border-radius: 14px;

            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        thead th {
            padding: 15px 17px;

            background: #faf0ed;
            color: #72585a;

            text-align: left;

            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        tbody td {
            padding: 15px 17px;

            border-bottom: 1px solid #f2e8e3;

            color: #675656;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr {
            transition: background .18s ease;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fffaf8;
        }

        .table-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 29px;
            height: 29px;

            border: 1px solid #efdfdd;
            border-radius: 9px;

            background: #f8eeee;
            color: var(--rose-deep);

            font-size: 10px;
            font-weight: 800;
        }

        .customer-name {
            color: var(--ink);
            font-weight: 800;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            padding: 6px 11px;

            border: 1px solid #ead5d5;
            border-radius: 30px;

            background: #fbefef;
            color: #8b5d63;

            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status::before {
            content: '';

            width: 7px;
            height: 7px;
            flex-shrink: 0;

            border-radius: 50%;
            background: currentColor;
        }

        .empty {
            padding: 42px 20px !important;

            color: var(--muted);
            text-align: center;
        }

        .empty .material-symbols-rounded {
            display: block;
            margin-bottom: 11px;

            color: #c6a3a5;
            font-size: 37px;
        }

        /* ========================================
           ALERT / FLASH MESSAGE
        ======================================== */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;

            padding: 15px 17px;
            margin-bottom: 22px;

            border: 1px solid var(--border);
            border-radius: 14px;

            background: var(--white);
            color: var(--ink);

            font-size: 11px;
            line-height: 1.8;

            box-shadow: var(--shadow-xs);
        }

        .alert .material-symbols-rounded {
            flex-shrink: 0;
            margin-top: 1px;

            font-size: 21px;
        }

        .alert-success {
            border-color: #d1e7d7;
            background: var(--success-bg);
            color: #326c4d;
        }

        .alert-error {
            border-color: #f0d0d0;
            background: var(--danger-bg);
            color: #9a4545;
        }

        /* ========================================
           TABLET
        ======================================== */

        @media (max-width: 1250px) {
            .main {
                padding: 29px 26px 38px;
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .quick-menu {
                grid-template-columns: 1fr;
            }
        }

        /* ========================================
           MOBILE SIDEBAR
        ======================================== */

        @media (max-width: 850px) {
            .layout {
                display: block;
                min-height: 100vh;
            }

            .mobile-menu-toggle {
                position: sticky;
                top: 9px;
                z-index: 90;

                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 9px;

                min-height: 43px;
                margin: 9px 16px 0;
                padding: 9px 15px;

                border: 1px solid var(--border);
                border-radius: 12px;

                background: rgba(255, 255, 255, .96);
                color: var(--rose-deep);

                box-shadow: 0 4px 16px rgba(99, 65, 65, .08);

                font-size: 11px;
                font-weight: 800;
                cursor: pointer;

                backdrop-filter: blur(12px);
            }

            .mobile-menu-toggle .material-symbols-rounded {
                font-size: 21px;
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                z-index: 110;

                display: block;

                background: rgba(45, 29, 32, .48);

                opacity: 0;
                visibility: hidden;

                transition:
                    opacity .25s ease,
                    visibility .25s ease;
            }

            .sidebar-overlay.is-visible {
                opacity: 1;
                visibility: visible;
            }

            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 120;

                width: min(300px, 86vw);
                min-width: 0;

                height: 100vh;
                height: 100dvh;
                min-height: 0;

                padding: 24px 19px;

                overflow-y: auto;

                background: var(--white-warm);
                border-right: 1px solid var(--border);

                transform: translateX(-105%);
                visibility: hidden;

                box-shadow: none;

                transition:
                    transform .25s ease,
                    visibility .25s ease;
            }

            .sidebar.is-open {
                transform: translateX(0);
                visibility: visible;

                box-shadow: 15px 0 45px rgba(60, 35, 38, .15);
            }

            .logo-area {
                padding: 7px 0 21px;
                margin-bottom: 22px;
            }

            .logo-circle {
                height: 92px;
            }

            .logo-circle img {
                max-width: 180px;
                height: 85px;
            }

            .menu-label {
                padding: 0 7px;
            }

            .menu {
                gap: 6px;
            }

            .menu li a {
                min-height: 47px;
                padding: 12px;
                font-size: 12px;
            }

            .sidebar-bottom {
                margin-top: auto;
                padding-top: 26px;
            }

            .main {
                padding: 24px 22px 35px;
            }
        }

        /* ========================================
           SMALL MOBILE
        ======================================== */

        @media (max-width: 560px) {
            .mobile-menu-toggle {
                top: 7px;
                min-height: 41px;
                margin: 8px 13px 0;
                padding: 8px 13px;
            }

            .main {
                padding: 20px 14px 28px;
            }

            .topbar {
                align-items: stretch;
                flex-direction: column;
                gap: 14px;

                margin-bottom: 22px;
            }

            .topbar h1 {
                font-size: 25px;
                letter-spacing: -.4px;
            }

            .topbar p {
                font-size: 10px;
            }

            .user-info {
                width: 100%;
                max-width: none;
            }

            .user-text strong {
                max-width: 230px;
            }

            .welcome {
                padding: 24px 19px;
                margin-bottom: 20px;
                border-radius: 17px;
            }

            .welcome-content {
                max-width: 100%;
            }

            .welcome::after {
                top: 17px;
                right: 12px;

                transform: rotate(-15deg);
                font-size: 57px;
            }

            .welcome-label {
                font-size: 8px;
            }

            .welcome h2 {
                max-width: 86%;
                font-size: 21px;
            }

            .welcome p {
                font-size: 10px;
                line-height: 1.85;
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;

                margin-bottom: 20px;
            }

            .card {
                padding: 16px;
                border-radius: 14px;
            }

            .card-top {
                margin-bottom: 12px;
            }

            .card-icon {
                width: 37px;
                height: 37px;
                border-radius: 11px;
            }

            .card-icon .material-symbols-rounded {
                font-size: 21px;
            }

            .card-number {
                font-size: 25px;
            }

            .card h3 {
                font-size: 11px;
            }

            .card p {
                font-size: 9px;
                line-height: 1.7;
            }

            .section,
            .table-box {
                padding: 18px 14px;
                margin-bottom: 19px;
                border-radius: 15px;
            }

            .section-heading h2,
            .table-box h2 {
                font-size: 17px;
            }

            .section-heading p,
            .table-heading p {
                font-size: 10px;
            }

            .section-tag {
                padding: 5px 8px;
                font-size: 8px;
            }

            .quick-menu {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .quick-menu a {
                gap: 11px;
                min-height: 80px;
                padding: 13px;
            }

            .quick-icon {
                width: 42px;
                height: 42px;
                border-radius: 11px;
            }

            .quick-text strong {
                font-size: 10px;
            }

            .quick-text span {
                font-size: 9px;
            }

            .table-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .table-count {
                font-size: 9px;
            }

            table {
                min-width: 650px;
            }

            thead th,
            tbody td {
                padding: 12px;
            }

            .alert {
                padding: 13px;
                font-size: 10px;
            }
        }

        @media (max-width: 350px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .welcome h2 {
                max-width: 100%;
                font-size: 19px;
            }

            .card {
                padding: 18px;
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
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="layout">

    {{-- MOBILE MENU BUTTON --}}
    <button
        type="button"
        class="mobile-menu-toggle"
        id="mobileMenuToggle"
        aria-label="Buka menu navigasi"
        aria-controls="karyawanSidebar"
        aria-expanded="false"
    >
        <span class="material-symbols-rounded">menu</span>
        <span>Menu Navigasi</span>
    </button>

    {{-- MOBILE OVERLAY --}}
    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
        aria-hidden="true"
    ></div>

    {{-- SIDEBAR KARYAWAN --}}
    <aside class="sidebar" id="karyawanSidebar">

        {{-- LOGO --}}
        <div class="logo-area">
            <div>
                <div class="logo-circle">
                    <img
                        src="{{ asset('storage/logo-jaitin.png') }}"
                        alt="Logo JAITIN"
                        onerror="this.onerror=null; this.src='{{ asset('images/logo-jaitin.png') }}';"
                    >
                </div>

                <div class="brand-caption">
    FASHION & TAILORING<br>
    MANAGEMENT
</div>
            </div>
        </div>

        <div class="menu-label">Workspace</div>

        <ul class="menu">

            {{-- DASHBOARD --}}
            <li>
                <a
                    href="{{ route('karyawan.dashboard') }}"
                    class="{{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}"
                    @if(request()->routeIs('karyawan.dashboard')) aria-current="page" @endif
                >
                    <span class="material-symbols-rounded">dashboard</span>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- UKURAN PELANGGAN --}}
            <li>
                <a
                    href="{{ route('karyawan.ukuran.index') }}"
                    class="{{ request()->routeIs('karyawan.ukuran.*') ? 'active' : '' }}"
                    @if(request()->routeIs('karyawan.ukuran.*')) aria-current="page" @endif
                >
                    <span class="material-symbols-rounded">straighten</span>
                    <span>Ukuran Pelanggan</span>
                </a>
            </li>

            {{-- RIWAYAT REVISI --}}
            <li>
                <a
                    href="{{ route('karyawan.revisi.index') }}"
                    class="{{ request()->routeIs('karyawan.revisi.*') ? 'active' : '' }}"
                    @if(request()->routeIs('karyawan.revisi.*')) aria-current="page" @endif
                >
                    <span class="material-symbols-rounded">history</span>
                    <span>Riwayat Revisi</span>
                </a>
            </li>

            {{-- STATUS PENGERJAAN --}}
            <li>
                <a
                    href="{{ route('karyawan.pengerjaan.index') }}"
                    class="{{ request()->routeIs('karyawan.pengerjaan.*') ? 'active' : '' }}"
                    @if(request()->routeIs('karyawan.pengerjaan.*')) aria-current="page" @endif
                >
                    <span class="material-symbols-rounded">content_cut</span>
                    <span>Status Pengerjaan</span>
                </a>
            </li>

        </ul>

        {{-- SIDEBAR FOOTER --}}
        <div class="sidebar-bottom">

            <div class="sidebar-note">

                <strong>
                    <span class="material-symbols-rounded">checkroom</span>
                    Ruang Kerja JAITIN
                </strong>

                Kelola ukuran pelanggan, catat revisi, dan pantau proses pengerjaan jahitan dengan lebih mudah.

            </div>

            <div class="logout">

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit">
                        <span class="material-symbols-rounded">logout</span>
                        Keluar dari Akun
                    </button>
                </form>

            </div>

        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="main">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="topbar-heading">

                <h1>@yield('page-title', 'Dashboard Karyawan')</h1>

                <p>
                    @yield(
                        'page-description',
                        'Kelola ukuran, revisi, dan proses pengerjaan pesanan.'
                    )
                </p>

            </div>

            <div class="user-info">

                <div class="user-avatar">
                    <span class="material-symbols-rounded">person</span>
                </div>

                <div class="user-text">
                    <strong>{{ Auth::user()->nama ?? 'Karyawan' }}</strong>
                    <span>Area Karyawan</span>
                </div>

            </div>

        </header>

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="alert alert-success" role="status">
                <span class="material-symbols-rounded">check_circle</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error" role="alert">
                <span class="material-symbols-rounded">error</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- PAGE CONTENT --}}
        <div class="content-area">
            @yield('content')
        </div>

    </main>

</div>

{{-- MOBILE SIDEBAR SCRIPT --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('karyawanSidebar');
        const toggle = document.getElementById('mobileMenuToggle');
        const overlay = document.getElementById('sidebarOverlay');

        if (!sidebar || !toggle || !overlay) {
            return;
        }

        function openMenu() {
            sidebar.classList.add('is-open');
            overlay.classList.add('is-visible');
            document.body.classList.add('sidebar-open');

            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup menu navigasi');
            overlay.setAttribute('aria-hidden', 'false');
        }

        function closeMenu() {
            sidebar.classList.remove('is-open');
            overlay.classList.remove('is-visible');
            document.body.classList.remove('sidebar-open');

            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu navigasi');
            overlay.setAttribute('aria-hidden', 'true');
        }

        toggle.addEventListener('click', function () {
            if (sidebar.classList.contains('is-open')) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        overlay.addEventListener('click', closeMenu);

        sidebar.querySelectorAll('.menu a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 850) {
                    closeMenu();
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 850) {
                closeMenu();
            }
        });
    });
</script>

@stack('scripts')

</body>
</html>
