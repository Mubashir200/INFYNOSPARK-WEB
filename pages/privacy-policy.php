<?php
/**
 * INFYNOSPARK TECHNOLOGIES - Privacy Policy & Data Governance
 */
require_once __DIR__ . '/../includes/config.php';

$page_title = "Privacy Policy — Data Governance & Security Compliance";
$page_description = "INFYNOSPARK TECHNOLOGIES Privacy Policy outlining our data governance, encryption standards, and user privacy protections.";
$current_page = "privacy";

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="main-content">
    <section class="page-header-section" style="padding: 5rem 0 3rem; text-align: center; position: relative;">
        <div class="container">
            <div class="section-badge">Data Protection & Security Compliance</div>
            <h1 class="section-title" style="font-size: clamp(2.2rem, 4vw, 3.5rem);">
                Privacy Policy & <span class="gold-text-gradient">Data Governance</span>
            </h1>
            <p class="section-description" style="max-width: 800px; margin: 1.5rem auto 0; font-size: 1.1rem; line-height: 1.8;">
                INFYNOSPARK TECHNOLOGIES is dedicated to maintaining bank-grade data security, strict privacy controls, and compliance across all software products and services.
            </p>
        </div>
    </section>

    <section class="legal-content-section" style="padding: 2rem 0 6rem;">
        <div class="container">
            <div class="glass-card" style="padding: 3.5rem 3rem; max-width: 960px; margin: 0 auto;">
                
                <h2 style="font-size: 1.6rem; color: var(--color-gold-light); margin-bottom: 1rem;">1. Information Collection & Usage</h2>
                <p style="color: var(--color-text-muted); font-size: 1rem; line-height: 1.7; margin-bottom: 2rem;">
                    INFYNOSPARK TECHNOLOGIES collects corporate information submitted directly via our inquiry forms (such as full name, corporate email address, phone number, and project requirements) solely to respond to business requests and provide technical services.
                </p>

                <h2 style="font-size: 1.6rem; color: var(--color-gold-light); margin-bottom: 1rem;">2. Data Security & Encryption</h2>
                <p style="color: var(--color-text-muted); font-size: 1rem; line-height: 1.7; margin-bottom: 2rem;">
                    All client data transmitted through our web services is protected using TLS/SSL encryption. System databases enforce AES-256 bit encryption at rest. Biometric template hashes stored via our BioInfyno platform are strictly irreversible and non-reconstructible.
                </p>

                <h2 style="font-size: 1.6rem; color: var(--color-gold-light); margin-bottom: 1rem;">3. Third-Party Sharing</h2>
                <p style="color: var(--color-text-muted); font-size: 1rem; line-height: 1.7; margin-bottom: 2rem;">
                    We do NOT sell, rent, lease, or trade personal or corporate client data to third-party marketing companies. Data is shared exclusively with authorized cloud infrastructure partners operating under strict Non-Disclosure Agreements (NDAs).
                </p>

                <h2 style="font-size: 1.6rem; color: var(--color-gold-light); margin-bottom: 1rem;">4. Cookies & Analytics</h2>
                <p style="color: var(--color-text-muted); font-size: 1rem; line-height: 1.7; margin-bottom: 2rem;">
                    Our website utilizes essential session cookies to enable smooth website navigation and security token verification. We use anonymized analytical metrics to optimize page load speeds and user experience.
                </p>

                <h2 style="font-size: 1.6rem; color: var(--color-gold-light); margin-bottom: 1rem;">5. Contact Our Data Protection Officer</h2>
                <p style="color: var(--color-text-muted); font-size: 1rem; line-height: 1.7; margin-bottom: 1.5rem;">
                    For questions regarding our privacy practices, data deletion requests, or compliance audits, please contact our Data Security Compliance Team:
                </p>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <a href="mailto:privacy@infynospark.com" class="btn btn-gold">
                        <span>EMAIL PRIVACY OFFICER</span>
                        <i class="fa-solid fa-envelope"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>
</main>

<?php
include __DIR__ . '/../includes/footer.php';
?>

