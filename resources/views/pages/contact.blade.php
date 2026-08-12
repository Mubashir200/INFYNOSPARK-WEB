@extends('layouts.app')

@section('title', 'Contact Us — Project Inquiries & Enterprise Support | INFYNOSPARK')
@section('description', 'Get in touch with INFYNOSPARK TECHNOLOGIES. Discuss custom web platforms, mobile apps, AI solutions, or request a BioInfyno product demonstration.')

@section('content')
<main class="main-content">
    <!-- Contact Page Hero -->
    <section class="page-header-section" style="padding: 4.5rem 0 2.5rem; text-align: center; position: relative;">
        <div class="container">
            <div class="section-badge">Get In Touch</div>
            <h1 class="section-title" style="font-size: clamp(2.2rem, 4vw, 3.5rem); margin-top: 0.5rem; margin-bottom: 1rem;">
                Get In Touch
            </h1>
            <p class="section-description" style="max-width: 750px; margin: 0 auto; font-size: 1.1rem; line-height: 1.8; color: var(--color-text-muted);">
                Have a project in mind? We'd love to hear about it. Send us a message and we'll get back to you within 24 hours.
            </p>
            <div class="gold-divider" style="width: 80px; height: 3px; background: linear-gradient(90deg, transparent, var(--color-gold-primary), transparent); margin: 1.75rem auto 0;"></div>
        </div>
    </section>

    <!-- Main Contact Section (Grid) -->
    <section class="contact-section" style="padding: 2rem 0 5rem;">
        <div class="container">
            <div class="contact-grid">

                <!-- LEFT COLUMN: Contact Information Cards -->
                <div class="contact-info-col">
                    <h2 style="font-size: 1.75rem; font-family: var(--font-heading); color: var(--color-text-white); margin-bottom: 0.5rem;">Contact Information</h2>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; margin-bottom: 2rem;">
                        Reach out directly via email or phone for instant inquiries and service support.
                    </p>

                    <div class="contact-info-list">
                        <!-- Email Card -->
                        <div class="contact-info-card glass-card">
                            <div class="contact-info-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <h3 class="contact-info-title" style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-text-white); margin-bottom: 0.35rem;">Email Us</h3>
                                <div class="contact-info-text" style="color: var(--color-text-muted); font-size: 0.95rem;">
                                    <a href="mailto:{{ config('company.email') }}" style="color: var(--color-gold-light); text-decoration: none; font-weight: 500;">{{ config('company.email') }}</a>
                                </div>
                            </div>
                        </div>

                        <!-- Call Card -->
                        <div class="contact-info-card glass-card">
                            <div class="contact-info-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <h3 class="contact-info-title" style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-text-white); margin-bottom: 0.35rem;">Call Us</h3>
                                <div class="contact-info-text" style="color: var(--color-text-muted); font-size: 0.95rem;">
                                    <a href="tel:{{ str_replace(' ', '', config('company.phone')) }}" style="color: var(--color-gold-light); text-decoration: none; font-weight: 500;">{{ config('company.phone') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Send Us A Message Form -->
                <div class="contact-form-card glass-card">
                    <h2 style="font-size: 1.75rem; font-family: var(--font-heading); color: var(--color-text-white); margin-bottom: 0.5rem;">Send Us a Message</h2>
                    <p style="color: var(--color-text-muted); font-size: 0.95rem; margin-bottom: 2rem;">
                        Fill out the form below and our team will get back to you within 24 hours.
                    </p>

                    <!-- Alert Banners -->
                    @if(session('success'))
                        <div class="alert-box alert-success">
                            <i class="fa-solid fa-circle-check" style="font-size: 1.25rem;"></i>
                            <div>
                                <strong>Message Sent Successfully!</strong><br>
                                {{ session('success') }}
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert-box alert-error">
                            <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.25rem;"></i>
                            <div>
                                <strong>Please fix the following errors:</strong>
                                <ul style="margin-top: 0.35rem; padding-left: 1.2rem;">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <!-- Contact Form -->
                    <form action="{{ route('contact.submit') }}" method="POST" novalidate>
                        @csrf

                        <div class="form-row-2">
                            <!-- Full Name -->
                            <div class="form-group">
                                <label for="name" class="form-label">Full Name <span class="required">*</span></label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" value="{{ old('name') }}" required>
                            </div>

                            <!-- Email Address -->
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address <span class="required">*</span></label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="name@company.com" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="form-row-2">
                            <!-- Phone Number (Optional) -->
                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number (Optional)</label>
                                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+91 00000 00000" value="{{ old('phone') }}">
                            </div>

                            <!-- Company/Organization (Optional) -->
                            <div class="form-group">
                                <label for="company" class="form-label">Company / Organization (Optional)</label>
                                <input type="text" id="company" name="company" class="form-control" placeholder="Company Name" value="{{ old('company') }}">
                            </div>
                        </div>

                        <!-- Service Interest Dropdown -->
                        <div class="form-group">
                            <label for="service" class="form-label">Service Interest <span class="required">*</span></label>
                            <select id="service" name="service" class="form-control" required>
                                <option value="" disabled {{ old('service', $selectedService ?? '') == '' ? 'selected' : '' }}>Select a Service Interest</option>
                                <option value="Web Development" {{ old('service', $selectedService ?? '') == 'web-development' ? 'selected' : '' }}>Web Development</option>
                                <option value="Mobile App Development" {{ old('service', $selectedService ?? '') == 'mobile-apps' ? 'selected' : '' }}>Mobile App Development</option>
                                <option value="Data Science & AI" {{ old('service', $selectedService ?? '') == 'data-ai' ? 'selected' : '' }}>Data Science & AI</option>
                                <option value="Business Intelligence" {{ old('service', $selectedService ?? '') == 'bi' ? 'selected' : '' }}>Business Intelligence</option>
                                <option value="Managed IT Services" {{ old('service', $selectedService ?? '') == 'managed-it' ? 'selected' : '' }}>Managed IT Services</option>
                                <option value="Digital Marketing" {{ old('service', $selectedService ?? '') == 'digital-marketing' ? 'selected' : '' }}>Digital Marketing</option>
                                <option value="BioInfyno" {{ old('service', $selectedService ?? '') == 'BioInfyno' ? 'selected' : '' }}>BioInfyno</option>
                                <option value="Other / Custom Solution" {{ old('service', $selectedService ?? '') == 'custom' ? 'selected' : '' }}>Other / Custom Solution</option>
                            </select>
                        </div>

                        <!-- Message Field -->
                        <div class="form-group">
                            <label for="message" class="form-label">Message <span class="required">*</span></label>
                            <textarea id="message" name="message" class="form-control" placeholder="Tell us about your project requirements or inquiry..." required>{{ old('message') }}</textarea>
                        </div>

                        <!-- Privacy Checkbox -->
                        <div class="form-group" style="margin-bottom: 2rem;">
                            <label style="display: flex; align-items: flex-start; gap: 0.6rem; cursor: pointer; color: var(--color-text-muted); font-size: 0.88rem; line-height: 1.5;">
                                <input type="checkbox" id="privacy" name="privacy" value="1" {{ old('privacy') ? 'checked' : '' }} required style="margin-top: 0.2rem; accent-color: var(--color-gold-primary);">
                                <span>I agree to the processing of my data according to the <a href="{{ route('privacy') }}" target="_blank" style="color: var(--color-gold-light); text-decoration: underline;">Privacy Policy</a>. <span class="required" style="color: var(--color-gold-primary);">*</span></span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-gold" style="width: 100%; justify-content: center; padding: 0.95rem; font-size: 1rem;">
                            <span>Send Message</span>
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- Frequently Asked Questions Accordion Section -->
    <section class="contact-faq-section" style="padding: 4rem 0 6rem; border-top: 1px solid rgba(212, 175, 55, 0.15);">
        <div class="container" style="max-width: 900px;">
            <div style="text-align: center; margin-bottom: 3rem;">
                <div class="section-badge">FAQ</div>
                <h2 class="section-title" style="font-size: clamp(1.8rem, 3vw, 2.5rem); margin-top: 0.5rem;">
                    Frequently Asked Questions
                </h2>
            </div>

            <div class="faq-accordion-wrapper" style="display: flex; flex-direction: column; gap: 1.25rem;">
                <!-- FAQ Item 1 -->
                <div class="faq-accordion-card glass-card">
                    <div class="faq-accordion-header">
                        <h3 style="font-family: var(--font-heading); font-size: 1.1rem; color: var(--color-text-white); margin: 0;">How fast can INFYNOSPARK start on a new project?</h3>
                        <i class="fa-solid fa-plus faq-toggle-icon" style="color: var(--color-gold-primary); transition: transform 0.3s ease;"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p style="color: var(--color-text-muted); line-height: 1.7; margin: 0; padding-top: 1rem;">Following our initial technical scoping session, our engineering teams can deploy and initiate architecture work within 48 to 72 hours for enterprise web, mobile, or AI projects.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-accordion-card glass-card">
                    <div class="faq-accordion-header">
                        <h3 style="font-family: var(--font-heading); font-size: 1.1rem; color: var(--color-text-white); margin: 0;">What industries do you specialize in?</h3>
                        <i class="fa-solid fa-plus faq-toggle-icon" style="color: var(--color-gold-primary); transition: transform 0.3s ease;"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p style="color: var(--color-text-muted); line-height: 1.7; margin: 0; padding-top: 1rem;">We serve enterprise organizations across Education (Schools &amp; Colleges), Retail &amp; E-Commerce, Healthcare, Manufacturing &amp; Logistics, Gyms, Corporate Offices, and Financial Services.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-accordion-card glass-card">
                    <div class="faq-accordion-header">
                        <h3 style="font-family: var(--font-heading); font-size: 1.1rem; color: var(--color-text-white); margin: 0;">Is BioInfyno integrable with our existing HRMS or ERP?</h3>
                        <i class="fa-solid fa-plus faq-toggle-icon" style="color: var(--color-gold-primary); transition: transform 0.3s ease;"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p style="color: var(--color-text-muted); line-height: 1.7; margin: 0; padding-top: 1rem;">Yes. BioInfyno features a RESTful API and webhook integration engine designed for automated sync with SAP, Oracle, Workday, Darwinbox, and custom SQL databases.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-accordion-card glass-card">
                    <div class="faq-accordion-header">
                        <h3 style="font-family: var(--font-heading); font-size: 1.1rem; color: var(--color-text-white); margin: 0;">Do you provide post-deployment support and SLAs?</h3>
                        <i class="fa-solid fa-plus faq-toggle-icon" style="color: var(--color-gold-primary); transition: transform 0.3s ease;"></i>
                    </div>
                    <div class="faq-accordion-body">
                        <p style="color: var(--color-text-muted); line-height: 1.7; margin: 0; padding-top: 1rem;">Yes. We offer 24/7 dedicated enterprise maintenance SLAs, proactive cloud server monitoring, continuous security patching, and automated backup routines.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqCards = document.querySelectorAll('.faq-accordion-card');
    faqCards.forEach(card => {
        const header = card.querySelector('.faq-accordion-header');
        header.addEventListener('click', () => {
            const isActive = card.classList.contains('active');
            faqCards.forEach(c => c.classList.remove('active'));
            if (!isActive) {
                card.classList.add('active');
            }
        });
    });
});
</script>
@endsection
