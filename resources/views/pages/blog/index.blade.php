@extends('layouts.app')

@section('title', 'Blog & Insights — Enterprise Tech, AI & Cloud Engineering')
@section('description', 'Read technical insights, system architecture deep dives, AI research, and cybersecurity analysis from the INFYNOSPARK engineering team.')

@section('content')
<main class="main-content">
    <!-- Blog Header / Hero -->
    <section class="page-header-section" style="padding: 5rem 0 3rem; text-align: center; position: relative;">
        <div class="container">
            <div class="section-badge">Insights &amp; Technology News</div>
            <h1 class="section-title" style="font-size: clamp(2.2rem, 4vw, 3.5rem); margin-top: 0.5rem;">
                Our Blog
            </h1>
            <p class="gold-text-gradient" style="font-family: var(--font-heading); font-size: clamp(1.1rem, 2vw, 1.5rem); font-weight: 700; margin-bottom: 1.25rem;">
                Engineering Thought Leadership &amp; Technical Insights
            </p>
            <p class="section-description" style="max-width: 800px; margin: 0 auto; font-size: 1.05rem; line-height: 1.8;">
                Architectural deep-dives, AI model optimization strategies, enterprise cybersecurity best practices, and tech updates from INFYNOSPARK engineers.
            </p>
        </div>
    </section>

    <!-- Main Blog 2-Column Section -->
    <section class="blog-main-section" style="padding: 2rem 0 6rem;">
        <div class="container">
            <div class="blog-layout-container">

                <!-- 1. LEFT SIDEBAR (STICKY ON DESKTOP) -->
                <aside class="blog-sidebar">
                    <!-- Categories Widget -->
                    <div class="blog-sidebar-widget">
                        <h3 class="blog-sidebar-title">
                            <i class="fa-solid fa-layer-group"></i>
                            <span>Categories</span>
                        </h3>
                        <ul class="blog-category-list">
                            @foreach(['All', 'Web Development', 'Biometric Tech', 'Data Science & AI', 'Managed IT Services', 'Digital Marketing'] as $cat)
                                <li>
                                    <a href="{{ route('blog.index') }}" class="blog-category-link {{ $loop->first ? 'active' : '' }}">
                                        <span>{{ $cat }}</span>
                                        <span class="blog-category-count">3</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Subscribe / Newsletter Widget -->
                    <div class="blog-sidebar-newsletter">
                        <i class="fa-solid fa-paper-plane" style="font-size: 2.2rem; color: var(--color-gold-primary); margin-bottom: 0.85rem;"></i>
                        <h4 style="font-size: 1.15rem; color: var(--color-text-white); margin-bottom: 0.5rem; font-family: var(--font-heading);">
                            Subscribe to Tech Digest
                        </h4>
                        <p style="color: var(--color-text-muted); font-size: 0.85rem; line-height: 1.5; margin-bottom: 1.25rem;">
                            Get our latest technical articles, software architecture guides, and enterprise AI research.
                        </p>
                        <form onsubmit="event.preventDefault(); alert('Thank you for subscribing to the INFYNOSPARK Tech Digest.');" style="display: flex; flex-direction: column; gap: 0.75rem;">
                            <input type="email" placeholder="Enter corporate email" required style="width: 100%; padding: 0.75rem 1rem; background: rgba(3, 3, 3, 0.8); border: 1px solid var(--color-gold-border); border-radius: var(--radius-sm); color: var(--color-text-white); font-size: 0.88rem; outline: none;">
                            <button type="submit" class="btn btn-gold" style="width: 100%; justify-content: center; padding: 0.75rem;">
                                <span>SUBSCRIBE</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>
                    </div>
                </aside>

                <!-- 2. RIGHT CONTENT (BLOG POST CARDS + PAGINATION) -->
                <div class="blog-main-content">
                    <div class="blog-post-card-grid">
                        @foreach($posts as $post)
                            <article class="blog-post-card">
                                <a href="{{ route('blog.show', $post['id']) }}" class="blog-post-thumb">
                                    <img src="{{ asset('assets/' . str_replace('assets/', '', $post['featured_image'])) }}" alt="{{ $post['title'] }}" loading="lazy">
                                </a>
                                <div class="blog-post-content">
                                    <div class="blog-post-meta">
                                        <span class="blog-card-category" style="margin-bottom: 0;">{{ $post['category'] }}</span>
                                        <span>•</span>
                                        <span><i class="fa-regular fa-calendar"></i> {{ $post['date'] }}</span>
                                    </div>
                                    <h3 class="blog-post-title">
                                        <a href="{{ route('blog.show', $post['id']) }}">
                                            {{ $post['title'] }}
                                        </a>
                                    </h3>
                                    <p class="blog-post-excerpt">
                                        {{ $post['excerpt'] }}
                                    </p>
                                    <a href="{{ route('blog.show', $post['id']) }}" class="blog-post-link">
                                        <span>Read More</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>
@endsection
