<?php
/**
 * INFYNOSPARK TECHNOLOGIES - Configuration File
 * Master config for site-wide constants, URLs, and helper functions.
 */

// Prevent direct script execution if necessary
if (!defined('INFYNOSPARK_INIT')) {
    define('INFYNOSPARK_INIT', true);
}

// Brand Information
define('COMPANY_NAME', 'INFYNOSPARK TECHNOLOGIES');
define('COMPANY_TAGLINE', 'Empowering Businesses With Intelligent Technology');
define('COMPANY_EMAIL', 'contact@infynospark.com');
define('COMPANY_PHONE', '+91 76667 62800');

// Base URL calculation - Handles XAMPP subdirectories and production domains dynamically
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
$currentDir = str_replace('\\', '/', dirname(__DIR__));

if (!empty($docRoot) && strpos($currentDir, $docRoot) === 0) {
    $relativePath = substr($currentDir, strlen($docRoot));
    $baseUrl = rtrim($relativePath, '/') . '/';
} else {
    $baseUrl = '/INFYNOSPARK/';
}

define('BASE_URL', $baseUrl);

/**
 * Generate full URL for pages
 */
function url($path = '') {
    return BASE_URL . ltrim($path, '/');
}

/**
 * Generate full URL for assets
 */
function asset($path = '') {
    return BASE_URL . 'assets/' . ltrim($path, '/');
}

/**
 * Check if the given page is active
 */
function is_active($pageName, $currentPageName = '') {
    return ($pageName === $currentPageName) ? 'active' : '';
}
