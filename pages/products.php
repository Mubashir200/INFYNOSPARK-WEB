<?php
/**
 * INFYNOSPARK TECHNOLOGIES - Enterprise Products Suite
 */
require_once __DIR__ . '/../includes/config.php';

$page_title = "Enterprise Products — Software & Hardware Solutions";
$page_description = "Explore software products and solutions engineered by INFYNOSPARK TECHNOLOGIES including BioInfyno, InfynoAnalytics, and CloudShield.";
$current_page = "products";

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="main-content">
    <section class="page-header-section" style="padding: 5rem 0 3rem; text-align: center; position: relative;">
        <div class="container">
            <div class="section-badge">Software & Hardware Suite</div>
            <h1 class="section-title" style="font-size: clamp(2.2rem, 4vw, 3.5rem);">
                Enterprise <span class="gold-text-gradient">Product Ecosystem</span>
            </h1>
            <p class="section-description" style="max-width: 800px; margin: 1.5rem auto 0; font-size: 1.1rem; line-height: 1.8;">
                Proprietary software suites and biometric security hardware engineered by INFYNOSPARK TECHNOLOGIES to streamline organizational intelligence and access control.
            </p>
        </div>
    </section>

    <!-- Flagship Product: BioInfyno -->
    <section class="BioInfyno-feature-section" style="padding: 3rem 0 5rem;">
        <div class="container">
            <div class="glass-card" style="padding: 3.5rem 3rem; border-color: var(--color-gold-border-light);">
                <div class="BioInfyno-grid">
                    <div>
                        <div class="section-badge">Flagship Product</div>
                        <h2 style="font-size: 2.4rem; margin: 0.75rem 0 1rem;">
                            BioInfyno — <span class="gold-text-gradient">Biometric Access Intelligence</span>
                        </h2>
                        <p style="color: var(--color-text-muted); font-size: 1.05rem; line-height: 1.7; margin-bottom: 1.75rem;">
                            Our core biometric verification platform delivering sub-second 3D facial liveness detection, encrypted fingerprint template matching, and automated workforce shift tracking.
                        </p>
                        <div class="BioInfyno-actions">
                            <a href="<?php echo url('pages/BioInfyno.php'); ?>" class="btn btn-gold">
                                <span>EXPLORE BioInfyno</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="<?php echo url('pages/contact.php?product=BioInfyno'); ?>" class="btn btn-outline-gold">
                                <span>REQUEST DEMO</span>
                                <i class="fa-solid fa-paper-plane"></i>
                            </a>
                        </div>
                    </div>
                    <div style="text-align: center; display: flex; align-items: center; justify-content: center; background: rgba(212, 175, 55, 0.05); border: 1px solid var(--color-gold-border); border-radius: var(--radius-md); padding: 3rem;">
                        <i class="fa-solid fa-fingerprint" style="font-size: 6rem; color: var(--color-gold-primary);"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional Enterprise Products -->
    <section class="products-grid-section" style="padding: 2rem 0 6rem;">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Upcoming Ecosystem Products</div>
                <h2 class="section-title">Specialized Enterprise <span class="gold-text-gradient">Software Platforms</span></h2>
            </div>

            <div class="why-grid">
                <!-- InfynoAnalytics AI -->
                <div class="why-card glass-card">
                    <div class="why-icon"><i class="fa-solid fa-chart-diagram"></i></div>
                    <h3 class="service-title">InfynoAnalytics AI</h3>
                    <p class="service-description">
                        Predictive machine learning pipeline server that automatically transforms disparate corporate SQL/NoSQL databases into real-time executive dashboard feeds.
                    </p>
                    <a href="<?php echo url('pages/contact.php?product=infyno-analytics'); ?>" class="service-card-link" style="margin-top: 1rem;">
                        <span>Inquire About Early Access</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>

                <!-- CloudShield IT Governance -->
                <div class="why-card glass-card">
                    <div class="why-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3 class="service-title">CloudShield Governance</h3>
                    <p class="service-description">
                        Automated multi-tenant cloud compliance auditor ensuring SOC2, ISO 27001, and HIPAA encryption policies across AWS, Azure, and private cloud clusters.
                    </p>
                    <a href="<?php echo url('pages/contact.php?product=cloudshield'); ?>" class="service-card-link" style="margin-top: 1rem;">
                        <span>Inquire About Early Access</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>

                <!-- DataFlow ETL Engine -->
                <div class="why-card glass-card">
                    <div class="why-icon"><i class="fa-solid fa-network-wired"></i></div>
                    <h3 class="service-title">DataFlow Pipeline Engine</h3>
                    <p class="service-description">
                        High-speed event stream processing suite designed to clean, normalize, and ingest terabytes of IoT and transactional data without latency spikes.
                    </p>
                    <a href="<?php echo url('pages/contact.php?product=dataflow'); ?>" class="service-card-link" style="margin-top: 1rem;">
                        <span>Inquire About Early Access</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
include __DIR__ . '/../includes/footer.php';
?>

