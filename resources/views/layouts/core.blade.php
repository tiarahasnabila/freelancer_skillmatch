{{-- 
    Layout Dasar (Core)
    Mengatur meta tag dasar, CSS global (variables), dan skrip utilitas global.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'SkillMatch'))</title>

    <!-- Early Theme Init Script to Prevent FOUC -->
    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('skillmatch_theme');
                const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const activeTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', activeTheme);
            } catch (e) {}
        })();
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Iconify -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>

    <style>
        /* Global Reset & Base Styles */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            line-height: 1.5;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        /* Brand Colors & Light Theme */
        :root, [data-theme="light"] {
            --primary-color: #38C1B9;
            --primary-hover: #2da89f;
            --secondary-color: #475569;
            --secondary-hover: #334155;
            --danger-color: #ef4444;
            --danger-hover: #dc2626;
            --success-color: #10b981;
            --warning-color: #f59e0b;

            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;

            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-muted: #f1f5f9;

            --border-color: #e2e8f0;
            --border-light: #f1f5f9;

            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 8px 25px rgba(0, 0, 0, 0.15);

            --navbar-height: 70px;
            --sidebar-width: 240px;

            /* Chat variables fallback */
            --chat-bg-primary: #f8fafc;
            --chat-bg-secondary: #ffffff;
            --chat-border: #e2e8f0;
            --chat-text-primary: #1e293b;
            --chat-text-secondary: #64748b;
            --chat-text-muted: #94a3b8;
            --chat-sent-bg: #38C1B9;
            --chat-received-bg: #ffffff;
            --chat-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            --chat-shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Dark Theme Variables */
        [data-theme="dark"] {
            --primary-color: #38C1B9;
            --primary-hover: #4fd1c5;
            --secondary-color: #64748b;
            --secondary-hover: #94a3b8;
            --danger-color: #f87171;
            --danger-hover: #ef4444;
            --success-color: #34d399;
            --warning-color: #fbbf24;

            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;

            --bg-primary: #0f172a;       /* Dark slate card/navbar/sidebar */
            --bg-secondary: #020617;     /* Deep navy/black body */
            --bg-muted: #1e293b;         /* Muted elements, inputs, hover */

            --border-color: #1e293b;
            --border-light: #1e293b;

            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.4);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.5);
            --shadow-lg: 0 8px 25px rgba(0, 0, 0, 0.65);

            /* Chat variables for dark mode */
            --chat-bg-primary: #020617;
            --chat-bg-secondary: #0f172a;
            --chat-border: #1e293b;
            --chat-text-primary: #f8fafc;
            --chat-text-secondary: #94a3b8;
            --chat-text-muted: #64748b;
            --chat-sent-bg: #38C1B9;
            --chat-received-bg: #1e293b;
            --chat-shadow: 0 4px 6px rgba(0, 0, 0, 0.35);
            --chat-shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.55);
        }

        /* Typography */
        .text-primary { color: var(--text-primary); }
        .text-secondary { color: var(--text-secondary); }
        .text-muted { color: var(--text-muted); }

        /* Layout Components */
        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Top Navigation */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--navbar-height);
            background: var(--bg-primary);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            z-index: 1001;
            box-shadow: var(--shadow-sm);
            max-width: 100vw;
            overflow: visible;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex: 1;
            min-width: 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            white-space: nowrap;
        }

        .navbar-brand:hover {
            color: var(--primary-color);
            text-decoration: none;
        }

        .navbar-brand span:last-child {
            color: var(--text-primary);
        }

        .navbar-title {
            margin-left: 2rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            white-space: nowrap;
        }

        .navbar-center {
            flex: 2;
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 600px;
            margin: 0 auto;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex: 1;
            justify-content: flex-end;
        }

        /* Search Component */
        .search-container {
            position: relative;
            width: 100%;
            max-width: 450px;
            background: var(--bg-primary);
            border-radius: 8px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .search-container:focus-within {
            box-shadow: 0 4px 16px rgba(56, 193, 185, 0.15);
            border-color: var(--primary-color);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            color: var(--text-muted);
            font-size: 1.1rem;
            z-index: 2;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            background: transparent;
            outline: none;
            color: var(--text-primary);
            flex: 1;
        }

        .search-input::placeholder {
            color: var(--text-muted);
            font-weight: 400;
        }

        .search-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin: 4px;
            white-space: nowrap;
            min-width: 80px;
            flex-shrink: 0;
        }

        .search-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(56, 193, 185, 0.3);
        }

        /* Profile & Auth */
        .navbar-profile {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid var(--border-color);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-muted);
            color: var(--text-secondary);
            text-decoration: none;
        }

        .navbar-profile:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            text-decoration: none;
        }

        .navbar-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Theme Toggle Button */
        .theme-toggle-btn {
            background: var(--bg-muted);
            border: 1px solid var(--border-color);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            color: var(--text-primary);
            font-size: 1.35rem;
            transition: all 0.25s ease;
            padding: 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            flex-shrink: 0;
        }

        .theme-toggle-btn:hover {
            background: var(--border-color);
            color: var(--primary-color);
            transform: rotate(20deg) scale(1.05);
        }

        [data-theme="dark"] .theme-toggle-btn {
            color: #fbbf24;
        }

        /* Dark mode component enhancements */
        [data-theme="dark"] .top-navbar {
            background: var(--bg-primary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] .search-container {
            background: var(--bg-muted);
            border-color: var(--border-color);
        }

        [data-theme="dark"] .search-input {
            color: var(--text-primary);
        }

        [data-theme="dark"] .search-input::placeholder {
            color: var(--text-muted);
        }

        [data-theme="dark"] .notif-btn {
            background: var(--bg-muted);
            border: 1px solid var(--border-color);
            color: var(--primary-color);
        }

        [data-theme="dark"] .notif-btn:hover {
            background: var(--border-color);
        }

        [data-theme="dark"] .navbar-profile {
            border-color: var(--border-color);
            background-color: var(--bg-muted);
            color: var(--text-secondary);
        }

        [data-theme="dark"] .navbar-profile:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        [data-theme="dark"] .sidebar {
            background: var(--bg-primary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] .nav-item {
            color: var(--text-secondary);
        }

        [data-theme="dark"] .nav-item:hover {
            background: var(--bg-muted);
            color: var(--text-primary);
        }

        [data-theme="dark"] .nav-icon {
            background: var(--bg-muted);
            color: var(--text-secondary);
        }

        [data-theme="dark"] .card {
            background: var(--bg-primary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] input:not([type="checkbox"]):not([type="radio"]), 
        [data-theme="dark"] select, 
        [data-theme="dark"] textarea {
            background-color: var(--bg-muted);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] table {
            color: var(--text-primary);
        }

        [data-theme="dark"] th {
            background-color: var(--bg-muted);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] td {
            border-color: var(--border-color);
        }

        [data-theme="dark"] .notif-dropdown {
            background: var(--bg-primary);
            border-color: var(--border-color);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.5);
        }

        [data-theme="dark"] .notif-header {
            background: var(--bg-secondary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] .notif-item {
            border-color: var(--border-color);
        }

        [data-theme="dark"] .notif-item:hover {
            background: var(--bg-muted);
        }

        [data-theme="dark"] .notif-item.unread {
            background: rgba(56, 193, 185, 0.12);
        }

        [data-theme="dark"] .notif-item.unread:hover {
            background: rgba(56, 193, 185, 0.18);
        }

        [data-theme="dark"] .notif-mark-read-btn:hover {
            background: var(--border-color);
            color: var(--text-primary);
        }

        /* Notifications & Bell Dropdown */
        .navbar-notifications {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .notif-btn {
            background: #f1f5f9;
            border: none;
            cursor: pointer;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            color: var(--primary-color);
            font-size: 1.45rem;
            transition: all 0.2s ease;
            padding: 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        .notif-btn:hover {
            background: #e2e8f0;
            color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .notif-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background: #ef4444;
            color: #ffffff;
            border-radius: 9999px;
            min-width: 20px;
            height: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.45);
            pointer-events: none;
            line-height: 1;
        }

        .notif-dropdown {
            position: absolute;
            top: calc(100% + 14px);
            right: -10px;
            width: 380px;
            max-width: calc(100vw - 24px);
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.16), 0 4px 12px rgba(0, 0, 0, 0.06);
            z-index: 99999;
            display: none;
            overflow: hidden;
            animation: notifDropdownIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .notif-dropdown.show {
            display: block !important;
        }

        @keyframes notifDropdownIn {
            0% { opacity: 0; transform: translateY(-10px) scale(0.96); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        .notif-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-color);
            background: #f8fafc;
        }

        .notif-header-title {
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .notif-count-pill {
            background: rgba(56, 193, 185, 0.15);
            color: var(--primary-color);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 9999px;
        }

        .notif-mark-read-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .notif-mark-read-btn:hover {
            background: #e2e8f0;
            color: var(--text-primary);
        }

        .notif-body {
            max-height: 400px;
            overflow-y: auto;
        }

        .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 18px;
            text-decoration: none;
            border-bottom: 1px solid var(--border-light);
            transition: background 0.15s ease;
            position: relative;
        }

        .notif-item:hover {
            background: #f8fafc;
            text-decoration: none;
        }

        .notif-item.unread {
            background: #f0fdfa;
        }

        .notif-item.unread:hover {
            background: #e6fcf7;
        }

        .notif-item-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .icon-message {
            background: #e0f2fe;
            color: #0284c7;
        }

        .icon-offer {
            background: #fef3c7;
            color: #d97706;
        }

        .icon-default {
            background: #f1f5f9;
            color: #64748b;
        }

        .notif-item-content {
            flex: 1;
            min-width: 0;
        }

        .notif-item-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2px;
            gap: 8px;
        }

        .notif-type-tag {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
        }

        .notif-type-tag.tag-message {
            color: #0284c7;
        }

        .notif-type-tag.tag-offer {
            color: #d97706;
        }

        .notif-text {
            font-size: 0.86rem;
            font-weight: 500;
            color: var(--text-primary);
            margin: 0 0 4px 0;
            line-height: 1.4;
            word-break: break-word;
        }

        .notif-time {
            font-size: 0.72rem;
            color: var(--text-muted);
            display: block;
        }

        .notif-unread-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary-color);
            margin-top: 6px;
            flex-shrink: 0;
        }

        .notif-empty {
            padding: 36px 18px;
            text-align: center;
            color: var(--text-muted);
        }

        .notif-empty-icon {
            font-size: 2.8rem;
            margin-bottom: 8px;
            opacity: 0.4;
            display: block;
            margin-left: auto;
            margin-right: auto;
            color: var(--text-muted);
        }

        .notif-empty p {
            font-size: 0.88rem;
            margin: 0;
        }

        .navbar-logout-form {
            margin: 0;
            padding: 0;
        }

        .navbar-logout {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-logout:hover {
            background: var(--danger-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            color: white;
            text-decoration: none;
        }

        /* Custom Modern Modal (e.g. Logout Confirmation) */
        .custom-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.25s;
        }

        .custom-modal-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .custom-modal-box {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            width: 100%;
            max-width: 440px;
            padding: 2.25rem 2rem 1.75rem;
            text-align: center;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            transform: scale(0.92) translateY(15px);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .custom-modal-backdrop.show .custom-modal-box {
            transform: scale(1) translateY(0);
        }

        .custom-modal-close {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            background: transparent;
            border: none;
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 1.25rem;
            transition: all 0.2s ease;
        }

        .custom-modal-close:hover {
            background: var(--bg-muted);
            color: var(--text-primary);
        }

        .custom-modal-icon-wrapper {
            position: relative;
            width: 72px;
            height: 72px;
            margin: 0 auto 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .custom-modal-icon-pulse {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(239, 68, 68, 0.18);
            animation: modalPulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes modalPulse {
            0%, 100% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.25); opacity: 0.2; }
        }

        .custom-modal-icon {
            position: relative;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.85rem;
            z-index: 1;
        }

        .custom-modal-icon.danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #ef4444;
            border: 2px solid #fca5a5;
        }

        [data-theme="dark"] .custom-modal-icon.danger {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.4);
            color: #f87171;
        }

        .custom-modal-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .custom-modal-desc {
            font-size: 0.92rem;
            color: var(--text-secondary);
            line-height: 1.55;
            margin-bottom: 1.75rem;
        }

        .custom-modal-desc strong {
            color: var(--text-primary);
        }

        .custom-modal-actions {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
        }

        .modal-btn {
            flex: 1;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-btn-cancel {
            background: var(--bg-muted);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }

        .modal-btn-cancel:hover {
            background: var(--border-color);
            color: var(--text-primary);
            transform: translateY(-1px);
        }

        .modal-btn-confirm {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35);
        }

        .modal-btn-confirm:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.45);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: var(--navbar-height);
            width: var(--sidebar-width);
            height: calc(100vh - var(--navbar-height));
            background: var(--bg-primary);
            border-right: 1px solid var(--border-color);
            z-index: 1000;
            padding: 1.5rem 0;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.08);
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: var(--text-secondary);
            text-decoration: none;
            cursor: pointer;
            margin-bottom: 0.5rem;
            transition: all 0.2s ease;
            border-radius: 0;
        }

        .nav-item:hover {
            background: var(--bg-secondary);
            color: var(--text-primary);
            text-decoration: none;
        }

        .nav-item.active {
            background: var(--secondary-color);
            color: white;
            border-radius: 12px;
            margin: 0 1rem 0.5rem 1rem;
        }

        .nav-icon {
            width: 32px;
            height: 32px;
            margin-right: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            background: var(--bg-muted);
            border-radius: 8px;
            color: var(--text-secondary);
        }

        .nav-item.active .nav-icon {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .nav-text {
            flex: 1;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .nav-badge {
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: auto;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--navbar-height);
            min-height: calc(100vh - var(--navbar-height));
            padding: 2rem;
            background: var(--bg-secondary);
            max-width: calc(100vw - var(--sidebar-width));
            overflow-x: hidden;
            box-sizing: border-box;
        }

        /* Mobile Toggle */
        .sidebar-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            width: 24px;
            height: 18px;
            justify-content: space-between;
            margin-right: 1rem;
        }

        .sidebar-toggle span {
            width: 100%;
            height: 2px;
            background: var(--text-secondary);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        /* Button Styles */
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            text-decoration: none;
            transform: translateY(-1px);
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            box-shadow: 0 4px 12px rgba(56, 193, 185, 0.3);
        }

        .btn-secondary {
            background: var(--secondary-color);
            color: white;
        }

        .btn-secondary:hover {
            background: var(--secondary-hover);
            box-shadow: 0 4px 12px rgba(71, 85, 105, 0.3);
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background: var(--danger-hover);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        /* Card Styles */
        .card {
            background: var(--bg-primary);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
            margin-bottom: 2rem;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-light);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            :root {
                --sidebar-width: 0px;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-toggle {
                display: flex !important;
            }

            .main-content {
                margin-left: 0;
                max-width: 100vw;
            }

            .navbar-center {
                flex: 1.5;
                max-width: 350px;
            }

            .search-container {
                max-width: 320px;
            }
        }

        @media (max-width: 768px) {
            .navbar-title {
                display: none;
            }

            .navbar-center {
                flex: 2;
                max-width: 280px;
            }

            .search-container {
                max-width: 250px;
            }

            .search-input {
                font-size: 0.85rem;
                padding: 0.6rem 0.8rem 0.6rem 2.5rem;
            }

            .search-btn {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }

            .main-content {
                padding: 1rem;
            }

            .card {
                padding: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .navbar-brand span:last-child {
                display: none;
            }

            .navbar-center {
                display: none;
            }

            .main-content {
                padding: 0.8rem;
            }

            .top-navbar {
                padding: 0 1rem;
            }
        }

        /* Sidebar Overlay for Mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            backdrop-filter: blur(4px);
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* Utility Classes */
        .hidden { display: none !important; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-center { justify-content: center; }
        .justify-between { justify-content: space-between; }
        .gap-1 { gap: 0.25rem; }
        .gap-2 { gap: 0.5rem; }
        .gap-3 { gap: 0.75rem; }
        .gap-4 { gap: 1rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-4 { margin-bottom: 1rem; }
        .mt-4 { margin-top: 1rem; }
        .p-4 { padding: 1rem; }
        .px-4 { padding-left: 1rem; padding-right: 1rem; }
        .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
        .rounded { border-radius: 8px; }
        .rounded-lg { border-radius: 12px; }
        .shadow { box-shadow: var(--shadow-sm); }
        .shadow-lg { box-shadow: var(--shadow-lg); }

        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .slide-up {
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <script>
        window.Laravel = {
            userId: @json(auth()->id()),
            csrfToken: '{{ csrf_token() }}'
        };
    </script>
    @vite(['resources/css/app.css','resources/js/app.js'])



    @stack('styles')
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @yield('body')

    <!-- Global JavaScript -->
    <script>
        // Core functions available globally
        window.SkillMatch = {
            // Sidebar toggle functionality
            toggleSidebar() { // Fungsi toggle sidebar untuk mobile
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                if (sidebar && overlay) {
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');
                }
            },

            // Close sidebar
            closeSidebar() {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                if (sidebar && overlay) {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                }
            },

            // Confirm logout
            confirmLogout() {
                return confirm('Are you sure you want to log out?');
            },

            // Initialize common functionality
            init() {
                console.log('SkillMatch core initialized');

                // Prevent horizontal scroll
                document.body.style.overflowX = 'hidden';
                document.documentElement.style.overflowX = 'hidden';

                // Sidebar toggle setup
                const sidebarToggle = document.getElementById('sidebarToggle');
                const sidebarOverlay = document.getElementById('sidebarOverlay');

                if (sidebarToggle) {
                    sidebarToggle.addEventListener('click', this.toggleSidebar);
                }

                if (sidebarOverlay) {
                    sidebarOverlay.addEventListener('click', this.closeSidebar);
                }

                // Notification dropdown setup
                const notifBtn = document.getElementById('notif-btn');
                const notifDropdown = document.getElementById('notif-dropdown');
                const markAllBtn = document.getElementById('mark-all-read-btn');

                if (notifBtn && notifDropdown) {
                    notifBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        notifDropdown.classList.toggle('show');
                    });

                    document.addEventListener('click', (e) => {
                        if (!notifDropdown.contains(e.target) && !notifBtn.contains(e.target)) {
                            notifDropdown.classList.remove('show');
                        }
                    });
                }

                if (markAllBtn) {
                    markAllBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        const csrf = window.Laravel ? window.Laravel.csrfToken : (document.querySelector('meta[name="csrf-token"]')?.content || '');

                        fetch('/notifications/read-all', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => res.json())
                        .then(() => {
                            const badge = document.getElementById('notif-badge');
                            if (badge) {
                                badge.innerText = '0';
                                badge.style.display = 'none';
                            }
                            const countPill = document.getElementById('notif-count-pill');
                            if (countPill) countPill.style.display = 'none';
                            document.querySelectorAll('#notif-list .notif-item.unread').forEach(el => {
                                el.classList.remove('unread');
                                const dot = el.querySelector('.notif-unread-dot');
                                if (dot) dot.remove();
                            });
                        })
                        .catch(console.error);
                    });
                }

                // Close sidebar on window resize if desktop
                window.addEventListener('resize', () => {
                    if (window.innerWidth > 1024) {
                        this.closeSidebar();
                    }
                });

                // Global keyboard shortcuts
                document.addEventListener('keydown', (e) => {
                    // Escape to close sidebar or clear search
                    if (e.key === 'Escape') {
                        const searchInput = document.getElementById('globalSearch');
                        if (searchInput && searchInput.value) {
                            searchInput.value = '';
                            if (typeof window.clearSearch === 'function') {
                                window.clearSearch();
                            }
                        } else {
                            this.closeSidebar();
                        }
                    }

                    // Ctrl/Cmd + K to focus search
                    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                        e.preventDefault();
                        const searchInput = document.getElementById('globalSearch');
                        if (searchInput) {
                            searchInput.focus();
                            searchInput.select();
                        }
                    }
                });
            }
        };

        // Theme Manager
        window.SkillMatchTheme = {
            getTheme() {
                return localStorage.getItem('skillmatch_theme') || 
                    (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            },
            setTheme(theme) {
                document.documentElement.setAttribute('data-theme', theme);
                localStorage.setItem('skillmatch_theme', theme);
                this.updateIcons(theme);
            },
            toggle() {
                const current = this.getTheme();
                const next = current === 'dark' ? 'light' : 'dark';
                this.setTheme(next);
            },
            updateIcons(theme) {
                const iconDark = document.getElementById('theme-icon-dark');
                const iconLight = document.getElementById('theme-icon-light');
                if (iconDark && iconLight) {
                    if (theme === 'dark') {
                        iconDark.style.display = 'none';
                        iconLight.style.display = 'inline-block';
                    } else {
                        iconDark.style.display = 'inline-block';
                        iconLight.style.display = 'none';
                    }
                }
            },
            init() {
                const theme = this.getTheme();
                this.updateIcons(theme);

                const btn = document.getElementById('theme-toggle-btn');
                if (btn) {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.toggle();
                    });
                }
            }
        };

        // Logout Modal Functions
        window.openLogoutModal = function() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        };

        window.closeLogoutModal = function() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        };

        window.submitLogout = function() {
            const btn = document.getElementById('confirm-logout-btn');
            if (btn) {
                btn.disabled = true;
                btn.style.opacity = '0.7';
                btn.innerHTML = '<iconify-icon icon="material-symbols:hourglass-empty"></iconify-icon> <span>Mengeluarkan...</span>';
            }
            const form = document.getElementById('global-logout-form') || document.querySelector('.navbar-logout-form');
            if (form) {
                form.submit();
            }
        };

        window.confirmLogout = function() {
            window.openLogoutModal();
            return false;
        };

        // Close on backdrop click
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('logoutModal');
            if (modal && e.target === modal) {
                window.closeLogoutModal();
            }
        });

        // Close on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('logoutModal');
                if (modal && modal.classList.contains('show')) {
                    window.closeLogoutModal();
                }
            }
        });

        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', () => {
            window.SkillMatch.init();
            window.SkillMatchTheme.init();
        });
    </script>

    <!-- Global Logout Confirmation Modal -->
    <div class="custom-modal-backdrop" id="logoutModal" role="dialog" aria-modal="true" aria-labelledby="logoutModalTitle">
        <div class="custom-modal-box">
            <button type="button" class="custom-modal-close" onclick="closeLogoutModal()" aria-label="Tutup">
                <iconify-icon icon="material-symbols:close"></iconify-icon>
            </button>
            
            <div class="custom-modal-icon-wrapper">
                <div class="custom-modal-icon-pulse"></div>
                <div class="custom-modal-icon danger">
                    <iconify-icon icon="material-symbols:logout"></iconify-icon>
                </div>
            </div>

            <h3 class="custom-modal-title" id="logoutModalTitle">Konfirmasi Keluar</h3>
            <p class="custom-modal-desc">
                Apakah Anda yakin ingin keluar dari akun <strong>SkillMatch</strong>? Anda perlu memasukkan email dan password kembali untuk mengakses akun Anda.
            </p>

            <div class="custom-modal-actions">
                <button type="button" class="modal-btn modal-btn-cancel" onclick="closeLogoutModal()">
                    Batal
                </button>
                <button type="button" class="modal-btn modal-btn-confirm" id="confirm-logout-btn" onclick="submitLogout()">
                    <iconify-icon icon="material-symbols:logout"></iconify-icon>
                    <span>Ya, Keluar</span>
                </button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
