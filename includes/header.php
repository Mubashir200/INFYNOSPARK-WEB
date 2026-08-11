<?php
if (!defined('INFYNOSPARK_INIT')) {
    require_once __DIR__ . '/config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        (function() {
            const theme = localStorage.getItem('infynospark_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Title & SEO Meta Tags -->
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' . COMPANY_NAME : COMPANY_NAME . ' — Enterprise Technology & AI Solutions'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? htmlspecialchars($page_description) : 'INFYNOSPARK TECHNOLOGIES delivers enterprise-grade web platforms, scalable mobile applications, AI-driven data intelligence, and managed IT solutions.'; ?>">
    <meta name="keywords" content="INFYNOSPARK, Enterprise Software, Web Development, Mobile Apps, AI Data Science, Business Intelligence, Managed IT Services, BioInfyno">
    <meta name="author" content="INFYNOSPARK TECHNOLOGIES">
    
    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="<?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' . COMPANY_NAME : COMPANY_NAME; ?>">
    <meta property="og:description" content="Empowering Businesses With Intelligent Technology. Enterprise web, mobile, AI, and IT solutions.">
    <meta property="og:image" content="<?php echo asset('images/logo.png'); ?>">
    <meta property="og:type" content="website">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo asset('images/logo.png'); ?>">
    <link rel="apple-touch-icon" href="<?php echo asset('images/logo.png'); ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Core Stylesheets -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/responsive.css'); ?>">

    <!-- Chart.js Engine -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>

<body>



