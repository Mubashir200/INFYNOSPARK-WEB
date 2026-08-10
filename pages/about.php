<?php
/**
 * INFYNOSPARK TECHNOLOGIES - About Us & Our Approach
 */
require_once __DIR__ . '/../includes/config.php';

$page_title = "About Us & Our Approach — Enterprise Technology Leader";
$page_description = "Discover INFYNOSPARK TECHNOLOGIES: our mission, values, and 5-step engineering methodology (Understand, Innovate, Develop, Deploy, Support).";
$current_page = "about";

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="main-content">
    <!-- About Header / Hero -->
    <section class="page-header-section" style="padding: 5rem 0 3rem; text-align: center; position: relative;">
        <div class="container">
            <div class="section-badge">About INFYNOSPARK TECHNOLOGIES</div>
            <h1 class="section-title" style="font-size: clamp(2.2rem, 4vw, 3.5rem);">
                Empowering Digital Transformation <br>
                <span class="gold-text-gradient">With Enterprise Rigor</span>
            </h1>
            <p class="section-description" style="max-width: 800px; margin: 1.5rem auto 0; font-size: 1.1rem; line-height: 1.8;">
                INFYNOSPARK TECHNOLOGIES is a global software engineering and technology consulting company. We build high-concurrency web platforms, mobile applications, custom AI intelligence, and scalable cloud IT infrastructures for forward-thinking enterprises.
            </p>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="mission-section" style="padding: 3rem 0 5rem;">
        <div class="container">
            <div class="mission-grid">
                <!-- Mission Card -->
                <div class="mission-card glass-card">
                    <div class="mission-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h2 class="mission-title">Our Mission</h2>
                    <p class="mission-desc">
                        To architect intelligent, resilient, and secure technological foundations that empower organizations to innovate faster, optimize operations, and achieve long-term competitive dominance in the digital era.
                    </p>
                </div>

                <!-- Vision Card -->
                <div class="mission-card glass-card">
                    <div class="mission-icon">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h2 class="mission-title">Our Vision</h2>
                    <p class="mission-desc">
                        To be recognized globally as the most trusted enterprise technology partner—pioneering breakthrough software architectures, AI data models, and next-generation biometric systems.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Approach Section (Section 9) -->
    <section class="approach-section" id="our-approach" style="background: rgba(8, 8, 12, 0.6); border-top: 1px solid rgba(212, 175, 55, 0.1); border-bottom: 1px solid rgba(212, 175, 55, 0.1);">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Proven Methodology</div>
                <h2 class="section-title">Our <span class="gold-text-gradient">Engineering Approach</span></h2>
                <p class="section-description">
                    A structured 5-step lifecycle ensuring project transparency, technical precision, and zero-downtime execution.
                </p>
            </div>

            <!-- Vertical Timeline Wrapper -->
            <div class="timeline-wrapper">
                <!-- Continuous Gold Central Line -->
                <div class="timeline-line"></div>

                <!-- Step 1: Understand -->
                <div class="timeline-item left">
                    <div class="timeline-number">1</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 01</span>
                        <h3 class="timeline-card-title">Understand</h3>
                        <p class="timeline-card-desc">
                            We initiate with deep discovery workshops, mapping business objectives, user requirements, security mandates, and existing technical infrastructure to define clear milestones.
                        </p>
                    </div>
                </div>

                <!-- Step 2: Innovate -->
                <div class="timeline-item right">
                    <div class="timeline-number">2</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 02</span>
                        <h3 class="timeline-card-title">Innovate</h3>
                        <p class="timeline-card-desc">
                            Our solution architects design high-availability system blueprints, database schemas, AI model pipelines, and intuitive UI/UX wireframes tailored to enterprise demands.
                        </p>
                    </div>
                </div>

                <!-- Step 3: Develop -->
                <div class="timeline-item left">
                    <div class="timeline-number">3</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 03</span>
                        <h3 class="timeline-card-title">Develop</h3>
                        <p class="timeline-card-desc">
                            Using modular, clean code standards and agile sprints, we engineer high-performance frontend interfaces, scalable backends, and secure API endpoints with continuous code reviews.
                        </p>
                    </div>
                </div>

                <!-- Step 4: Deploy -->
                <div class="timeline-item right">
                    <div class="timeline-number">4</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 04</span>
                        <h3 class="timeline-card-title">Deploy</h3>
                        <p class="timeline-card-desc">
                            We perform thorough security vulnerability scans, load stress tests, and automated CI/CD pipeline deployments to ensure zero-downtime production rollouts.
                        </p>
                    </div>
                </div>

                <!-- Step 5: Support -->
                <div class="timeline-item left">
                    <div class="timeline-number">5</div>
                    <div class="timeline-card glass-card">
                        <span class="timeline-step-badge">Phase 05</span>
                        <h3 class="timeline-card-title">Support</h3>
                        <p class="timeline-card-desc">
                            Our team provides SLA-backed 24/7 infrastructure monitoring, patch management, security updates, and proactive enhancements to keep your systems running at peak reliability.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="values-section" style="padding: 6rem 0;">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Core Principles</div>
                <h2 class="section-title">Values That <span class="gold-text-gradient">Drive Excellence</span></h2>
            </div>

            <div class="why-grid">
                <div class="why-card glass-card">
                    <div class="why-icon"><i class="fa-solid fa-lightbulb"></i></div>
                    <h3 class="service-title">Continuous Innovation</h3>
                    <p class="service-description">
                        We leverage cutting-edge frameworks, machine learning models, and modern cloud native architectures to give your business a sustained advantage.
                    </p>
                </div>

                <div class="why-card glass-card">
                    <div class="why-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3 class="service-title">Uncompromising Security</h3>
                    <p class="service-description">
                        Data protection and compliance are built into every line of code, ensuring enterprise-grade encryption and zero-trust safeguards.
                    </p>
                </div>

                <div class="why-card glass-card">
                    <div class="why-icon"><i class="fa-solid fa-handshake"></i></div>
                    <h3 class="service-title">Client Partnership</h3>
                    <p class="service-description">
                        We operate as an extension of your leadership team—delivering transparent communication, milestone clarity, and dedicated post-launch support.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
include __DIR__ . '/../includes/footer.php';
?>
