@props(['currentPage' => 'home'])

<!-- Header & Navigation Bar -->
<header class="site-header" id="site-header">
    <div class="nav-container">
        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="brand-logo" aria-label="INFYNOSPARK TECHNOLOGIES Home">
            <img src="{{ asset('assets/images/logo.png') }}" alt="INFYNOSPARK TECHNOLOGIES Logo" class="logo-img">
            <div class="logo-text-group">
                <span class="logo-title"><span class="logo-title-infyno">INFYNO</span><span class="logo-title-spark">SPARK</span></span>
                <span class="logo-subtitle">TECHNOLOGIES</span>
            </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="desktop-nav" aria-label="Main Navigation">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('bioinfyno') }}" class="nav-link {{ request()->routeIs('bioinfyno') ? 'active' : '' }}">
                        <span class="BioInfyno-badge">BioInfyno</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('blog.index') }}" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
                </li>
            </ul>
        </nav>

        <!-- Desktop Contact CTA & Theme Toggle -->
        <div class="header-cta-group">
            <button type="button" class="theme-toggle-btn" id="theme-toggle-btn" aria-label="Toggle Theme" title="Toggle Light / Dark Mode">
                <i class="fa-solid fa-sun theme-icon-sun"></i>
                <i class="fa-solid fa-moon theme-icon-moon"></i>
            </button>
            <a href="{{ route('contact.index') }}" class="btn btn-gold btn-sm nav-cta">
                <span>Contact Us</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <!-- Mobile Hamburger Button -->
        <button type="button" class="mobile-hamburger" id="hamburger-btn" aria-label="Toggle Mobile Navigation" aria-expanded="false" aria-controls="mobile-drawer">
            <span class="hamburger-line line-1"></span>
            <span class="hamburger-line line-2"></span>
            <span class="hamburger-line line-3"></span>
        </button>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div class="mobile-drawer-overlay" id="drawer-overlay"></div>
<aside class="mobile-drawer" id="mobile-drawer" aria-label="Mobile Navigation Menu" aria-hidden="true">
    <div class="drawer-header">
        <a href="{{ route('home') }}" class="brand-logo drawer-logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="INFYNOSPARK Logo" class="logo-img">
            <div class="logo-text-group drawer-logo-text">
                <span class="logo-title"><span class="logo-title-infyno">INFYNO</span><span class="logo-title-spark">SPARK</span></span>
                <span class="logo-subtitle">TECHNOLOGIES</span>
            </div>
        </a>
        <div class="drawer-header-actions">
            <button type="button" class="theme-toggle-btn drawer-theme-btn" id="drawer-theme-toggle-btn" aria-label="Toggle Theme">
                <i class="fa-solid fa-sun theme-icon-sun"></i>
                <i class="fa-solid fa-moon theme-icon-moon"></i>
            </button>
            <button type="button" class="drawer-close-btn" id="drawer-close-btn" aria-label="Close Menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>

    <div class="drawer-body">
        <ul class="mobile-nav-list">
            <li>
                <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i> Home
                </a>
            </li>
            <li>
                <a href="{{ route('services') }}" class="mobile-nav-link {{ request()->routeIs('services') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i> Services
                </a>
            </li>
            <li>
                <a href="{{ route('bioinfyno') }}" class="mobile-nav-link {{ request()->routeIs('bioinfyno') ? 'active' : '' }}">
                    <i class="fa-solid fa-fingerprint"></i> BioInfyno Product
                </a>
            </li>
            <li>
                <a href="{{ route('blog.index') }}" class="mobile-nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-newspaper"></i> Blog & Insights
                </a>
            </li>
            <li>
                <a href="{{ route('about') }}" class="mobile-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                    <i class="fa-solid fa-building"></i> About Us
                </a>
            </li>
            <li>
                <a href="{{ route('privacy') }}" class="mobile-nav-link {{ request()->routeIs('privacy') ? 'active' : '' }}">
                    <i class="fa-solid fa-shield-halved"></i> Privacy Policy
                </a>
            </li>
        </ul>

        <div class="drawer-cta-wrapper">
            <a href="{{ route('contact.index') }}" class="btn btn-gold btn-full">
                <span>Get In Touch</span>
                <i class="fa-solid fa-paper-plane"></i>
            </a>
        </div>

        <div class="drawer-contact-info">
            <p><i class="fa-solid fa-envelope"></i> {{ config('company.email') }}</p>
            <p><i class="fa-solid fa-phone"></i> {{ config('company.phone') }}</p>
        </div>
    </div>
</aside>
