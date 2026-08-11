<?php
if (!defined('INFYNOSPARK_INIT')) {
    require_once __DIR__ . '/config.php';
}
?>
<!-- Master Footer Section -->
<footer class="site-footer">
    <!-- Top Footer Glow Divider -->
    <div class="footer-top-divider"></div>

    <div class="footer-container">
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-col footer-brand-col">
                <a href="<?php echo url('index.php'); ?>" class="brand-logo footer-logo">
                    <img src="<?php echo asset('images/logo.png'); ?>" alt="INFYNOSPARK TECHNOLOGIES Logo" class="logo-img">
                    <div class="logo-text-group">
                        <span class="logo-title"><span class="logo-title-infyno">INFYNO</span><span class="logo-title-spark">SPARK</span></span>
                        <span class="logo-subtitle">TECHNOLOGIES</span>
                    </div>
                </a>
                <p class="footer-description">
                    Empowering enterprise growth with high-performance web platforms, scalable mobile applications, AI data intelligence, and managed IT solutions.
                </p>
                <div class="footer-social-links">
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="https://github.com" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Quick Links Column -->
            <div class="footer-col">
                <h4 class="footer-heading">Company</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo url('index.php'); ?>"><i class="fa-solid fa-chevron-right"></i> Home</a></li>
                    <li><a href="<?php echo url('pages/about.php'); ?>"><i class="fa-solid fa-chevron-right"></i> About Us</a></li>
                    <li><a href="<?php echo url('pages/services.php'); ?>"><i class="fa-solid fa-chevron-right"></i> Our Services</a></li>
                    <li><a href="<?php echo url('pages/BioInfyno.php'); ?>"><i class="fa-solid fa-chevron-right"></i> BioInfyno Product</a></li>
                    <li><a href="<?php echo url('pages/blog.php'); ?>"><i class="fa-solid fa-chevron-right"></i> News & Insights</a></li>
                    <li><a href="<?php echo url('pages/contact.php'); ?>"><i class="fa-solid fa-chevron-right"></i> Contact Us</a></li>
                </ul>
            </div>

            <!-- Services Links Column -->
            <div class="footer-col">
                <h4 class="footer-heading">Solutions</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo url('pages/services.php#web-development'); ?>"><i class="fa-solid fa-chevron-right"></i> Web Development</a></li>
                    <li><a href="<?php echo url('pages/services.php#mobile-apps'); ?>"><i class="fa-solid fa-chevron-right"></i> Mobile App Development</a></li>
                    <li><a href="<?php echo url('pages/services.php#data-ai'); ?>"><i class="fa-solid fa-chevron-right"></i> Data Science & AI</a></li>
                    <li><a href="<?php echo url('pages/services.php#bi'); ?>"><i class="fa-solid fa-chevron-right"></i> Business Intelligence</a></li>
                    <li><a href="<?php echo url('pages/services.php#managed-it'); ?>"><i class="fa-solid fa-chevron-right"></i> Managed IT Services</a></li>
                    <li><a href="<?php echo url('pages/services.php#digital-marketing'); ?>"><i class="fa-solid fa-chevron-right"></i> Digital Marketing</a></li>
                </ul>
            </div>

            <!-- Contact & Newsletter Column -->
            <div class="footer-col">
                <h4 class="footer-heading">Stay Connected</h4>
                <div class="footer-contact-info">
                    <p><i class="fa-solid fa-envelope"></i> <?php echo COMPANY_EMAIL; ?></p>
                    <p><i class="fa-solid fa-phone"></i> <?php echo COMPANY_PHONE; ?></p>
                </div>
                <div class="footer-newsletter">
                    <p class="newsletter-desc">Subscribe to our newsletter for technical insights and technological updates.</p>
                    <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Thank you for subscribing to INFYNOSPARK TECHNOLOGIES.');">
                        <div class="newsletter-input-group">
                            <input type="email" placeholder="Enter your business email" required class="newsletter-input">
                            <button type="submit" class="btn btn-gold newsletter-btn" aria-label="Subscribe">
                                <i class="fa-solid fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="footer-bottom">
            <div class="footer-bottom-flex">
                <p class="copyright-text">
                    &copy; <?php echo date('Y'); ?> <strong>INFYNOSPARK TECHNOLOGIES</strong>. All Rights Reserved.
                </p>
                <ul class="legal-links">
                    <li><a href="<?php echo url('pages/privacy-policy.php'); ?>">Privacy Policy</a></li>
                    <li><a href="<?php echo url('pages/contact.php'); ?>">Support & Inquiry</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<!-- Core JavaScript -->
<script src="<?php echo asset('js/navigation.js'); ?>"></script>
<script src="<?php echo asset('js/main.js'); ?>"></script>
</body>
</html>

