<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ToolHub — 100+ Business & Utility Tools')</title>
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/qr-generator.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/link-shortener.css') }}" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">

    @yield('head')
</head>
<body>

    {{-- ===================== SIDEBAR ===================== --}}
    <aside id="sidebar" class="sidebar">

        {{-- Logo --}}
        <div class="sidebar-logo">
            <a href="{{ url('/') }}" class="logo-link">
                <span class="logo-bracket">[</span>
                <span class="logo-text">TOOL</span>
                <span class="logo-accent">HUB</span>
                <span class="logo-bracket">]</span>
            </a>
            <button id="sidebarToggle" class="sidebar-toggle-btn d-lg-none">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        {{-- Search --}}
        <div class="sidebar-search">
            <div class="search-wrap">
                <i class="bi bi-search search-icon"></i>
                <input type="text" id="sidebarSearch" placeholder="Search tools..." autocomplete="off">
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav">

            <div class="nav-label">GENERAL</div>
            <a href="{{ url('/') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ url('/tools') }}" class="nav-item {{ request()->is('tools') ? 'active' : '' }}">
                <i class="bi bi-tools"></i>
                <span>All Tools</span>
                <span class="nav-badge">100+</span>
            </a>
            <a href="{{ url('/favourites') }}" class="nav-item {{ request()->is('favourites') ? 'active' : '' }}">
                <i class="bi bi-bookmark"></i>
                <span>Favourites</span>
            </a>
            <a href="{{ url('/recent') }}" class="nav-item {{ request()->is('recent') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Recently Used</span>
            </a>

            <div class="nav-label">FILE TOOLS</div>
            <a href="{{ url('/tools/file-converter') }}" class="nav-item {{ request()->is('tools/file-converter') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-arrow-right"></i>
                <span>File Converter</span>
            </a>
            <a href="{{ url('/tools/pdf-tools') }}" class="nav-item {{ request()->is('tools/pdf-tools') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-pdf"></i>
                <span>PDF Tools</span>
            </a>
            <a href="{{ url('/tools/image-editor') }}" class="nav-item {{ request()->is('tools/image-editor') ? 'active' : '' }}">
                <i class="bi bi-image"></i>
                <span>Image Editor</span>
            </a>
            <a href="{{ url('/tools/compressor') }}" class="nav-item {{ request()->is('tools/compressor') ? 'active' : '' }}">
                <i class="bi bi-file-zip"></i>
                <span>File Compressor</span>
            </a>

            <div class="nav-label">BUSINESS</div>
            <a href="{{ url('/tools/ledger') }}" class="nav-item {{ request()->is('tools/ledger') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span>Ledger</span>
            </a>
            <a href="{{ url('/tools/invoice-generator') }}" class="nav-item {{ request()->is('tools/invoice-generator') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Invoice Generator</span>
            </a>
            <a href="{{ url('/tools/expense-tracker') }}" class="nav-item {{ request()->is('tools/expense-tracker') ? 'active' : '' }}">
                <i class="bi bi-graph-down-arrow"></i>
                <span>Expense Tracker</span>
            </a>
            <a href="{{ url('/tools/contract-builder') }}" class="nav-item {{ request()->is('tools/contract-builder') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-check"></i>
                <span>Contract Builder</span>
            </a>

            <div class="nav-label">TEXT & CODE</div>
            <a href="{{ url('/tools/text-tools') }}" class="nav-item {{ request()->is('tools/text-tools') ? 'active' : '' }}">
                <i class="bi bi-type"></i>
                <span>Text Tools</span>
            </a>
            <a href="{{ url('/tools/code-formatter') }}" class="nav-item {{ request()->is('tools/code-formatter') ? 'active' : '' }}">
                <i class="bi bi-code-slash"></i>
                <span>Code Formatter</span>
            </a>
            <a href="{{ url('/tools/json-tools') }}" class="nav-item {{ request()->is('tools/json-tools') ? 'active' : '' }}">
                <i class="bi bi-braces"></i>
                <span>JSON Tools</span>
            </a>

            <div class="nav-label">CALCULATORS</div>
            <a href="{{ url('/tools/calculator') }}" class="nav-item {{ request()->is('tools/calculator') ? 'active' : '' }}">
                <i class="bi bi-calculator"></i>
                <span>Calculator</span>
            </a>
            <a href="{{ url('/tools/unit-converter') }}" class="nav-item {{ request()->is('tools/unit-converter') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>
                <span>Unit Converter</span>
            </a>
            <a href="{{ url('/tools/currency-converter') }}" class="nav-item {{ request()->is('tools/currency-converter') ? 'active' : '' }}">
                <i class="bi bi-currency-exchange"></i>
                <span>Currency Converter</span>
            </a>

            <div class="nav-label">UTILITIES</div>
            <a href="{{ url('/tools/qr-generator') }}" class="nav-item {{ request()->is('tools/qr-generator') ? 'active' : '' }}">
                <i class="bi bi-qr-code"></i>
                <span>QR Generator</span>
            </a>
            <a href="{{ url('/tools/password-generator') }}" class="nav-item {{ request()->is('tools/password-generator') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i>
                <span>Password Generator</span>
            </a>
            <a href="{{ url('/tools/color-picker') }}" class="nav-item {{ request()->is('tools/color-picker') ? 'active' : '' }}">
                <i class="bi bi-palette"></i>
                <span>Color Picker</span>
            </a>

        </nav>

        {{-- Sidebar Footer --}}
        <div class="sidebar-footer">
            <a href="{{ url('/settings') }}" class="nav-item">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </div>

    </aside>

    {{-- ===================== MAIN WRAPPER ===================== --}}
    <div class="main-wrapper" id="mainWrapper">

        {{-- TOP NAVBAR --}}
        <header class="topbar">
            <div class="topbar-left">
                <button id="mobileSidebarOpen" class="hamburger-btn d-lg-none">
                    <i class="bi bi-list"></i>
                </button>
                <button id="sidebarCollapseBtn" class="hamburger-btn d-none d-lg-flex">
                    <i class="bi bi-layout-sidebar"></i>
                </button>
                <div class="topbar-breadcrumb">
                    @yield('breadcrumb', '<span>Dashboard</span>')
                </div>
            </div>
            <div class="topbar-right">
                {{-- Global Search --}}
                <div class="topbar-search d-none d-md-flex">
                    <i class="bi bi-search"></i>
                    <input type="text" id="globalSearch" placeholder="Search 100+ tools...">
                </div>
                {{-- Theme placeholder --}}
                <button class="icon-btn" id="themeToggle" title="Toggle theme">
                    <i class="bi bi-circle-half"></i>
                </button>
                {{-- Notifications --}}
                <button class="icon-btn position-relative" title="Notifications">
                    <i class="bi bi-bell"></i>
                    <span class="notif-dot"></span>
                </button>
                {{-- User --}}
                <div class="user-chip dropdown">
                    <button class="user-chip-btn dropdown-toggle" data-bs-toggle="dropdown">
                        <span class="user-avatar">JD</span>
                        <span class="user-name d-none d-md-inline">John Doe</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end custom-dropdown">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- SEARCH OVERLAY RESULTS --}}
        <div id="searchOverlay" class="search-overlay d-none">
            <div class="search-results-box">
                <div class="search-results-header">
                    <span>Results for "<span id="searchQuery"></span>"</span>
                    <button id="closeSearch"><i class="bi bi-x-lg"></i></button>
                </div>
                <div id="searchResultsList" class="search-results-list"></div>
            </div>
        </div>

        {{-- PAGE CONTENT --}}
        <main class="page-content">
            @yield('content')
        </main>

        {{-- FOOTER --}}
        <footer class="site-footer">
            <div class="footer-inner">
                <span class="footer-logo">[TOOLHUB]</span>
                <span class="footer-copy">&copy; {{ date('Y') }} ToolHub. All rights reserved.</span>
                <div class="footer-links">
                    <a href="#">Privacy</a>
                    <a href="#">Terms</a>
                    <a href="#">Contact</a>
                </div>
            </div>
        </footer>

    </div>

    {{-- Sidebar Overlay (mobile) --}}
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- Custom JS --}}
    <script src="{{ asset('assets/js/app.js') }}"></script>

    @yield('scripts')
</body>
</html>