<?php
/**
 * INFYNOSPARK TECHNOLOGIES - BioInfyno Flagship Product Page
 */
require_once __DIR__ . '/../includes/config.php';

$page_title = "BioInfyno — World's First Self-Claiming Biometric ERP Ecosystem";
$page_description = "BioInfyno by INFYNOSPARK TECHNOLOGIES delivers encrypted biometric authentication, automated workforce attendance, and real-time self-claiming ERP software.";
$current_page = "BioInfyno";

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="main-content">
    <!-- 1. BioInfyno HERO SECTION -->
    <section class="page-header-section" style="padding: 5rem 0 3.5rem; text-align: center; position: relative; background: radial-gradient(circle at 50% 20%, rgba(212, 175, 55, 0.1) 0%, transparent 75%);">
        <div class="container">
            <div class="section-badge">
                <i class="fa-solid fa-shield-halved"></i> WORLD'S FIRST SELF-CLAIMING BIOMETRIC ERP ECOSYSTEM
            </div>
            <h1 class="section-title" style="font-size: clamp(2.5rem, 5vw, 4.2rem); margin-top: 0.5rem;">
                BioInfyno
            </h1>
            <p class="gold-text-gradient" style="font-family: var(--font-heading); font-size: clamp(1.2rem, 2.5vw, 1.8rem); font-weight: 700; margin-bottom: 1.25rem;">
                World's First Self-Claiming Biometric ERP Ecosystem
            </p>
            <p class="section-description" style="max-width: 820px; margin: 0 auto 2rem; font-size: 1.1rem; line-height: 1.8;">
                Next-generation encrypted biometric identification, automated workforce attendance, and real-time self-claiming ERP software engineered for high-security enterprise environments.
            </p>

            <div style="display: flex; gap: 1.25rem; justify-content: center; flex-wrap: wrap; margin-bottom: 3rem;">
                <a href="<?php echo url('pages/contact.php?product=BioInfyno&action=demo'); ?>" class="btn btn-gold">
                    <span>Request Demo</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="#erp-ecosystem" class="btn btn-outline-gold">
                    <span>Explore ERP Platform</span>
                    <i class="fa-solid fa-layer-group"></i>
                </a>
            </div>

            <!-- Large Centered BioInfyno Device Showcase -->
            <div class="BioInfyno-hero-showcase">
                <img src="<?php echo asset('images/BioInfyno-device.png'); ?>" alt="BioInfyno Enterprise Biometric Kiosk Hardware" class="BioInfyno-device-img">
                <div class="BioInfyno-hero-badges">
                    <span class="BioInfyno-hero-badge-tag"><i class="fa-solid fa-face-smile"></i> 3D Facial Liveness</span>
                    <span class="BioInfyno-hero-badge-tag"><i class="fa-solid fa-bolt"></i> Sub-200ms Matching</span>
                    <span class="BioInfyno-hero-badge-tag"><i class="fa-solid fa-lock"></i> AES-256 Hashing</span>
                    <span class="BioInfyno-hero-badge-tag"><i class="fa-solid fa-qrcode"></i> Self-Claiming QR</span>
                </div>
            </div>

            <!-- 4 Metric Cards Underneath -->
            <div class="BioInfyno-stats-hero" style="margin-top: 3.5rem;">
                <div class="BioInfyno-stat-box glass-card">
                    <div class="BioInfyno-stat-val">10M+</div>
                    <div class="BioInfyno-stat-lbl">Biometric Scans</div>
                </div>
                <div class="BioInfyno-stat-box glass-card">
                    <div class="BioInfyno-stat-val">99.97%</div>
                    <div class="BioInfyno-stat-lbl">Recognition Accuracy</div>
                </div>
                <div class="BioInfyno-stat-box glass-card">
                    <div class="BioInfyno-stat-val">1000+</div>
                    <div class="BioInfyno-stat-lbl">Deployments</div>
                </div>
                <div class="BioInfyno-stat-box glass-card">
                    <div class="BioInfyno-stat-val">0</div>
                    <div class="BioInfyno-stat-lbl">Manual Data Entry</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. WHY BioInfyno WINS SECTION -->
    <section class="BioInfyno-benefits-overview" style="padding: 5rem 0;" id="why-BioInfyno">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Competitive Advantage</div>
                <h2 class="section-title">Why BioInfyno <span class="gold-text-gradient">Wins</span></h2>
                <p class="section-description">
                    Comparing legacy authentication methods against BioInfyno's self-claiming biometric ecosystem.
                </p>
            </div>

            <div class="why-grid">
                <!-- Card 1: RFID Card -->
                <div class="why-card glass-card" style="display: flex; flex-direction: column;">
                    <div class="why-icon" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.3); color: #EF4444;">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <h3 class="service-title" style="color: #F87171;">RFID Card Systems</h3>
                    <p class="service-description">
                        Legacy RFID access cards suffer from high replacement costs, frequent card sharing, and zero identity verification.
                    </p>
                    <ul class="plan-checklist" style="margin-top: auto;">
                        <li><i class="fa-solid fa-xmark" style="color: #EF4444;"></i> High card loss &amp; replacement expenses</li>
                        <li><i class="fa-solid fa-xmark" style="color: #EF4444;"></i> Rampant buddy punching &amp; proxy logs</li>
                        <li><i class="fa-solid fa-xmark" style="color: #EF4444;"></i> Manual physical card issuance required</li>
                        <li><i class="fa-solid fa-xmark" style="color: #EF4444;"></i> Vulnerable to card cloning</li>
                    </ul>
                </div>

                <!-- Card 2: Camera / Face -->
                <div class="why-card glass-card" style="display: flex; flex-direction: column;">
                    <div class="why-icon" style="background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.3); color: #F59E0B;">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                    <h3 class="service-title" style="color: #FBBF24;">Basic Camera / Face</h3>
                    <p class="service-description">
                        Standard webcams and basic face apps are vulnerable to photo/screen spoofing and experience high latency during peaks.
                    </p>
                    <ul class="plan-checklist" style="margin-top: auto;">
                        <li><i class="fa-solid fa-xmark" style="color: #F59E0B;"></i> Spoofable with mobile photos</li>
                        <li><i class="fa-solid fa-xmark" style="color: #F59E0B;"></i> Slow 2-3 second latency delays</li>
                        <li><i class="fa-solid fa-xmark" style="color: #F59E0B;"></i> Dependent on active internet connection</li>
                        <li><i class="fa-solid fa-xmark" style="color: #F59E0B;"></i> No self-claiming onboarding workflow</li>
                    </ul>
                </div>

                <!-- Card 3: BioInfyno (WINNER) -->
                <div class="why-card glass-card" style="display: flex; flex-direction: column; border-color: var(--color-gold-primary); background: rgba(212, 175, 55, 0.05); box-shadow: 0 0 30px rgba(212, 175, 55, 0.2); position: relative;">
                    <div style="position: absolute; top: 1rem; right: 1rem; padding: 0.2rem 0.65rem; background: var(--color-gold-primary); color: #000; font-size: 0.7rem; font-weight: 800; border-radius: var(--radius-full); text-transform: uppercase;">
                        WINNER
                    </div>
                    <div class="why-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="service-title" style="color: var(--color-gold-light);">BioInfyno Ecosystem</h3>
                    <p class="service-description">
                        World's first self-claiming biometric ERP with anti-spoofing 3D liveness, sub-second matching, and zero manual admin setup.
                    </p>
                    <ul class="plan-checklist" style="margin-top: auto;">
                        <li><i class="fa-solid fa-check" style="color: var(--color-gold-primary);"></i> 100% Anti-spoofing 3D liveness</li>
                        <li><i class="fa-solid fa-check" style="color: var(--color-gold-primary);"></i> Sub-200ms edge offline verification</li>
                        <li><i class="fa-solid fa-check" style="color: var(--color-gold-primary);"></i> Instant self-claiming via Mobile QR &amp; OTP</li>
                        <li><i class="fa-solid fa-check" style="color: var(--color-gold-primary);"></i> Zero admin data entry needed</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. WHAT OUR CUSTOMERS SAY SECTION -->
    <section class="testimonials-section" style="padding: 5rem 0; background: rgba(8, 8, 12, 0.5); border-top: 1px solid rgba(212, 175, 55, 0.1); border-bottom: 1px solid rgba(212, 175, 55, 0.1);">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Client Testimonials</div>
                <h2 class="section-title">What Our <span class="gold-text-gradient">Customers Say</span></h2>
                <p class="section-description">
                    Trusted by hundreds of educational institutions, enterprise facilities, and multi-location retail chains.
                </p>
            </div>

            <div class="testimonial-grid">
                <!-- Testimonial 1 -->
                <div class="testimonial-card glass-card">
                    <div class="testimonial-header">
                        <span class="testimonial-badge">School ERP</span>
                        <div class="testimonial-stars">★★★★★</div>
                    </div>
                    <p class="testimonial-text">
                        "BioInfyno transformed campus attendance across 3,500 students. The self-claiming onboarding eliminated administrative registration queues completely."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">R</div>
                        <div>
                            <div class="author-name">Dr. Rajesh Sharma</div>
                            <div class="author-role">Principal, Apex International Academy</div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card glass-card">
                    <div class="testimonial-header">
                        <span class="testimonial-badge">Retail Chain</span>
                        <div class="testimonial-stars">★★★★★</div>
                    </div>
                    <p class="testimonial-text">
                        "Managing 45 retail stores used to mean rampant buddy punching. BioInfyno reduced payroll leakage by 98% in the very first month."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">A</div>
                        <div>
                            <div class="author-name">Ananya Mehta</div>
                            <div class="author-role">VP Operations, RetailMax India</div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card glass-card">
                    <div class="testimonial-header">
                        <span class="testimonial-badge">Factory ERP</span>
                        <div class="testimonial-stars">★★★★★</div>
                    </div>
                    <p class="testimonial-text">
                        "The 3D facial liveness scanner operates flawlessly even in low light and dusty factory environments. Highly reliable hardware."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">V</div>
                        <div>
                            <div class="author-name">Vikram Patel</div>
                            <div class="author-role">Plant Manager, Titan Industrial Corp</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. HOW IT WORKS SECTION -->
    <section class="how-it-works-section" style="padding: 5rem 0;" id="how-it-works">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Self-Claiming Onboarding</div>
                <h2 class="section-title">How It <span class="gold-text-gradient">Works</span></h2>
                <p class="section-description">
                    Get new employees or students onboarded into your ERP in 6 seamless self-claiming steps.
                </p>
            </div>

            <div class="BioInfyno-grid-6">
                <!-- Step 1 -->
                <div class="glass-card" style="padding: 2rem; position: relative;">
                    <div style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 800; color: var(--color-gold-primary); margin-bottom: 0.75rem;">STEP 01</div>
                    <i class="fa-solid fa-magnifying-glass-slash" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Zero Searching</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6;">
                        No manual searching in long lists or paper directories. Completely frictionless start.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="glass-card" style="padding: 2rem;">
                    <div style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 800; color: var(--color-gold-primary); margin-bottom: 0.75rem;">STEP 02</div>
                    <i class="fa-solid fa-qrcode" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Scan Device QR Sticker</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6;">
                        User scans the secure QR sticker displayed on the BioInfyno hardware unit.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="glass-card" style="padding: 2rem;">
                    <div style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 800; color: var(--color-gold-primary); margin-bottom: 0.75rem;">STEP 03</div>
                    <i class="fa-solid fa-user-pen" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Name &amp; Address</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6;">
                        Enters basic personal verification details directly on their mobile phone screen.
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="glass-card" style="padding: 2rem;">
                    <div style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 800; color: var(--color-gold-primary); margin-bottom: 0.75rem;">STEP 04</div>
                    <i class="fa-solid fa-key" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Self-Manage Password</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6;">
                        Sets personal authentication credentials and security PIN securely.
                    </p>
                </div>

                <!-- Step 5 -->
                <div class="glass-card" style="padding: 2rem;">
                    <div style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 800; color: var(--color-gold-primary); margin-bottom: 0.75rem;">STEP 05</div>
                    <i class="fa-solid fa-fingerprint" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Facial Fingerprints</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6;">
                        Device captures 3D facial liveness and optical fingerprint templates into edge storage.
                    </p>
                </div>

                <!-- Step 6 -->
                <div class="glass-card" style="padding: 2rem;">
                    <div style="font-family: var(--font-heading); font-size: 0.8rem; font-weight: 800; color: var(--color-gold-primary); margin-bottom: 0.75rem;">STEP 06</div>
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Pay Scan &amp; Auto-Sync</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6;">
                        Account is self-claimed and instantly synced to master cloud ERP for live attendance logs.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. ERP ECOSYSTEM SECTION -->
    <section class="erp-ecosystem-section" style="padding: 5rem 0; background: rgba(8, 8, 12, 0.5); border-top: 1px solid rgba(212, 175, 55, 0.1); border-bottom: 1px solid rgba(212, 175, 55, 0.1);" id="erp-ecosystem">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Modular Applications</div>
                <h2 class="section-title">ERP <span class="gold-text-gradient">Ecosystem</span></h2>
                <p class="section-description">
                    BioInfyno powers specialized, industry-tailored enterprise resource platforms.
                </p>
            </div>

            <div class="BioInfyno-grid-4">
                <!-- 1. School ERP -->
                <div class="glass-card" style="padding: 1.75rem 1.5rem; display: flex; flex-direction: column;">
                    <i class="fa-solid fa-graduation-cap" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">School ERP</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 1.25rem;">
                        Automated student attendance, parent SMS alerts, fee collection, and report cards.
                    </p>
                    <a href="<?php echo url('pages/contact.php?module=school-erp'); ?>" style="color: var(--color-gold-light); font-size: 0.85rem; font-weight: 600; margin-top: auto;">Learn More →</a>
                </div>

                <!-- 2. Retail Workforce -->
                <div class="glass-card" style="padding: 1.75rem 1.5rem; display: flex; flex-direction: column;">
                    <i class="fa-solid fa-store" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Retail Workforce</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 1.25rem;">
                        Multi-store shift scheduling, roster tracking, and automated payroll exports.
                    </p>
                    <a href="<?php echo url('pages/contact.php?module=retail-workforce'); ?>" style="color: var(--color-gold-light); font-size: 0.85rem; font-weight: 600; margin-top: auto;">Learn More →</a>
                </div>

                <!-- 3. Gym Management -->
                <div class="glass-card" style="padding: 1.75rem 1.5rem; display: flex; flex-direction: column;">
                    <i class="fa-solid fa-dumbbell" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Gym Management</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 1.25rem;">
                        Member access turnstiles, recurring membership renewal, and trainer check-ins.
                    </p>
                    <a href="<?php echo url('pages/contact.php?module=gym-management'); ?>" style="color: var(--color-gold-light); font-size: 0.85rem; font-weight: 600; margin-top: auto;">Learn More →</a>
                </div>

                <!-- 4. Factory ERP -->
                <div class="glass-card" style="padding: 1.75rem 1.5rem; display: flex; flex-direction: column;">
                    <i class="fa-solid fa-industry" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Factory ERP</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 1.25rem;">
                        Contractor verification, shift rotation logs, safety gear compliance check.
                    </p>
                    <a href="<?php echo url('pages/contact.php?module=factory-erp'); ?>" style="color: var(--color-gold-light); font-size: 0.85rem; font-weight: 600; margin-top: auto;">Learn More →</a>
                </div>

                <!-- 5. Hospital ERP -->
                <div class="glass-card" style="padding: 1.75rem 1.5rem; display: flex; flex-direction: column;">
                    <i class="fa-solid fa-hospital" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Hospital ERP</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 1.25rem;">
                        Doctor duty roster, restricted ward biometrics, and medical staff attendance.
                    </p>
                    <a href="<?php echo url('pages/contact.php?module=hospital-erp'); ?>" style="color: var(--color-gold-light); font-size: 0.85rem; font-weight: 600; margin-top: auto;">Learn More →</a>
                </div>

                <!-- 6. Office ERP -->
                <div class="glass-card" style="padding: 1.75rem 1.5rem; display: flex; flex-direction: column;">
                    <i class="fa-solid fa-building" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Office ERP</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 1.25rem;">
                        Corporate attendance, leave approval workflows, and HRMS payroll integration.
                    </p>
                    <a href="<?php echo url('pages/contact.php?module=office-erp'); ?>" style="color: var(--color-gold-light); font-size: 0.85rem; font-weight: 600; margin-top: auto;">Learn More →</a>
                </div>

                <!-- 7. Coaching ERP -->
                <div class="glass-card" style="padding: 1.75rem 1.5rem; display: flex; flex-direction: column;">
                    <i class="fa-solid fa-chalkboard-user" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Coaching ERP</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 1.25rem;">
                        Batch attendance tracking, exam score management, and instant parent updates.
                    </p>
                    <a href="<?php echo url('pages/contact.php?module=coaching-erp'); ?>" style="color: var(--color-gold-light); font-size: 0.85rem; font-weight: 600; margin-top: auto;">Learn More →</a>
                </div>

                <!-- 8. College ERP -->
                <div class="glass-card" style="padding: 1.75rem 1.5rem; display: flex; flex-direction: column;">
                    <i class="fa-solid fa-building-columns" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">College ERP</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 1.25rem;">
                        Campus gate security, hostel check-in biometrics, and university credit logs.
                    </p>
                    <a href="<?php echo url('pages/contact.php?module=college-erp'); ?>" style="color: var(--color-gold-light); font-size: 0.85rem; font-weight: 600; margin-top: auto;">Learn More →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. HARDWARE FEATURES SECTION -->
    <section class="hardware-features-section" style="padding: 5rem 0;" id="hardware">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Cutting-Edge Hardware</div>
                <h2 class="section-title">Hardware <span class="gold-text-gradient">Features</span></h2>
                <p class="section-description">
                    Military-grade hardware engineered for durability, sub-second response times, and continuous operation.
                </p>
            </div>

            <div class="BioInfyno-grid-4">
                <div class="glass-card" style="padding: 1.75rem 1.5rem;">
                    <i class="fa-solid fa-display" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Self-Claiming AI Kiosk</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5;">
                        Built-in interactive display &amp; QR generator for instant user self-onboarding.
                    </p>
                </div>

                <div class="glass-card" style="padding: 1.75rem 1.5rem;">
                    <i class="fa-solid fa-camera-rotate" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Dual IR-Depth Cameras</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5;">
                        3D liveness detection preventing photo, video screen, and 3D mask spoofing.
                    </p>
                </div>

                <div class="glass-card" style="padding: 1.75rem 1.5rem;">
                    <i class="fa-solid fa-fingerprint" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Optical Scanner</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5;">
                        Sub-200ms biometric matching with anti-fake optical fingerprint sensor.
                    </p>
                </div>

                <div class="glass-card" style="padding: 1.75rem 1.5rem;">
                    <i class="fa-solid fa-database" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Offline Edge Vault</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5;">
                        Local encrypted database stores templates during network or cloud outages.
                    </p>
                </div>

                <div class="glass-card" style="padding: 1.75rem 1.5rem;">
                    <i class="fa-solid fa-temperature-three-quarters" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Thermal Sensor</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5;">
                        Integrated non-contact body temperature scanning module for health safety.
                    </p>
                </div>

                <div class="glass-card" style="padding: 1.75rem 1.5rem;">
                    <i class="fa-solid fa-wifi" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">4G LTE &amp; Wi-Fi</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5;">
                        Uninterrupted dual-connectivity with automatic cellular network failover.
                    </p>
                </div>

                <div class="glass-card" style="padding: 1.75rem 1.5rem;">
                    <i class="fa-solid fa-microchip" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Sub-Second Engine</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5;">
                        Neural hardware processor matching 10,000+ local biometric records in &lt; 0.2s.
                    </p>
                </div>

                <div class="glass-card" style="padding: 1.75rem 1.5rem;">
                    <i class="fa-solid fa-user-shield" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem; color: var(--color-text-white);">Anti-Spoofing Liveness</h3>
                    <p style="color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5;">
                        Advanced AI algorithms evaluating micro-gestures and infrared depth maps.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. SECURITY SPECIFICATIONS SECTION -->
    <section class="security-specs-section" style="padding: 5rem 0; background: rgba(8, 8, 12, 0.5); border-top: 1px solid rgba(212, 175, 55, 0.1); border-bottom: 1px solid rgba(212, 175, 55, 0.1);" id="security-specs">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Bank-Grade Compliance</div>
                <h2 class="section-title">Security <span class="gold-text-gradient">Specifications</span></h2>
                <p class="section-description">
                    Designed from the ground up to uphold rigid enterprise data protection and privacy standards.
                </p>
            </div>

            <div class="security-specs-grid">
                <div class="glass-card" style="padding: 2rem; display: flex; gap: 1.25rem; align-items: flex-start;">
                    <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); background: rgba(212, 175, 55, 0.08); border: 1px solid var(--color-gold-border); display: flex; align-items: center; justify-content: center; color: var(--color-gold-primary); font-size: 1.4rem; flex-shrink: 0;">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                            <h3 style="font-size: 1.2rem; margin: 0; color: var(--color-text-white);">AES-256 Hashing</h3>
                            <span class="testimonial-badge">MILITARY GRADE</span>
                        </div>
                        <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6; margin: 0;">
                            Raw biometric facial or fingerprint photos are never saved. Biometrics are converted into irreversible, encrypted mathematical hash hashes.
                        </p>
                    </div>
                </div>

                <div class="glass-card" style="padding: 2rem; display: flex; gap: 1.25rem; align-items: flex-start;">
                    <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); background: rgba(212, 175, 55, 0.08); border: 1px solid var(--color-gold-border); display: flex; align-items: center; justify-content: center; color: var(--color-gold-primary); font-size: 1.4rem; flex-shrink: 0;">
                        <i class="fa-solid fa-certificate"></i>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                            <h3 style="font-size: 1.2rem; margin: 0; color: var(--color-text-white);">ISO 27001 Certified</h3>
                            <span class="testimonial-badge">AUDITED</span>
                        </div>
                        <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6; margin: 0;">
                            Infrastructure and software development processes follow certified global information security management system (ISMS) protocols.
                        </p>
                    </div>
                </div>

                <div class="glass-card" style="padding: 2rem; display: flex; gap: 1.25rem; align-items: flex-start;">
                    <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); background: rgba(212, 175, 55, 0.08); border: 1px solid var(--color-gold-border); display: flex; align-items: center; justify-content: center; color: var(--color-gold-primary); font-size: 1.4rem; flex-shrink: 0;">
                        <i class="fa-solid fa-shield-virus"></i>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                            <h3 style="font-size: 1.2rem; margin: 0; color: var(--color-text-white);">Zero-Trust Architecture</h3>
                            <span class="testimonial-badge">ACTIVE</span>
                        </div>
                        <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6; margin: 0;">
                            Every device request, API call, and biometric scan payload is continuously authenticated, authorized, and end-to-end encrypted.
                        </p>
                    </div>
                </div>

                <div class="glass-card" style="padding: 2rem; display: flex; gap: 1.25rem; align-items: flex-start;">
                    <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); background: rgba(212, 175, 55, 0.08); border: 1px solid var(--color-gold-border); display: flex; align-items: center; justify-content: center; color: var(--color-gold-primary); font-size: 1.4rem; flex-shrink: 0;">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                            <h3 style="font-size: 1.2rem; margin: 0; color: var(--color-text-white);">GDPR &amp; DPDP Compliant</h3>
                            <span class="testimonial-badge">PRIVACY READY</span>
                        </div>
                        <p style="color: var(--color-text-muted); font-size: 0.9rem; line-height: 1.6; margin: 0;">
                            Enforces strict data retention limits, consent verification, and instant right-to-be-forgotten deletion tools for personal records.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. INDUSTRIES WE SERVE SECTION -->
    <section class="industries-section" style="padding: 5rem 0;" id="industries">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Vertical Applications</div>
                <h2 class="section-title">Industries <span class="gold-text-gradient">We Serve</span></h2>
                <p class="section-description">
                    Tailored biometric workforce management across diverse vertical sectors.
                </p>
            </div>

            <div class="industries-grid">
                <div class="glass-card" style="padding: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-school" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                    <h3 style="font-size: 1.15rem; color: var(--color-text-white); margin: 0;">Schools</h3>
                </div>
                <div class="glass-card" style="padding: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-cart-shopping" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                    <h3 style="font-size: 1.15rem; color: var(--color-text-white); margin: 0;">Retail</h3>
                </div>
                <div class="glass-card" style="padding: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-building" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                    <h3 style="font-size: 1.15rem; color: var(--color-text-white); margin: 0;">Offices</h3>
                </div>
                <div class="glass-card" style="padding: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-dumbbell" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                    <h3 style="font-size: 1.15rem; color: var(--color-text-white); margin: 0;">Gyms</h3>
                </div>
                <div class="glass-card" style="padding: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-industry" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                    <h3 style="font-size: 1.15rem; color: var(--color-text-white); margin: 0;">Factories</h3>
                </div>
                <div class="glass-card" style="padding: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-hospital" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                    <h3 style="font-size: 1.15rem; color: var(--color-text-white); margin: 0;">Hospitals</h3>
                </div>
                <div class="glass-card" style="padding: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-warehouse" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                    <h3 style="font-size: 1.15rem; color: var(--color-text-white); margin: 0;">Warehouses</h3>
                </div>
                <div class="glass-card" style="padding: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-chalkboard-user" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                    <h3 style="font-size: 1.15rem; color: var(--color-text-white); margin: 0;">Coaching Classes</h3>
                </div>
                <div class="glass-card" style="padding: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-graduation-cap" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                    <h3 style="font-size: 1.15rem; color: var(--color-text-white); margin: 0;">Colleges</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. PARTNER & RESELLER PROGRAM SECTION -->
    <section class="partner-program-section" style="padding: 5rem 0;" id="partner-program">
        <div class="container">
            <div class="partner-reseller-panel">
                <div class="section-badge">Channel Opportunity</div>
                <h2 style="font-size: clamp(2rem, 4vw, 3rem); color: var(--color-text-white); margin-bottom: 1rem;">
                    Partner &amp; <span class="gold-text-gradient">Reseller Program</span>
                </h2>
                <p style="color: var(--color-text-muted); font-size: 1.1rem; max-width: 750px; margin: 0 auto 2.5rem; line-height: 1.7;">
                    Expand your IT agency or hardware distribution business by offering BioInfyno biometric hardware units and recurring ERP SaaS solutions to your local client network.
                </p>

                <div class="partner-benefits-grid">
                    <div class="partner-benefit-card">
                        <i class="fa-solid fa-tags" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                        <h4 style="font-size: 1.1rem; color: var(--color-text-white); margin-bottom: 0.35rem;">Wholesale Pricing</h4>
                        <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.4; margin: 0;">High margin hardware discounts and software rev-share.</p>
                    </div>
                    <div class="partner-benefit-card">
                        <i class="fa-solid fa-cube" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                        <h4 style="font-size: 1.1rem; color: var(--color-text-white); margin-bottom: 0.35rem;">White-Label Portal</h4>
                        <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.4; margin: 0;">Rebrand the ERP software with your own corporate logo.</p>
                    </div>
                    <div class="partner-benefit-card">
                        <i class="fa-solid fa-headset" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                        <h4 style="font-size: 1.1rem; color: var(--color-text-white); margin-bottom: 0.35rem;">Tech Manager Support</h4>
                        <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.4; margin: 0;">Dedicated technical account engineers for deployment assistance.</p>
                    </div>
                    <div class="partner-benefit-card">
                        <i class="fa-solid fa-bullhorn" style="font-size: 2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                        <h4 style="font-size: 1.1rem; color: var(--color-text-white); margin-bottom: 0.35rem;">Co-Marketing</h4>
                        <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.4; margin: 0;">Joint marketing collateral, brochures, and lead generation.</p>
                    </div>
                </div>

                <a href="<?php echo url('pages/contact.php?inquiry=partner-program'); ?>" class="btn btn-gold">
                    <span>Become a Partner</span>
                    <i class="fa-solid fa-handshake"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 10. FAQ SECTION -->
    <section class="faq-section" style="padding: 5rem 0; background: rgba(8, 8, 12, 0.5); border-top: 1px solid rgba(212, 175, 55, 0.1); border-bottom: 1px solid rgba(212, 175, 55, 0.1);" id="faq">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Got Questions?</div>
                <h2 class="section-title">Frequently Asked <span class="gold-text-gradient">Questions</span></h2>
                <p class="section-description">
                    Everything you need to know about BioInfyno hardware, self-claiming onboarding, and ERP integration.
                </p>
            </div>

            <div class="faq-grid">
                <!-- Q1 -->
                <div class="faq-accordion-card">
                    <div class="faq-accordion-header">
                        <h3 class="faq-question">How does self-claiming onboarding work?</h3>
                        <i class="fa-solid fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p class="faq-answer">
                            Users simply scan the QR code on the BioInfyno device using their mobile phone, enter their verification code, and capture their biometrics. The account is self-claimed and synced instantly to the ERP without administrative intervention.
                        </p>
                    </div>
                </div>

                <!-- Q2 -->
                <div class="faq-accordion-card">
                    <div class="faq-accordion-header">
                        <h3 class="faq-question">What happens if the internet connection goes down?</h3>
                        <i class="fa-solid fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p class="faq-answer">
                            BioInfyno hardware features an offline encryption vault. All biometric verifications continue locally at sub-200ms speed, and automatically sync to the master cloud database once connectivity is restored.
                        </p>
                    </div>
                </div>

                <!-- Q3 -->
                <div class="faq-accordion-card">
                    <div class="faq-accordion-header">
                        <h3 class="faq-question">Can someone fake attendance using a photo or video?</h3>
                        <i class="fa-solid fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p class="faq-answer">
                            No. BioInfyno utilizes dual IR-depth cameras and 3D liveness detection that analyzes depth maps, micro-reflections, and infrared radiation, completely preventing photo, screen, or 3D mask spoofing.
                        </p>
                    </div>
                </div>

                <!-- Q4 -->
                <div class="faq-accordion-card">
                    <div class="faq-accordion-header">
                        <h3 class="faq-question">Is personal biometric data stored safely?</h3>
                        <i class="fa-solid fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p class="faq-answer">
                            Yes. Raw biometric images are never saved or transmitted. They are irreversibly converted into encrypted mathematical hash templates using AES-256 algorithms.
                        </p>
                    </div>
                </div>

                <!-- Q5 -->
                <div class="faq-accordion-card">
                    <div class="faq-accordion-header">
                        <h3 class="faq-question">Can BioInfyno integrate with our existing HRMS or ERP?</h3>
                        <i class="fa-solid fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p class="faq-answer">
                            Absolutely. BioInfyno provides robust RESTful APIs and real-time Webhooks to seamlessly synchronize attendance, shift rosters, and payroll logs with any third-party HRMS or ERP system.
                        </p>
                    </div>
                </div>

                <!-- Q6 -->
                <div class="faq-accordion-card">
                    <div class="faq-accordion-header">
                        <h3 class="faq-question">What is the warranty and support coverage?</h3>
                        <i class="fa-solid fa-chevron-down faq-icon"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p class="faq-answer">
                            Every BioInfyno hardware unit comes with a 1-year hardware replacement warranty, 24/7 dedicated technical support, and automatic over-the-air firmware updates.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. FINAL CTA SECTION -->
    <section class="bottom-cta-section" style="padding: 6rem 0; text-align: center;">
        <div class="container">
            <div class="glass-card" style="padding: 4rem 2rem; max-width: 900px; margin: 0 auto; border-color: var(--color-gold-border-light);">
                <h2 style="font-size: 2.3rem; margin-bottom: 1rem; font-family: var(--font-heading);">Ready to Secure Your Workforce?</h2>
                <p style="color: var(--color-text-muted); font-size: 1.1rem; max-width: 650px; margin: 0 auto 2.25rem; line-height: 1.7;">
                    Contact our security engineers today to request a live demonstration or explore our full biometric ERP platform.
                </p>
                <div style="display: flex; gap: 1.25rem; justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo url('pages/contact.php?product=BioInfyno&action=demo'); ?>" class="btn btn-gold">
                        <span>Request Demo</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="#erp-ecosystem" class="btn btn-outline-gold">
                        <span>Explore ERP Platform</span>
                        <i class="fa-solid fa-layer-group"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Accordion expand/collapse logic
    const faqHeaders = document.querySelectorAll('.faq-accordion-header');
    faqHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const card = this.closest('.faq-accordion-card');
            const isActive = card.classList.contains('active');
            
            // Close all other accordions for clean single expand
            document.querySelectorAll('.faq-accordion-card').forEach(c => c.classList.remove('active'));
            
            if (!isActive) {
                card.classList.add('active');
            }
        });
    });
});
</script>

<?php
include __DIR__ . '/../includes/footer.php';
?>

