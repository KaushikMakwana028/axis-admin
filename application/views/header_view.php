<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();
$seg1 = strtolower((string) $CI->uri->segment(1));
$seg2 = strtolower((string) $CI->uri->segment(2));
$ctrl = strtolower((string) $CI->router->fetch_class());
$meth = strtolower((string) $CI->router->fetch_method());

$isDashboardMenu        = ($ctrl === 'dashboard' || $seg1 === 'dashboard' || $seg1 === '');
$isCategoryMenu         = ($ctrl === 'category' || $seg1 === 'category');
$isSubcategoryMenu      = ($ctrl === 'sub_category' || $seg1 === 'sub_category' || $seg1 === 'subcategory' || $seg1 === 'sub-category');
$isFileTypeMenu         = ($ctrl === 'file_type' || $seg1 === 'file_type' || $seg1 === 'file-type');
$isProductMenu          = ($ctrl === 'product' || $seg1 === 'product');
$isUserMenu             = ($ctrl === 'user' || $seg1 === 'user' || $seg1 === 'users');
$isPhotocadConvertMenu  = ($ctrl === 'photocad' && $meth === 'convert');
$isPhotocadHistoryMenu  = ($ctrl === 'photocad' && in_array($meth, ['index', 'conversions', 'conversion_detail'], true));
$isPhotocadPlansMenu    = ($ctrl === 'photocad' && $meth === 'plans');
$isPhotocadPurchMenu    = ($ctrl === 'photocad' && $meth === 'purchases');
$isPhotocadSettingsMenu = ($ctrl === 'photocad' && $meth === 'settings');
$isProfileMenu          = ($ctrl === 'profile' || $seg1 === 'profile');

$crumbTitle = isset($title) && $title !== '' ? $title : 'Dashboard';
if (!isset($title) || $title === '') {
    if ($isCategoryMenu) $crumbTitle = 'Categories';
    elseif ($isSubcategoryMenu) $crumbTitle = 'Subcategories';
    elseif ($isFileTypeMenu) $crumbTitle = 'File Types';
    elseif ($isProductMenu) $crumbTitle = 'Products';
    elseif ($isUserMenu) $crumbTitle = 'Users';
    elseif ($isPhotocadConvertMenu) $crumbTitle = 'PhotoCAD Convert';
    elseif ($isPhotocadHistoryMenu) $crumbTitle = 'PhotoCAD History';
    elseif ($isPhotocadPlansMenu) $crumbTitle = 'Credit Plans';
    elseif ($isPhotocadPurchMenu) $crumbTitle = 'Plan Purchases';
    elseif ($isPhotocadSettingsMenu) $crumbTitle = 'PhotoCAD Settings';
    elseif ($isProfileMenu) $crumbTitle = 'Profile & Settings';
}

// Dynamic badge counts for sidebar & topbar (single combined SQL query)
$navProductsCount       = 0;
$navUsersCount          = 0;
$navPendingPurchCount   = 0;
$navProcessingConvCount = 0;

try {
    $navRow = $CI->db->query("
        SELECT
            (SELECT COUNT(*) FROM products) AS products_cnt,
            (SELECT COUNT(*) FROM users WHERE role = 0) AS users_cnt,
            (SELECT COUNT(*) FROM credit_purchases WHERE status = 'pending') AS purch_cnt,
            (SELECT COUNT(*) FROM photocad_conversions WHERE status = 'processing') AS conv_cnt
    ")->row();
    if ($navRow) {
        $navProductsCount       = (int) $navRow->products_cnt;
        $navUsersCount          = (int) $navRow->users_cnt;
        $navPendingPurchCount   = (int) $navRow->purch_cnt;
        $navProcessingConvCount = (int) $navRow->conv_cnt;
    }
} catch (Throwable $e) {
}

$adminName  = $CI->session->userdata('admin_name') ?: 'Admin';
$adminEmail = $CI->session->userdata('admin_email') ?: 'admin@axis.local';
$adminImg   = $CI->session->userdata('admin_profile_image');
$adminInitials = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $adminName) ?: 'AX', 0, 2));
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($crumbTitle) ?> · AXIS Admin</title>

    <script>
        document.documentElement.classList.add('js');
        try {
            var t = localStorage.getItem('ax-theme');
            if (t === 'dark' || t === 'light') {
                document.documentElement.dataset.theme = t;
                document.documentElement.setAttribute('data-theme', t);
            }
        } catch (e) {}
    </script>

    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* =========================================================================
           AXIS Admin · FilterBook Unified Design System + AXIS Orange Palette
           ========================================================================= */
        :root {
            --font: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            --bs-body-font-family: var(--font);

            --brand: #ff6b35;
            --brand-hi: #ff8c5a;
            --brand-lo: #e85a2a;
            --link: #e85a2a;
            --btn: linear-gradient(135deg, #ff6b35 0%, #e85a2a 100%);
            --cyan: #ffb08e;

            --bg: #fbf4f0;
            --card: #ffffff;
            --ink: #0f172a;
            --mut: #64748b;
            --line: #efe4dc;
            --soft: #fdf8f5;
            --tint: #fff1ec;

            --green: #0f9d6b;
            --green-bg: #dcf5ea;
            --amber: #d97706;
            --amber-bg: #fef3c7;
            --red: #e0434a;
            --red-bg: #fde4e5;
            --blue: #2563eb;
            --blue-bg: #dbeafe;
            --purple: #7c3aed;
            --purple-bg: #ede9fe;
            --teal: #0891b2;

            --sh: 0 1px 2px rgba(15, 23, 42, .04), 0 10px 28px -14px rgba(255, 107, 53, .16);

            /* Legacy compatibility variables for existing views */
            --primary: var(--brand);
            --primary-dark: var(--brand-lo);
            --primary-light: var(--tint);
            --primary-gradient: var(--btn);
            --sidebar-width: 252px;
            --header-height: 64px;
            --body-bg: var(--bg);
            --card-shadow: var(--sh);
            --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        [data-theme="dark"] {
            --bg: #110d0b;
            --card: #1b1614;
            --ink: #f8fafc;
            --mut: #94a3b8;
            --line: #2d2521;
            --soft: #241d1a;
            --tint: #361f15;
            --link: #ff8c5a;
            --green-bg: #0f3a30;
            --amber-bg: #3d2d0c;
            --red-bg: #451d27;
            --blue-bg: #172554;
            --purple-bg: #2e1065;
            --sh: none;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--font);
            font-size: 13.5px;
            font-weight: 400;
            line-height: 1.5;
            color: var(--ink);
            background: var(--bg);
            -webkit-font-smoothing: antialiased;
            transition: background .25s ease, color .25s ease;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        b,
        strong {
            font-weight: 600;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: var(--font);
            color: var(--ink);
        }

        .mut {
            color: var(--mut);
        }

        .sm {
            font-size: 12px;
        }

        .xs {
            font-size: 11px;
        }

        /* ── App Shell ── */
        .app {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        .ov {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .48);
            backdrop-filter: blur(2px);
            opacity: 0;
            pointer-events: none;
            transition: opacity .28s ease;
            z-index: 1040;
        }

        .ov.on {
            opacity: 1;
            pointer-events: auto;
        }

        /* ── Floating Rounded Sidebar (FilterBook Style) ── */
        .side {
            width: 252px;
            flex: none;
            margin: 12px;
            position: sticky;
            top: 12px;
            height: calc(100vh - 24px);
            max-height: calc(100vh - 24px);
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 16px 12px 14px;
            display: flex;
            flex-direction: column;
            box-shadow: var(--sh);
            overflow: hidden;
            z-index: 1050;
            transition: transform .36s cubic-bezier(.2, .8, .2, 1), background .25s, border-color .25s;
        }

        .side>* {
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 2px 6px 14px;
            text-decoration: none;
        }

        .brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: var(--btn);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 16px;
            box-shadow: 0 6px 14px -4px rgba(255, 107, 53, .5);
            flex-shrink: 0;
        }

        .wm {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -.02em;
            color: var(--brand);
            line-height: 1.05;
        }

        .wm-sub {
            display: block;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--mut);
        }

        .sx {
            display: none;
            margin-left: auto;
            width: 32px;
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--mut);
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .sx:hover {
            background: var(--soft);
            color: var(--ink);
        }

        .lbl {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .12em;
            color: var(--mut);
            padding: 8px 12px 3px;
            text-transform: uppercase;
        }

        .menu {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            scrollbar-width: none;
            display: flex;
            flex-direction: column;
        }

        .menu::-webkit-scrollbar {
            display: none;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 8.5px 12px;
            border-radius: 12px;
            color: var(--mut);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            margin-bottom: 2px;
            transition: background .18s, color .18s, transform .2s;
        }

        .menu a i:first-child {
            font-size: 15px;
            width: 18px;
            text-align: center;
            transition: transform .2s;
        }

        .menu a:hover {
            background: var(--soft);
            color: var(--ink);
        }

        .menu a:hover i:first-child {
            transform: scale(1.1);
            color: var(--brand);
        }

        .menu a[aria-current="page"],
        .menu a.active {
            background: var(--btn);
            color: #fff !important;
            font-weight: 600;
            box-shadow: 0 8px 18px -8px rgba(255, 107, 53, .75);
        }

        .menu a[aria-current="page"] i,
        .menu a.active i {
            color: #fff !important;
        }

        .bd {
            margin-left: auto;
            background: var(--tint);
            color: var(--link);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            padding: 0 8px;
            line-height: 20px;
            min-width: 24px;
            text-align: center;
        }

        .bd.r {
            background: var(--red-bg);
            color: var(--red);
        }

        [aria-current="page"] .bd,
        .menu a.active .bd {
            background: rgba(255, 255, 255, .24);
            color: #fff;
        }

        /* ── Sidebar Bottom Profile Card ── */
        .sb {
            margin-top: auto;
            padding-top: 10px;
        }

        .me {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 10px;
            background: var(--card);
            color: inherit;
            cursor: pointer;
            position: relative;
            transition: background .15s ease;
        }

        .me:hover {
            background: var(--soft);
        }

        .me .av {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            flex: none;
            background: var(--btn);
            color: #fff;
        }

        .me b {
            display: block;
            font-weight: 600;
            font-size: 13px;
            line-height: 1.3;
            color: var(--ink);
            max-width: 126px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .me small {
            display: block;
            color: var(--mut);
            font-size: 11px;
            max-width: 126px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-dropdown-pane {
            position: absolute;
            bottom: calc(100% + 8px);
            left: 0;
            right: 0;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, .18);
            padding: 8px;
            display: none;
            z-index: 1060;
        }

        .user-dropdown-pane.show {
            display: block;
            animation: dropPop .18s ease-out;
        }

        @keyframes dropPop {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-dropdown-pane a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 10px;
            color: var(--ink);
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: background .15s;
        }

        .user-dropdown-pane a:hover {
            background: var(--soft);
            color: var(--brand);
        }

        .user-dropdown-pane hr {
            margin: 6px 0;
            border: 0;
            border-top: 1px solid var(--line);
        }

        .user-dropdown-pane a.danger-link {
            color: var(--red);
        }

        .user-dropdown-pane a.danger-link:hover {
            background: var(--red-bg);
        }

        /* ── Main Content & Topbar ── */
        .main {
            flex: 1;
            min-width: 0;
            padding: 16px 28px 40px 10px;
            display: flex;
            flex-direction: column;
        }

        .top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }

        .crumb {
            color: var(--mut);
            font-size: 13px;
            margin-right: auto;
            display: flex;
            align-items: center;
            gap: 4px;
            min-width: 0;
        }

        .crumb b {
            color: var(--ink);
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .chip,
        .ibtn {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: var(--sh);
            height: 42px;
            padding: 0 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
            text-decoration: none;
            cursor: pointer;
            transition: transform .18s, background .18s, border-color .18s;
        }

        .ibtn {
            width: 42px;
            padding: 0;
            justify-content: center;
            flex: none;
        }

        .chip:hover,
        .ibtn:hover {
            transform: translateY(-1px);
            border-color: var(--brand);
            color: var(--brand);
        }

        .dot {
            position: absolute;
            top: -4px;
            right: -3px;
            background: var(--red);
            color: #fff;
            border-radius: 10px;
            font-size: 10px;
            padding: 0 5px;
            line-height: 16px;
            font-weight: 600;
        }

        .btn-p {
            background: var(--btn);
            color: #fff !important;
            border: 0;
            border-radius: 14px;
            height: 42px;
            padding: 0 18px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            box-shadow: 0 8px 18px -8px rgba(255, 107, 53, .75);
            transition: transform .18s, box-shadow .18s;
            white-space: nowrap;
        }

        .btn-p:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 22px -8px rgba(255, 107, 53, .85);
            color: #fff !important;
        }

        .adm-page-content {
            flex: 1;
            animation: axPageIn 0.35s ease-out both;
        }

        @keyframes axPageIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Ensure Bootstrap modals & backdrops always stack above sidebar/topbar */
        .modal-backdrop {
            z-index: 1065 !important;
        }

        .modal {
            z-index: 1070 !important;
        }

        .adm-footer {
            margin-top: 28px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12px;
            color: var(--mut);
        }

        /* ── Avatars (Cycling Soft Palette like FilterBook) ── */
        .av {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            flex: none;
        }

        .a0 {
            background: #ffe8de;
            color: #d94e1f;
        }

        .a1 {
            background: #dcf5ea;
            color: #0c7a53;
        }

        .a2 {
            background: #fdf0d5;
            color: #9a5b00;
        }

        .a3 {
            background: #e0f2fe;
            color: #0369a1;
        }

        .a4 {
            background: #ede9fe;
            color: #6d28d9;
        }

        [data-theme="dark"] .a0 {
            background: #431d11;
            color: #ff9f7d;
        }

        [data-theme="dark"] .a1 {
            background: #0f3a30;
            color: #6fe0b5;
        }

        [data-theme="dark"] .a2 {
            background: #3d2d0c;
            color: #f5c26b;
        }

        [data-theme="dark"] .a3 {
            background: #143c68;
            color: #8fd0fd;
        }

        [data-theme="dark"] .a4 {
            background: #2a2757;
            color: #b9b0ff;
        }

        /* ── SweetAlert2 Theme ── */
        .swal2-popup:not(.swal2-toast) {
            border-radius: 18px !important;
            font-family: var(--font) !important;
            padding: 1.75rem !important;
            background: var(--card) !important;
            color: var(--ink) !important;
        }

        .swal2-popup:not(.swal2-toast) .swal2-title {
            font-weight: 700 !important;
            color: var(--ink) !important;
        }

        .swal2-popup.swal2-toast {
            font-family: var(--font) !important;
            padding: 0.72rem 1rem !important;
            border-radius: 14px !important;
            border: 1px solid var(--line) !important;
            border-left: 4px solid var(--brand) !important;
            background: var(--card) !important;
            color: var(--ink) !important;
            box-shadow: 0 14px 34px -10px rgba(15, 23, 42, 0.22) !important;
        }

        .swal2-styled.swal2-confirm {
            background: var(--btn) !important;
            border-radius: 10px !important;
            font-weight: 600 !important;
        }

        /* ── Mobile Bottom Dock Navigation (< 992px) ── */
        .fb-bottom-bar {
            display: none;
            position: fixed;
            bottom: max(12px, env(safe-area-inset-bottom));
            left: 12px;
            right: 12px;
            max-width: 480px;
            margin: 0 auto;
            z-index: 1030;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 6px;
            box-shadow: 0 12px 32px -8px rgba(15, 23, 42, .16), 0 4px 16px -6px rgba(255, 107, 53, .22);
            transition: background .25s ease, border-color .25s ease, box-shadow .25s ease;
        }

        [data-theme="dark"] .fb-bottom-bar {
            background: rgba(27, 22, 20, .94);
            border-color: var(--line);
            box-shadow: 0 14px 36px rgba(0, 0, 0, .55);
        }

        .fb-bot-nav-inner {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 4px;
            align-items: stretch;
        }

        .fb-bot-nav-item {
            border: 0;
            background: transparent;
            text-decoration: none !important;
            color: var(--mut);
            display: flex;
            align-items: stretch;
            justify-content: center;
            padding: 0;
            min-width: 0;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
        }

        .fb-bot-nav-pill {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            padding: 7px 4px 6px;
            border-radius: 16px;
            font-size: 10.5px;
            font-weight: 600;
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: inherit;
            position: relative;
            transition: background .2s ease, color .2s ease, transform .15s ease, box-shadow .2s ease;
        }

        .fb-bot-nav-pill > span {
            display: block;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fb-bot-nav-pill i {
            font-size: 15px;
            line-height: 1;
            transition: transform .2s ease;
        }

        .fb-bot-nav-item:hover .fb-bot-nav-pill {
            background: var(--soft);
            color: var(--ink);
        }

        .fb-bot-nav-item:active .fb-bot-nav-pill {
            transform: scale(0.95);
        }

        .fb-bot-nav-item.active .fb-bot-nav-pill {
            background: var(--btn);
            color: #ffffff !important;
            box-shadow: 0 8px 18px -6px rgba(255, 107, 53, .75);
        }

        .fb-bot-nav-item.active .fb-bot-nav-pill i {
            transform: translateY(-1px);
            color: #ffffff !important;
        }

        /* ── Global Dark Mode & Legacy Compatibility Helpers ── */
        [data-theme="dark"] .custom-card,
        [data-theme="dark"] .modal-content,
        [data-theme="dark"] .card,
        [data-theme="dark"] .bg-white {
            background-color: var(--card) !important;
            color: var(--ink) !important;
            border-color: var(--line) !important;
        }

        [data-theme="dark"] .text-dark {
            color: var(--ink) !important;
        }

        [data-theme="dark"] .text-muted {
            color: var(--mut) !important;
        }

        [data-theme="dark"] .bg-light {
            background-color: var(--soft) !important;
        }

        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: var(--soft);
            border-color: var(--line);
            color: var(--ink);
        }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: var(--card);
            border-color: var(--brand);
            color: var(--ink);
        }

        [data-theme="dark"] .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        /* Legacy Bootstrap button alignment */
        .btn-primary {
            background: var(--btn);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 12px;
            box-shadow: 0 6px 16px -6px rgba(255, 107, 53, .5);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--brand-lo) !important;
            color: #fff !important;
        }

        /* ── Responsive Breakpoints ── */
        @media (max-width: 991px) {
            .side {
                position: fixed;
                top: 0;
                left: 0;
                margin: 12px;
                height: calc(100% - 24px);
                z-index: 1050;
                transform: translateX(-120%);
                box-shadow: 0 12px 40px rgba(15, 23, 42, .3);
            }

            .side.open {
                transform: none;
            }

            .sx {
                display: inline-flex;
            }

            .main {
                padding: 14px 14px calc(94px + env(safe-area-inset-bottom));
            }

            .top {
                gap: 8px;
                margin-bottom: 16px;
            }

            .fb-bottom-bar {
                display: block;
            }
        }

        @media (max-width: 374px) {
            .fb-bottom-bar {
                left: 8px;
                right: 8px;
                border-radius: 18px;
                padding: 5px;
            }

            .fb-bot-nav-pill {
                font-size: 9.5px;
                padding: 6px 2px 5px;
                border-radius: 13px;
            }

            .fb-bot-nav-pill i {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <div class="ov" id="ov"></div>

        <!-- ========== Floating Sidebar ========== -->
        <aside class="side" id="side" aria-label="Primary Navigation">
            <a href="<?= base_url('dashboard') ?>" class="brand">
                <span class="brand-badge"><i class="fa-solid fa-layer-group"></i></span>
                <div>
                    <span class="wm">AXIS</span>
                    <span class="wm-sub">Control Center</span>
                </div>
                <button class="sx" id="close" type="button" aria-label="Close menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </a>

            <nav class="menu" aria-label="Main navigation">
                <div class="lbl">MAIN</div>
                <a href="<?= base_url('dashboard') ?>" <?= $isDashboardMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-table-cells-large"></i>
                    <span>Dashboard</span>
                </a>

                <div class="lbl">CATALOG</div>
                <a href="<?= base_url('product') ?>" <?= $isProductMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-box-open"></i>
                    <span>Products</span>
                    <?php if ($navProductsCount > 0): ?>
                        <span class="bd"><?= $navProductsCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('category') ?>" <?= $isCategoryMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-shapes"></i>
                    <span>Categories</span>
                </a>
                <a href="<?= base_url('sub_category') ?>" <?= $isSubcategoryMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-sitemap"></i>
                    <span>Subcategories</span>
                </a>
                <a href="<?= base_url('file_type') ?>" <?= $isFileTypeMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-file-code"></i>
                    <span>File Types</span>
                </a>

                <div class="lbl">USERS &amp; PHOTOCAD</div>
                <a href="<?= base_url('user') ?>" <?= $isUserMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-users"></i>
                    <span>Users</span>
                    <?php if ($navUsersCount > 0): ?>
                        <span class="bd"><?= $navUsersCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('photocad/conversions') ?>" <?= $isPhotocadHistoryMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span>PhotoCAD History</span>
                    <?php if ($navProcessingConvCount > 0): ?>
                        <span class="bd"><?= $navProcessingConvCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('photocad/plans') ?>" <?= $isPhotocadPlansMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-coins"></i>
                    <span>Credit Plans</span>
                </a>
                <a href="<?= base_url('photocad/purchases') ?>" <?= $isPhotocadPurchMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-receipt"></i>
                    <span>Plan Purchases</span>
                    <?php if ($navPendingPurchCount > 0): ?>
                        <span class="bd r"><?= $navPendingPurchCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('photocad/settings') ?>" <?= $isPhotocadSettingsMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-sliders"></i>
                    <span>PhotoCAD Settings</span>
                </a>

                <div class="lbl">ACCOUNT</div>
                <a href="<?= base_url('profile') ?>" <?= $isProfileMenu ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
            </nav>

            <div class="sb">
                <div class="me" id="userProfileTrigger" title="Account options">
                    <?php if (!empty($adminImg) && file_exists(FCPATH . $adminImg)): ?>
                        <img src="<?= base_url($adminImg) ?>" alt="<?= html_escape($adminName) ?>" class="av">
                    <?php else: ?>
                        <span class="av"><?= html_escape($adminInitials) ?></span>
                    <?php endif; ?>
                    <div>
                        <b><?= html_escape($adminName) ?></b>
                        <small><?= html_escape($adminEmail) ?></small>
                    </div>
                    <i class="fa-solid fa-ellipsis ms-auto text-muted"></i>

                    <div class="user-dropdown-pane" id="userDropdownPane">
                        <a href="<?= base_url('profile') ?>"><i class="fa-regular fa-user"></i> Profile &amp; Security</a>
                        <a href="<?= base_url('photocad/conversions') ?>"><i class="fa-solid fa-wand-magic-sparkles"></i> PhotoCAD History</a>
                        <hr>
                        <a href="<?= base_url('logout') ?>" class="danger-link"><i class="fa-solid fa-right-from-bracket"></i> Log out</a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ========== Main Area ========== -->
        <main class="main" id="main">
            <header class="top">
                <button class="ibtn d-lg-none" id="menu" type="button" aria-label="Open menu" aria-controls="side" aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <span class="crumb">
                    <span>AXIS</span>
                    <i class="fa-solid fa-chevron-right xs mx-1 opacity-75"></i>
                    <b><?= html_escape($crumbTitle) ?></b>
                </span>

                <span class="chip d-none d-sm-inline-flex" title="Today">
                    <i class="fa-regular fa-calendar"></i>
                    <span><?= date('j M Y') ?></span>
                </span>

                <a href="<?= base_url('photocad/purchases') ?>" class="ibtn" title="Plan Purchases &amp; Pending Orders" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <?php if ($navPendingPurchCount > 0): ?>
                        <span class="dot"><?= $navPendingPurchCount ?></span>
                    <?php endif; ?>
                </a>

                <button class="ibtn" id="theme" type="button" title="Toggle dark mode" aria-label="Toggle dark mode">
                    <i class="fa-regular fa-moon"></i>
                </button>

                <a href="<?= base_url('product/add') ?>" class="btn-p">
                    <i class="fa-solid fa-plus"></i>
                    <span class="d-none d-sm-inline">Add Product</span>
                </a>
            </header>

            <div class="adm-page-content">