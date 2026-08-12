@extends('layouts.app')

@section('title', 'Terms of Service — ' . config('company.name'))
@section('description', 'Terms and conditions for utilizing INFYNOSPARK TECHNOLOGIES services and BioInfyno biometric platforms.')

@section('content')
<main class="main-content">
    <section class="page-header-section" style="padding: 4rem 0 2rem; text-align: center;">
        <div class="container">
            <h1 class="section-title">Terms of <span class="gold-text-gradient">Service</span></h1>
            <p class="section-description">Last updated: May 2024</p>
        </div>
    </section>

    <section style="padding: 2rem 0 5rem;">
        <div class="container" style="max-width: 900px;">
            <div class="glass-card" style="padding: 2.5rem; color: var(--color-text-muted); line-height: 1.8;">
                <h2>1. Acceptance of Terms</h2>
                <p>By accessing or utilizing software platforms engineered by INFYNOSPARK TECHNOLOGIES, you agree to comply with these terms.</p>
            </div>
        </div>
    </section>
</main>
@endsection
