<?php
/**
 * INFYNOSPARK TECHNOLOGIES - Complete Services & Solutions Page
 */
require_once __DIR__ . '/../includes/config.php';

$page_title = "Our Services — Enterprise Web, Mobile, AI & IT Solutions";
$page_description = "Explore INFYNOSPARK TECHNOLOGIES capabilities: Web Development, Mobile App Development, Data Science & AI, Business Intelligence, Managed IT Services, and Digital Marketing.";
$current_page = "services";

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="main-content">
    <!-- Services Page Header -->
    <section class="page-header-section" style="padding: 5rem 0 3.5rem; text-align: center; position: relative;">
        <div class="container">
            <div class="section-badge">Enterprise Capabilities</div>
            <h1 class="section-title" style="font-size: clamp(2.4rem, 4.5vw, 3.8rem);">
                Our <span class="gold-text-gradient">Services</span>
            </h1>
            <p class="section-description" style="max-width: 820px; margin: 1.25rem auto 0; font-size: 1.15rem; line-height: 1.8;">
                INFYNOSPARK TECHNOLOGIES offers a wide range of software solutions, ensuring high quality and tailored innovation.
            </p>

            <!-- Small Statistics/Badge Row -->
            <div class="services-header-stats">
                <div class="services-header-stat-item">
                    <span class="services-header-stat-number">100+</span>
                    <span class="services-header-stat-label">Enterprise Projects</span>
                </div>
                <div class="services-header-stat-item">
                    <span class="services-header-stat-number">99.8%</span>
                    <span class="services-header-stat-label">Client Satisfaction</span>
                </div>
                <div class="services-header-stat-item">
                    <span class="services-header-stat-number">24/7</span>
                    <span class="services-header-stat-label">Managed Support</span>
                </div>
                <div class="services-header-stat-item">
                    <span class="services-header-stat-number">10+ Years</span>
                    <span class="services-header-stat-label">Engineering Expertise</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Service 1: Custom Website and Web Application Development (TEXT LEFT -> VISUAL RIGHT) -->
    <section class="service-detail-block" id="web-development">
        <div class="container">
            <div class="service-detail-grid">
                <div class="service-detail-content">
                    <div class="service-detail-icon">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <h2 class="service-detail-title">Custom Website and Web Application Development</h2>
                    <p class="service-detail-desc">
                        Delivering high-performance, responsive websites and enterprise web applications engineered for scalability, security, and exceptional user experience.
                    </p>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 1.5rem;">
                        Our web development services cover the full software lifecycle—from initial architectural blueprinting and database design to frontend interface design, RESTful API integration, and cloud deployment. We specialize in building custom enterprise platforms, customer portals, and high-concurrency web systems tailored to your unique operational workflows.
                    </p>

                    <!-- 3 Metric Cards Underneath -->
                    <div class="service-metrics-grid">
                        <div class="service-metric-card">
                            <div class="service-metric-value">99.9%</div>
                            <div class="service-metric-label">Server Uptime SLA</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">&lt; 100ms</div>
                            <div class="service-metric-label">Average API Latency</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">100%</div>
                            <div class="service-metric-label">OWASP Compliant</div>
                        </div>
                    </div>

                    <a href="<?php echo url('pages/contact.php?service=web-development'); ?>" class="btn btn-gold">
                        <span>Learn More</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-detail-card-preview glass-card" style="padding: 3rem 2.5rem; text-align: center;">
                    <i class="fa-solid fa-laptop-code" style="font-size: 4rem; color: var(--color-gold-primary); margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.4rem; margin-bottom: 1rem; color: var(--color-text-white);">Enterprise Web Architectures</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.6;">
                        Custom-built web portals, administrative dashboards, and SaaS platforms optimized for multi-tenant scalability and sub-second page performance.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Service 2: Native and Cross-Platform Mobile App Development (VISUAL LEFT -> TEXT RIGHT) -->
    <section class="service-detail-block" id="mobile-apps">
        <div class="container">
            <div class="service-detail-grid reverse">
                <div class="service-detail-content">
                    <div class="service-detail-icon">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <h2 class="service-detail-title">Native and Cross-Platform Mobile App Development</h2>
                    <p class="service-detail-desc">
                        Building intuitive, feature-rich iOS and Android mobile applications that connect businesses with users anywhere, anytime.
                    </p>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 1.5rem;">
                        Whether you require high-performance native iOS (Swift) and Android (Kotlin) applications or cost-effective cross-platform solutions (Flutter / React Native), our mobile team crafts fluid interfaces, secure offline storage, real-time push notification pipelines, and biometric hardware authentication.
                    </p>

                    <!-- 3 Metric Cards Underneath -->
                    <div class="service-metrics-grid">
                        <div class="service-metric-card">
                            <div class="service-metric-value">60 FPS</div>
                            <div class="service-metric-label">Fluid Performance</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">Offline-First</div>
                            <div class="service-metric-label">Edge Data Sync</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">iOS &amp; Android</div>
                            <div class="service-metric-label">Native &amp; Hybrid</div>
                        </div>
                    </div>

                    <a href="<?php echo url('pages/contact.php?service=mobile-apps'); ?>" class="btn btn-gold">
                        <span>Learn More</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-detail-card-preview glass-card" style="padding: 3rem 2.5rem; text-align: center;">
                    <i class="fa-solid fa-mobile-retro" style="font-size: 4rem; color: var(--color-gold-primary); margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.4rem; margin-bottom: 1rem; color: var(--color-text-white);">Mobile First Intelligence</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.6;">
                        Delivering seamless touch experiences with sub-second API synchronization, native device feature integration, and enterprise-grade encryption.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Service 3: Data Science Solutions for Business Development (TEXT LEFT -> VISUAL RIGHT) -->
    <section class="service-detail-block" id="data-science">
        <div class="container">
            <div class="service-detail-grid">
                <div class="service-detail-content">
                    <div class="service-detail-icon">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                    <h2 class="service-detail-title">Data Science Solutions for Business Development</h2>
                    <p class="service-detail-desc">
                        Transforming complex data streams into actionable business intelligence, predictive algorithms, and automated machine learning pipelines.
                    </p>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 1.5rem;">
                        Leverage advanced statistical modeling, neural networks, and automated data processing to gain deep operational insights. We engineer custom artificial intelligence models that forecast market demand, detect system anomalies in real-time, and optimize resource allocation across your organization.
                    </p>

                    <!-- 3 Metric Cards Underneath -->
                    <div class="service-metrics-grid">
                        <div class="service-metric-card">
                            <div class="service-metric-value">95%+</div>
                            <div class="service-metric-label">Model Accuracy</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">10x</div>
                            <div class="service-metric-label">Faster Analytics</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">Real-Time</div>
                            <div class="service-metric-label">AI Anomaly Alert</div>
                        </div>
                    </div>

                    <a href="<?php echo url('pages/contact.php?service=data-science'); ?>" class="btn btn-gold">
                        <span>Learn More</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-detail-card-preview glass-card" style="padding: 3rem 2.5rem; text-align: center;">
                    <i class="fa-solid fa-microchip" style="font-size: 4rem; color: var(--color-gold-primary); margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.4rem; margin-bottom: 1rem; color: var(--color-text-white);">Predictive AI Ecosystems</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.6;">
                        Harness enterprise machine learning pipelines to automate complex decision-making processes and unlock hidden value from big data assets.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Service 4: Business Intelligence (BI) Software Development (VISUAL LEFT -> TEXT RIGHT) -->
    <section class="service-detail-block" id="business-intelligence">
        <div class="container">
            <div class="service-detail-grid reverse">
                <div class="service-detail-content">
                    <div class="service-detail-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h2 class="service-detail-title">Business Intelligence (BI) Software Development</h2>
                    <p class="service-detail-desc">
                        Empowering decision-makers with interactive dashboards, real-time analytics, and automated reporting systems.
                    </p>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 1.5rem;">
                        Connect multi-departmental ERPs, CRMs, and financial databases into unified, interactive executive dashboards. Our BI solutions automate ETL (Extract, Transform, Load) pipelines to give management instant clarity on key performance indicators (KPIs) and operational metrics.
                    </p>

                    <!-- 3 Metric Cards Underneath -->
                    <div class="service-metrics-grid">
                        <div class="service-metric-card">
                            <div class="service-metric-value">360°</div>
                            <div class="service-metric-label">KPI Visibility</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">Real-Time</div>
                            <div class="service-metric-label">ETL Pipelines</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">100%</div>
                            <div class="service-metric-label">Role Access Control</div>
                        </div>
                    </div>

                    <a href="<?php echo url('pages/contact.php?service=business-intelligence'); ?>" class="btn btn-gold">
                        <span>Learn More</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-detail-card-preview glass-card" style="padding: 3rem 2.5rem; text-align: center;">
                    <i class="fa-solid fa-chart-pie" style="font-size: 4rem; color: var(--color-gold-primary); margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.4rem; margin-bottom: 1rem; color: var(--color-text-white);">Executive Analytics Hub</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.6;">
                        Centralized data warehousing and customized analytics dashboards engineered to provide instant executive visibility and automated report delivery.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Service 5: Managed IT Services (TEXT LEFT -> VISUAL RIGHT) -->
    <section class="service-detail-block" id="managed-it">
        <div class="container">
            <div class="service-detail-grid">
                <div class="service-detail-content">
                    <div class="service-detail-icon">
                        <i class="fa-solid fa-server"></i>
                    </div>
                    <h2 class="service-detail-title">Managed IT Services</h2>
                    <p class="service-detail-desc">
                        Proactive cloud infrastructure governance, 24/7 server monitoring, automated backups, and bulletproof cybersecurity defense.
                    </p>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 1.5rem;">
                        Ensure uninterrupted business continuity with our 24/7 SLA-backed managed IT services. We manage AWS, Azure, and private cloud server clusters, enforce strict zero-trust security policies, conduct regular penetration testing, and maintain redundant automated disaster recovery systems.
                    </p>

                    <!-- 3 Metric Cards Underneath -->
                    <div class="service-metrics-grid">
                        <div class="service-metric-card">
                            <div class="service-metric-value">24/7/365</div>
                            <div class="service-metric-label">NOC Active Support</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">99.99%</div>
                            <div class="service-metric-label">Guaranteed Cloud SLA</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">AES-256</div>
                            <div class="service-metric-label">Encrypted Backups</div>
                        </div>
                    </div>

                    <a href="<?php echo url('pages/contact.php?service=managed-it'); ?>" class="btn btn-gold">
                        <span>Learn More</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-detail-card-preview glass-card" style="padding: 3rem 2.5rem; text-align: center;">
                    <i class="fa-solid fa-shield-virus" style="font-size: 4rem; color: var(--color-gold-primary); margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.4rem; margin-bottom: 1rem; color: var(--color-text-white);">Cloud Infrastructure Governance</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.6;">
                        End-to-end server administration, automated security patching, and disaster recovery redundancy guaranteeing non-stop enterprise availability.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Service 6: Digital Marketing Services (VISUAL LEFT -> TEXT RIGHT) -->
    <section class="service-detail-block" id="digital-marketing">
        <div class="container">
            <div class="service-detail-grid reverse">
                <div class="service-detail-content">
                    <div class="service-detail-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <h2 class="service-detail-title">Digital Marketing Services</h2>
                    <p class="service-detail-desc">
                        Accelerating enterprise brand growth through data-driven technical SEO, performance advertising, and conversion rate optimization (CRO).
                    </p>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 1.5rem;">
                        Combine technical search engine optimization with high-intent digital advertising campaigns to maximize your online visibility. We design conversion-focused landing pages, execute comprehensive multi-channel campaigns, and provide detailed attribution modeling to ensure maximum return on ad spend (ROAS).
                    </p>

                    <!-- 3 Metric Cards Underneath -->
                    <div class="service-metrics-grid">
                        <div class="service-metric-card">
                            <div class="service-metric-value">300%+</div>
                            <div class="service-metric-label">ROAS Acceleration</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">Top #1</div>
                            <div class="service-metric-label">SEO Ranking Focus</div>
                        </div>
                        <div class="service-metric-card">
                            <div class="service-metric-value">+45%</div>
                            <div class="service-metric-label">CRO Conversion Boost</div>
                        </div>
                    </div>

                    <a href="<?php echo url('pages/contact.php?service=digital-marketing'); ?>" class="btn btn-gold">
                        <span>Learn More</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-detail-card-preview glass-card" style="padding: 3rem 2.5rem; text-align: center;">
                    <i class="fa-solid fa-rocket" style="font-size: 4rem; color: var(--color-gold-primary); margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.4rem; margin-bottom: 1rem; color: var(--color-text-white);">Data-Driven Growth Engine</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.6;">
                        Targeted performance marketing, technical SEO audits, and conversion funnel optimization engineered to acquire qualified high-value business leads.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- IT Services Across Major Indian Cities Section -->
    <section class="city-services-section" id="city-services">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Pan-India Presence</div>
                <h2 class="section-title">IT Services Across <span class="gold-text-gradient">Major Indian Cities</span></h2>
                <p class="section-description">
                    Delivering web development, mobile apps, data science, and digital marketing solutions to businesses across India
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

            <div class="city-footer-box" style="text-align: center; margin-top: 3rem;">
                <p class="city-specializing-text" style="color: var(--color-text-muted); font-size: 1.05rem; margin-bottom: 1.5rem;">
                    Also specializing in Mumbai, Bangalore, Hyderabad, Pune, Chennai, Ahmedabad, and 200+ cities.
                </p>
                <a href="<?php echo url('pages/contact.php'); ?>" class="btn btn-outline-gold">
                    <span>View All Cities</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="bottom-cta-section" style="padding: 5rem 0; text-align: center;">
        <div class="container">
            <div class="glass-card" style="padding: 4rem 2rem; max-width: 900px; margin: 0 auto; border-color: var(--color-gold-border-light);">
                <h2 style="font-size: 2.2rem; margin-bottom: 1rem; font-family: var(--font-heading);">Ready to Transform Your Business?</h2>
                <p style="color: var(--color-text-muted); font-size: 1.05rem; max-width: 650px; margin: 0 auto 2rem; line-height: 1.7;">
                    Let's discuss how our services can help you achieve your business goals. Contact us today for a consultation.
                </p>
                <a href="<?php echo url('pages/contact.php'); ?>" class="btn btn-gold">
                    <span>Contact Us</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
</main>

<?php
include __DIR__ . '/../includes/footer.php';
?>
