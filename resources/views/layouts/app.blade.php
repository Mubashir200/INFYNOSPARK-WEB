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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Title & SEO Meta Tags -->
    <title>@yield('title', config('company.name') . ' — Enterprise Technology & AI Solutions')</title>
    <meta name="description" content="@yield('description', 'INFYNOSPARK TECHNOLOGIES delivers enterprise-grade web platforms, scalable mobile applications, AI-driven data intelligence, and managed IT solutions.')">
    <meta name="keywords" content="INFYNOSPARK, Enterprise Software, Web Development, Mobile Apps, AI Data Science, Business Intelligence, Managed IT Services, BioInfyno">
    <meta name="author" content="{{ config('company.name') }}">
    
    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="@yield('title', config('company.name'))">
    <meta property="og:description" content="Empowering Businesses With Intelligent Technology. Enterprise web, mobile, AI, and IT solutions.">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
    <meta property="og:type" content="website">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Core Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
</head>
<body>
    @include('components.navbar')

    @yield('content')

    @include('components.footer')

    <!-- Custom Navigation & Main JS scripts -->
    <script src="{{ asset('assets/js/navigation.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
