<!-- Master Footer Section -->
<footer class="site-footer">
    <!-- Top Footer Glow Divider -->
    <div class="footer-top-divider"></div>

    <div class="footer-container">
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-col footer-brand-col">
                <a href="{{ route('home') }}" class="brand-logo footer-logo">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="INFYNOSPARK TECHNOLOGIES Logo" class="logo-img">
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
                    <li><a href="{{ route('home') }}"><i class="fa-solid fa-chevron-right"></i> Home</a></li>
                    <li><a href="{{ route('about') }}"><i class="fa-solid fa-chevron-right"></i> About Us</a></li>
                    <li><a href="{{ route('services') }}"><i class="fa-solid fa-chevron-right"></i> Our Services</a></li>
                    <li><a href="{{ route('bioinfyno') }}"><i class="fa-solid fa-chevron-right"></i> BioInfyno Product</a></li>
                    <li><a href="{{ route('blog.index') }}"><i class="fa-solid fa-chevron-right"></i> News & Insights</a></li>
                    <li><a href="{{ route('contact.index') }}"><i class="fa-solid fa-chevron-right"></i> Contact Us</a></li>
                </ul>
            </div>

            <!-- Services Links Column -->
            <div class="footer-col">
                <h4 class="footer-heading">Solutions</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('services') }}#web-development"><i class="fa-solid fa-chevron-right"></i> Web Development</a></li>
                    <li><a href="{{ route('services') }}#mobile-apps"><i class="fa-solid fa-chevron-right"></i> Mobile App Development</a></li>
                    <li><a href="{{ route('services') }}#data-science"><i class="fa-solid fa-chevron-right"></i> Data Science & AI</a></li>
                    <li><a href="{{ route('services') }}#business-intelligence"><i class="fa-solid fa-chevron-right"></i> Business Intelligence</a></li>
                    <li><a href="{{ route('services') }}#managed-it"><i class="fa-solid fa-chevron-right"></i> Managed IT Services</a></li>
                    <li><a href="{{ route('services') }}#digital-marketing"><i class="fa-solid fa-chevron-right"></i> Digital Marketing</a></li>
                </ul>
            </div>

            <!-- Contact & Newsletter Column -->
            <div class="footer-col">
                <h4 class="footer-heading">Stay Connected</h4>
                <div class="footer-contact-info">
                    <p><i class="fa-solid fa-envelope"></i> {{ config('company.email') }}</p>
                    <p><i class="fa-solid fa-phone"></i> {{ config('company.phone') }}</p>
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
                    &copy; {{ date('Y') }} <strong>{{ config('company.name') }}</strong>. All Rights Reserved.
                </p>
                <ul class="legal-links">
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms of Service</a></li>
                    <li><a href="{{ route('contact.index') }}">Support & Inquiry</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
