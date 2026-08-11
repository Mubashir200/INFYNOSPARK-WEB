<?php
if (!defined('INFYNOSPARK_INIT')) {
    require_once __DIR__ . '/config.php';
}
$current_page = $current_page ?? 'home';
?>
<!-- Header & Navigation Bar -->
<header class="site-header" id="site-header">
    <div class="nav-container">
        <!-- Brand Logo -->
        <a href="<?php echo url('index.php'); ?>" class="brand-logo" aria-label="INFYNOSPARK TECHNOLOGIES Home">
            <img src="<?php echo asset('images/logo.png'); ?>" alt="INFYNOSPARK TECHNOLOGIES Logo" class="logo-img">
            <div class="logo-text-group">
                <span class="logo-title"><span class="logo-title-infyno">INFYNO</span><span class="logo-title-spark">SPARK</span></span>
                <span class="logo-subtitle">TECHNOLOGIES</span>
            </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="desktop-nav" aria-label="Main Navigation">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="<?php echo url('index.php'); ?>" class="nav-link <?php echo is_active('home', $current_page); ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo url('pages/services.php'); ?>" class="nav-link <?php echo is_active('services', $current_page); ?>">Services</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo url('pages/BioInfyno.php'); ?>" class="nav-link <?php echo is_active('BioInfyno', $current_page); ?>">
                        <span class="BioInfyno-badge">BioInfyno</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo url('pages/blog.php'); ?>" class="nav-link <?php echo is_active('blog', $current_page); ?>">Blog</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo url('pages/about.php'); ?>" class="nav-link <?php echo is_active('about', $current_page); ?>">About Us</a>
                </li>
            </ul>
        </nav>

        <!-- Desktop Contact CTA & Theme Toggle -->
        <div class="header-cta-group">
            <button type="button" class="theme-toggle-btn" id="theme-toggle-btn" aria-label="Toggle Theme" title="Toggle Light / Dark Mode">
                <i class="fa-solid fa-sun theme-icon-sun"></i>
                <i class="fa-solid fa-moon theme-icon-moon"></i>
            </button>
            <a href="<?php echo url('pages/contact.php'); ?>" class="btn btn-gold btn-sm nav-cta">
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
        <a href="<?php echo url('index.php'); ?>" class="brand-logo drawer-logo">
            <img src="<?php echo asset('images/logo.png'); ?>" alt="INFYNOSPARK Logo" class="logo-img">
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
                <a href="<?php echo url('index.php'); ?>" class="mobile-nav-link <?php echo is_active('home', $current_page); ?>">
                    <i class="fa-solid fa-house"></i> Home
                </a>
            </li>
            <li>
                <a href="<?php echo url('pages/services.php'); ?>" class="mobile-nav-link <?php echo is_active('services', $current_page); ?>">
                    <i class="fa-solid fa-layer-group"></i> Services
                </a>
            </li>
            <li>
                <a href="<?php echo url('pages/BioInfyno.php'); ?>" class="mobile-nav-link <?php echo is_active('BioInfyno', $current_page); ?>">
                    <i class="fa-solid fa-fingerprint"></i> BioInfyno Product
                </a>
            </li>
            <li>
                <a href="<?php echo url('pages/blog.php'); ?>" class="mobile-nav-link <?php echo is_active('blog', $current_page); ?>">
                    <i class="fa-solid fa-newspaper"></i> Blog & Insights
                </a>
            </li>
            <li>
                <a href="<?php echo url('pages/about.php'); ?>" class="mobile-nav-link <?php echo is_active('about', $current_page); ?>">
                    <i class="fa-solid fa-building"></i> About Us
                </a>
            </li>
            <li>
                <a href="<?php echo url('pages/privacy-policy.php'); ?>" class="mobile-nav-link <?php echo is_active('privacy', $current_page); ?>">
                    <i class="fa-solid fa-shield-halved"></i> Privacy Policy
                </a>
            </li>
        </ul>

        <div class="drawer-cta-wrapper">
            <a href="<?php echo url('pages/contact.php'); ?>" class="btn btn-gold btn-full">
                <span>Get In Touch</span>
                <i class="fa-solid fa-paper-plane"></i>
            </a>
        </div>

        <div class="drawer-contact-info">
            <p><i class="fa-solid fa-envelope"></i> <?php echo COMPANY_EMAIL; ?></p>
            <p><i class="fa-solid fa-phone"></i> <?php echo COMPANY_PHONE; ?></p>
        </div>
    </div>
</aside>

