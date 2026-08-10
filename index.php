<?php
/**
 * INFYNOSPARK TECHNOLOGIES - Master Index Page
 */
require_once __DIR__ . '/includes/config.php';

$page_title = "Home — Enterprise Technology & AI Solutions";
$page_description = "INFYNOSPARK TECHNOLOGIES builds enterprise-grade web platforms, scalable mobile applications, AI-driven data intelligence, and robust managed IT solutions.";
$current_page = "home";

include __DIR__ . '/includes/header.php';
?>

<!-- Full-Screen Loading Intro Overlay (First Load Only) -->
<script>
    if (sessionStorage.getItem('infynospark_intro_seen') === 'true') {
        document.write('<style>#loading-screen { display: none !important; }</style>');
    }
</script>
<div class="loading-screen" id="loading-screen" aria-hidden="true">
    <video id="loading-video" autoplay muted playsinline class="loading-video">
        <source src="<?php echo asset('videos/loading.mp4'); ?>" type="video/mp4">
    </video>
</div>


<?php
include __DIR__ . '/includes/navbar.php';
?>

<main class="main-content">
    <!-- Homepage Hero Section -->
    <section class="hero-section" id="hero">
        <!-- Background Atmosphere & Grid Pattern -->
        <div class="hero-bg-glow"></div>
        <div class="hero-grid-pattern"></div>

        <div class="container">
            <div class="hero-content-wrapper">
                <!-- Badge -->
                <div class="hero-badge">
                    <i class="fa-solid fa-sparkles"></i>
                    <span>INFYNOSPARK TECHNOLOGIES</span>
                </div>

                <!-- Headline -->
                <h1 class="hero-headline">
                    <span class="headline-white">Empowering Businesses</span>
                    <span class="headline-gold">With Intelligent Technology</span>
                </h1>

                <!-- Description -->
                <p class="hero-description">
                    We build enterprise-grade web platforms, scalable mobile applications, AI-driven data intelligence, and robust managed IT solutions engineered for long-term growth and digital acceleration.
                </p>

                <!-- Action Buttons -->
                <div class="hero-actions">
                    <a href="<?php echo url('pages/services.php'); ?>" class="btn btn-gold">
                        <span>CHECK OUR SERVICES</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="<?php echo url('pages/contact.php'); ?>" class="btn btn-outline-gold">
                        <span>CONTACT US</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </a>
                </div>

                <!-- Statistics Grid -->
                <div class="stats-container">
                    <div class="stats-grid">
                        <div class="stat-card glass-card">
                            <div class="stat-number">5+</div>
                            <div class="stat-label">Years Of Experience</div>
                        </div>
                        <div class="stat-card glass-card">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Clients</div>
                        </div>
                        <div class="stat-card glass-card">
                            <div class="stat-number">150+</div>
                            <div class="stat-label">Projects</div>
                        </div>
                        <div class="stat-card glass-card">
                            <div class="stat-number">99.9%</div>
                            <div class="stat-label">Service Reliability</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Enterprise Capabilities</div>
                <h2 class="section-title">High-Performance <span class="gold-text-gradient">Services & Solutions</span></h2>
                <p class="section-description">
                    Custom software engineering, cloud infrastructure, and AI automation built to drive enterprise efficiency.
                </p>
            </div>

            <div class="services-grid">
                <!-- 1. Web Development -->
                <div class="service-card glass-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <h3 class="service-title">Web Development</h3>
                    <p class="service-description">
                        Custom enterprise web platforms, scalable web applications, and robust API integrations designed for maximum speed and security.
                    </p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-check"></i> Custom Web Architectures</li>
                        <li><i class="fa-solid fa-check"></i> High-Speed Performance</li>
                        <li><i class="fa-solid fa-check"></i> Enterprise Security Standards</li>
                    </ul>
                    <a href="<?php echo url('pages/services.php#web-development'); ?>" class="service-card-link">
                        <span>Learn More</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>

                <!-- 2. Mobile App Development -->
                <div class="service-card glass-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <h3 class="service-title">Mobile App Development</h3>
                    <p class="service-description">
                        Native iOS & Android mobile solutions delivering seamless user experiences, offline capability, and real-time backend synchronization.
                    </p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-check"></i> iOS & Android Ecosystems</li>
                        <li><i class="fa-solid fa-check"></i> Offline-First Architecture</li>
                        <li><i class="fa-solid fa-check"></i> Intuitive Mobile UI/UX</li>
                    </ul>
                    <a href="<?php echo url('pages/services.php#mobile-apps'); ?>" class="service-card-link">
                        <span>Learn More</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>

                <!-- 3. Data Science & AI -->
                <div class="service-card glass-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                    <h3 class="service-title">Data Science & AI</h3>
                    <p class="service-description">
                        AI-driven data intelligence, predictive machine learning models, custom neural networks, and process automation solutions.
                    </p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-check"></i> Predictive Machine Learning</li>
                        <li><i class="fa-solid fa-check"></i> Neural Network Pipelines</li>
                        <li><i class="fa-solid fa-check"></i> Automated Decision Systems</li>
                    </ul>
                    <a href="<?php echo url('pages/services.php#data-ai'); ?>" class="service-card-link">
                        <span>Learn More</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>

                <!-- 4. Business Intelligence -->
                <div class="service-card glass-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3 class="service-title">Business Intelligence</h3>
                    <p class="service-description">
                        Interactive executive dashboards, real-time analytics pipelines, and centralized data governance for data-driven decisions.
                    </p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-check"></i> Real-Time Executive Dashboards</li>
                        <li><i class="fa-solid fa-check"></i> ETL & Warehouse Integration</li>
                        <li><i class="fa-solid fa-check"></i> Automated Enterprise Reporting</li>
                    </ul>
                    <a href="<?php echo url('pages/services.php#bi'); ?>" class="service-card-link">
                        <span>Learn More</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>

                <!-- 5. Managed IT Services -->
                <div class="service-card glass-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-server"></i>
                    </div>
                    <h3 class="service-title">Managed IT Services</h3>
                    <p class="service-description">
                        End-to-end cloud infrastructure deployment, 24/7 proactive monitoring, server maintenance, and multi-layered cybersecurity defense.
                    </p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-check"></i> 24/7 Cloud & Server Support</li>
                        <li><i class="fa-solid fa-check"></i> Automated Backup Systems</li>
                        <li><i class="fa-solid fa-check"></i> Cyber Threat Prevention</li>
                    </ul>
                    <a href="<?php echo url('pages/services.php#managed-it'); ?>" class="service-card-link">
                        <span>Learn More</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>

                <!-- 6. Digital Marketing -->
                <div class="service-card glass-card">
                    <div class="service-icon-box">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <h3 class="service-title">Digital Marketing</h3>
                    <p class="service-description">
                        Strategic search engine optimization, targeted performance advertising, and conversion rate optimization engineered to drive ROI.
                    </p>
                    <ul class="service-features-list">
                        <li><i class="fa-solid fa-check"></i> High-Intent SEO Strategy</li>
                        <li><i class="fa-solid fa-check"></i> Performance Advertising</li>
                        <li><i class="fa-solid fa-check"></i> Conversion Optimization</li>
                    </ul>
                    <a href="<?php echo url('pages/services.php#digital-marketing'); ?>" class="service-card-link">
                        <span>Learn More</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <!-- Learn More CTA -->
            <div class="services-cta-wrapper">
                <a href="<?php echo url('pages/services.php'); ?>" class="btn btn-gold">
                    <span>EXPLORE ALL SERVICES</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 1. Company Business Plans Section -->
    <section class="business-plans-section" id="business-plans">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Strategic Roadmap</div>
                <h2 class="section-title">Company Business <span class="gold-text-gradient">Plans</span></h2>
                <p class="section-description">
                    A comprehensive approach to delivering cutting-edge software solutions.
                </p>
            </div>

            <div class="business-plans-grid">
                <!-- Plan 1 -->
                <div class="business-plan-card glass-card">
                    <div class="plan-card-header">
                        <div class="plan-number">1</div>
                        <h3 class="plan-title">Executive Summary</h3>
                    </div>
                    <p class="plan-desc">
                        INFYNOSPARK Technologies specializes in creating custom software solutions, including web development, mobile apps, desktop applications, and data science services.
                    </p>
                    <ul class="plan-checklist">
                        <li><i class="fa-solid fa-check"></i> <span><strong>Mission:</strong> Empower businesses with innovative and scalable technology solutions.</span></li>
                        <li><i class="fa-solid fa-check"></i> <span><strong>Focus:</strong> Drive growth and efficiency through custom development.</span></li>
                        <li><i class="fa-solid fa-check"></i> <span><strong>Goal:</strong> Expand market presence while maintaining high client satisfaction.</span></li>
                    </ul>
                </div>

                <!-- Plan 2 -->
                <div class="business-plan-card glass-card">
                    <div class="plan-card-header">
                        <div class="plan-number">2</div>
                        <h3 class="plan-title">Products and Services</h3>
                    </div>
                    <p class="plan-desc">
                        Comprehensive software development services across multiple platforms and emerging enterprise technologies.
                    </p>
                    <ul class="plan-checklist">
                        <li><i class="fa-solid fa-check"></i> <span><strong>Web Applications:</strong> CRM, ERP, & E-commerce solutions.</span></li>
                        <li><i class="fa-solid fa-check"></i> <span><strong>Mobile Apps:</strong> Native (Android/iOS) and cross-platform ecosystems.</span></li>
                        <li><i class="fa-solid fa-check"></i> <span><strong>Data Science:</strong> Analytics, ML models, & predictive insights.</span></li>
                    </ul>
                </div>

                <!-- Plan 3 -->
                <div class="business-plan-card glass-card">
                    <div class="plan-card-header">
                        <div class="plan-number">3</div>
                        <h3 class="plan-title">Development Process</h3>
                    </div>
                    <p class="plan-desc">
                        Agile methodology driving iterative development with continuous integration and quality assurance.
                    </p>
                    <ul class="plan-checklist">
                        <li><i class="fa-solid fa-check"></i> <span>Sprint-based development cycles.</span></li>
                        <li><i class="fa-solid fa-check"></i> <span>Regular client feedback integration.</span></li>
                        <li><i class="fa-solid fa-check"></i> <span>Comprehensive automated testing protocols.</span></li>
                    </ul>
                </div>

                <!-- Plan 4 -->
                <div class="business-plan-card glass-card">
                    <div class="plan-card-header">
                        <div class="plan-number">4</div>
                        <h3 class="plan-title">Infrastructure</h3>
                    </div>
                    <p class="plan-desc">
                        Cloud-based development environment with secure data management and high-availability architecture.
                    </p>
                    <ul class="plan-checklist">
                        <li><i class="fa-solid fa-check"></i> <span>Scalable cloud infrastructure & auto-scaling.</span></li>
                        <li><i class="fa-solid fa-check"></i> <span>Enterprise-grade security protocols.</span></li>
                        <li><i class="fa-solid fa-check"></i> <span>Continuous 24/7 monitoring and optimization.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. IT Services Across Major Indian Cities Section -->
    <section class="city-services-section" id="city-services">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Pan-India Presence</div>
                <h2 class="section-title">IT Services Across <span class="gold-text-gradient">Major Indian Cities</span></h2>
                <p class="section-description">
                    Delivering web development, mobile apps, data science, and digital marketing solutions to businesses across India.
                </p>
            </div>

            <div class="city-services-grid">
                <!-- City 1 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Mumbai</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>

                <!-- City 2 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Delhi</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>

                <!-- City 3 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Bangalore</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>

                <!-- City 4 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Hyderabad</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>

                <!-- City 5 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Chennai</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>

                <!-- City 6 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Kolkata</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>

                <!-- City 7 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Pune</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>

                <!-- City 8 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Ahmedabad</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>

                <!-- City 9 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Jaipur</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>

                <!-- City 10 -->
                <div class="city-card glass-card">
                    <h3 class="city-name">Chandigarh</h3>
                    <ul class="city-services-list">
                        <li>Web Development</li>
                        <li>Mobile App Development</li>
                        <li>Data Science</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Our Flagship Product (BioSecure ERP Showcase) -->
    <section class="biosecure-flagship-section" id="biosecure-preview">
        <div class="container">
            <div class="flagship-wrapper glass-card">
                <div class="flagship-header">
                    <div class="section-badge"><i class="fa-solid fa-shield-halved"></i> Our Flagship Product</div>
                    <h2 class="flagship-title">
                        BioSecure — <span class="gold-text-gradient">World's First Self-Claiming Biometric ERP</span>
                    </h2>
                    <p class="flagship-description">
                        AI-powered attendance, payroll, and operations for gyms, offices, schools, retail, factories, hospitals, coaching institutes, and colleges — powered by our in-house manufactured BioSecure Fingerprint Device. Rs 9,500 one-time + subscription. 100% Made in India.
                    </p>
                </div>

                <!-- 4 Metrics Row -->
                <div class="flagship-metrics-grid">
                    <div class="flagship-metric-item">
                        <div class="metric-icon"><i class="fa-solid fa-fingerprint"></i></div>
                        <div class="metric-value">10M+</div>
                        <div class="metric-label">Authentications</div>
                    </div>
                    <div class="flagship-metric-item">
                        <div class="metric-icon"><i class="fa-solid fa-shield-check"></i></div>
                        <div class="metric-value">99.97%</div>
                        <div class="metric-label">Uptime SLA</div>
                    </div>
                    <div class="flagship-metric-item">
                        <div class="metric-icon"><i class="fa-solid fa-server"></i></div>
                        <div class="metric-value">1000+</div>
                        <div class="metric-label">Devices Deployed</div>
                    </div>
                    <div class="flagship-metric-item">
                        <div class="metric-icon"><i class="fa-solid fa-bolt"></i></div>
                        <div class="metric-value">0</div>
                        <div class="metric-label">Data Breaches</div>
                    </div>
                </div>

                <!-- 8 Industry Category Cards Grid -->
                <div class="flagship-categories-grid">
                    <div class="category-card glass-card">
                        <i class="fa-solid fa-school"></i>
                        <span>School ERP</span>
                    </div>
                    <div class="category-card glass-card">
                        <i class="fa-solid fa-store"></i>
                        <span>Retail Workforce</span>
                    </div>
                    <div class="category-card glass-card">
                        <i class="fa-solid fa-dumbbell"></i>
                        <span>Gym Management</span>
                    </div>
                    <div class="category-card glass-card">
                        <i class="fa-solid fa-building"></i>
                        <span>Office ERP</span>
                    </div>
                    <div class="category-card glass-card">
                        <i class="fa-solid fa-industry"></i>
                        <span>Factory ERP</span>
                    </div>
                    <div class="category-card glass-card">
                        <i class="fa-solid fa-hospital"></i>
                        <span>Hospital ERP</span>
                    </div>
                    <div class="category-card glass-card">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Coaching ERP</span>
                    </div>
                    <div class="category-card glass-card">
                        <i class="fa-solid fa-university"></i>
                        <span>College ERP</span>
                    </div>
                </div>

                <!-- Flagship CTA -->
                <div class="flagship-cta-wrapper">
                    <a href="<?php echo url('pages/biosecure.php'); ?>" class="btn btn-gold btn-pill">
                        <span>EXPLORE BIOSECURE ECOSYSTEM</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Market Trends in Development Section -->
    <section class="market-trends-section" id="market-trends">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Industry Insights</div>
                <h2 class="section-title">Market Trends in <span class="gold-text-gradient">Development</span></h2>
                <p class="section-description">
                    Analysis of industry trends showing the dominance of mobile, and the explosive rise of AI-driven development in 2026.
                </p>
            </div>

            <!-- Top Row: 2 Interactive Chart Cards powered by Chart.js -->
            <div class="trends-charts-grid">
                <!-- Left Line Chart Card -->
                <div class="chart-card glass-card">
                    <h3 class="chart-title">Development Trends Over Time</h3>
                    <div class="chart-canvas-wrapper">
                        <canvas id="lineChartCanvas"></canvas>
                    </div>
                    <div class="chart-legend">
                        <span class="legend-item"><i class="legend-color" style="background:#60A5FA;"></i> Web Development</span>
                        <span class="legend-item"><i class="legend-color" style="background:#F43F5E;"></i> Mobile Applications</span>
                        <span class="legend-item"><i class="legend-color" style="background:#10B981;"></i> Desktop Applications</span>
                        <span class="legend-item"><i class="legend-color" style="background:#D4AF37;"></i> Data Science & AI</span>
                    </div>
                </div>

                <!-- Right Doughnut Chart Card -->
                <div class="chart-card glass-card">
                    <h3 class="chart-title">Current Market Distribution (2026)</h3>
                    <div class="chart-canvas-wrapper doughnut-wrapper">
                        <canvas id="doughnutChartCanvas"></canvas>
                    </div>
                    <div class="chart-legend pie-legend">
                        <span class="legend-item"><i class="legend-color" style="background:#60A5FA;"></i> Web Development <strong>32%</strong></span>
                        <span class="legend-item"><i class="legend-color" style="background:#F43F5E;"></i> Mobile Applications <strong>64%</strong></span>
                        <span class="legend-item"><i class="legend-color" style="background:#10B981;"></i> Desktop Applications <strong>4%</strong></span>
                        <span class="legend-item"><i class="legend-color" style="background:#F59E0B;"></i> Data Science & AI <strong>28%</strong></span>
                    </div>
                </div>
            </div>


            <!-- Bottom Row: 4 Information Cards -->
            <div class="trends-info-grid">
                <div class="trend-info-card glass-card">
                    <div class="trend-info-header">
                        <h4 class="trend-info-title">Web Development</h4>
                        <span class="trend-badge badge-stabilizing">Stabilizing</span>
                    </div>
                    <p class="trend-info-desc">
                        Market reached $50.3B in 2026 with AI tools boosting developer productivity by 35%. Mobile-first and PWA adoption are now mandatory, not optional.
                    </p>
                </div>

                <div class="trend-info-card glass-card">
                    <div class="trend-info-header">
                        <h4 class="trend-info-title">Mobile Applications</h4>
                        <span class="trend-badge badge-dominant">Dominant</span>
                    </div>
                    <p class="trend-info-desc">
                        Mobile drives 64% of global web traffic in 2026. Flutter and React Native lead cross-platform development while Kotlin Multiplatform gains momentum.
                    </p>
                </div>

                <div class="trend-info-card glass-card">
                    <div class="trend-info-header">
                        <h4 class="trend-info-title">Desktop Applications</h4>
                        <span class="trend-badge badge-declining">Declining</span>
                    </div>
                    <p class="trend-info-desc">
                        Shrinking to &lt;5% as cloud-first and SaaS solutions replace traditional desktop apps. Electron-based apps remain a niche exception.
                    </p>
                </div>

                <div class="trend-info-card glass-card">
                    <div class="trend-info-header">
                        <h4 class="trend-info-title">Data Science & AI</h4>
                        <span class="trend-badge badge-explosive">Explosive Growth</span>
                    </div>
                    <p class="trend-info-desc">
                        AI investments hit $200B in 2026. 85% of developers now use or plan to use AI tools. Python maintains dominance as the primary language, driven by AI/ML demand.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Engineering Approach Timeline Section -->
    <section class="approach-section" id="approach">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Engineering Methodology</div>
                <h2 class="section-title">Our <span class="gold-text-gradient">Engineering Approach</span></h2>
                <p class="section-description">
                    A structured 5-step methodology delivering predictable, high-impact enterprise technology solutions.
                </p>
            </div>

            <div class="timeline-wrapper">
                <div class="timeline-line"></div>

                <!-- Step 1 -->
                <div class="timeline-item left">
                    <div class="timeline-number">1</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 01</span>
                        <h3 class="timeline-card-title">Understand & Analyze</h3>
                        <p class="timeline-card-desc">
                            We perform technical audits, discover organizational pain points, and define precise architectural requirements.
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="timeline-item right">
                    <div class="timeline-number">2</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 02</span>
                        <h3 class="timeline-card-title">Innovate & Design</h3>
                        <p class="timeline-card-desc">
                            Our team blueprints scalable database schemas, microservice APIs, and intuitive user experiences tailored for enterprise users.
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="timeline-item left">
                    <div class="timeline-number">3</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 03</span>
                        <h3 class="timeline-card-title">Develop & Test</h3>
                        <p class="timeline-card-desc">
                            We build robust, high-performance software utilizing clean coding patterns, continuous automated integration, and strict security audits.
                        </p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="timeline-item right">
                    <div class="timeline-number">4</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 04</span>
                        <h3 class="timeline-card-title">Deploy & Optimize</h3>
                        <p class="timeline-card-desc">
                            Seamless deployment to cloud infrastructure with load balancing, caching layers, and zero-downtime release pipelines.
                        </p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="timeline-item left">
                    <div class="timeline-number">5</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 05</span>
                        <h3 class="timeline-card-title">Support & Scale</h3>
                        <p class="timeline-card-desc">
                            24/7 SLA-backed system monitoring, security patch management, and continuous feature expansion as your business scales.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose INFYNOSPARK Section -->
    <section class="why-section" id="why-us">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Why INFYNOSPARK</div>
                <h2 class="section-title">Architecting <span class="gold-text-gradient">Digital Dominance</span></h2>
                <p class="section-description">
                    We combine engineering rigor with state-of-the-art technological capabilities to deliver measurable enterprise value.
                </p>
            </div>

            <div class="why-grid">
                <div class="why-card glass-card">
                    <div class="why-icon">
                        <i class="fa-solid fa-cubes-stacked"></i>
                    </div>
                    <h3 class="service-title">Enterprise Architecture</h3>
                    <p class="service-description">
                        Modular, clean codebases designed to handle high concurrency, multi-tenant loads, and long-term organizational expansion.
                    </p>
                </div>

                <div class="why-card glass-card">
                    <div class="why-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h3 class="service-title">Data Privacy & Security</h3>
                    <p class="service-description">
                        Bank-grade encryption, zero-trust protocols, and compliance frameworks safeguarding your sensitive data assets.
                    </p>
                </div>

                <div class="why-card glass-card">
                    <div class="why-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <h3 class="service-title">24/7 Managed Uptime</h3>
                    <p class="service-description">
                        Proactive infrastructure management and dedicated engineers guaranteeing continuous service availability.
                    </p>
                </div>
            </div>
    </section>
</main>


<?php
include __DIR__ . '/includes/footer.php';
?>
