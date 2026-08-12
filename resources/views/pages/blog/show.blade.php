@extends('layouts.app')

@section('title', $post['title'] . ' — INFYNOSPARK Insights')
@section('description', $post['excerpt'])

@section('content')
<main class="main-content">
    <!-- Single Centered Column Article Container -->
    <article class="single-article-container" style="max-width: 900px; width: min(900px, calc(100% - 40px)); margin: 0 auto; padding: 4rem 0 6rem;">
        
        <!-- Back to Blog Link -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <a href="{{ route('blog.index') }}" class="article-back-link">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Blog</span>
            </a>
        </div>

        <!-- Article Header -->
        <header class="article-header" style="text-align: center; max-width: 800px; margin: 0 auto 2.5rem;">
            <div style="margin-bottom: 1.25rem;">
                <span class="blog-card-category" style="font-size: 0.85rem; padding: 0.3rem 0.95rem;">{{ $post['category'] }}</span>
            </div>

            <h1 class="article-title" style="font-size: clamp(2rem, 3.5vw, 3rem); line-height: 1.25; font-family: var(--font-heading); color: var(--color-text-white); margin-bottom: 1.5rem;">
                {{ $post['title'] }}
            </h1>

            <div class="article-meta" style="display: flex; align-items: center; justify-content: center; gap: 1.25rem; color: var(--color-text-muted); font-size: 0.95rem; flex-wrap: wrap;">
                <span><i class="fa-regular fa-user" style="color: var(--color-gold-primary); margin-right: 0.35rem;"></i> {{ $post['author'] }}</span>
                <span style="opacity: 0.5;">•</span>
                <span><i class="fa-regular fa-calendar" style="color: var(--color-gold-primary); margin-right: 0.35rem;"></i> {{ $post['date'] }}</span>
                <span style="opacity: 0.5;">•</span>
                <span><i class="fa-regular fa-clock" style="color: var(--color-gold-primary); margin-right: 0.35rem;"></i> {{ $post['read_time'] }}</span>
            </div>
        </header>

        <!-- Featured Image (max-width: 900px, 16/9 ratio) -->
        <div class="article-featured-image-wrapper" style="margin-bottom: 3.5rem; text-align: center;">
            <img src="{{ asset('assets/' . str_replace('assets/', '', $post['featured_image'])) }}" 
                 alt="{{ $post['title'] }}" 
                 class="article-featured-image"
                 style="width: 100%; max-width: 900px; aspect-ratio: 16 / 9; height: auto; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--color-gold-border); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7), 0 0 25px rgba(212, 175, 55, 0.12);">
        </div>

        <!-- Article Body Content (Single Column) -->
        <div class="article-body" style="font-size: 1.08rem; line-height: 1.85; color: var(--color-text-body); margin-bottom: 4.5rem;">
            {!! $post['content'] !!}
        </div>

        <!-- More From Our Blog Section -->
        <section class="related-articles-section" style="padding-top: 4rem; border-top: 1px solid rgba(212, 175, 55, 0.15);">
            <div style="text-align: center; margin-bottom: 3rem;">
                <div class="section-badge">Recommended Insights</div>
                <h2 style="font-size: clamp(1.8rem, 3vw, 2.4rem); font-family: var(--font-heading); color: var(--color-text-white); margin-top: 0.5rem; margin-bottom: 0.75rem;">
                    More From Our Blog
                </h2>
                <p style="color: var(--color-text-muted); font-size: 1rem;">
                    Continue exploring our latest technology insights.
                </p>
            </div>

            <!-- 3 Related Articles Grid -->
            <div class="related-articles-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; width: 100%;">
                @foreach($relatedPosts as $rel)
                    <a href="{{ route('blog.show', $rel['id']) }}" class="related-card" style="display: flex; flex-direction: column; background: var(--color-bg-card); border: 1px solid var(--color-gold-border); border-radius: var(--radius-md); overflow: hidden; text-decoration: none; height: 100%;">
                        <div class="related-card-img-wrapper" style="width: 100%; height: 180px; max-height: 180px; overflow: hidden; background: #08080c; flex-shrink: 0;">
                            <img src="{{ asset('assets/' . str_replace('assets/', '', $rel['featured_image'])) }}" alt="{{ $rel['title'] }}" class="related-card-img" style="width: 100%; height: 180px; max-height: 180px; object-fit: cover; display: block;" loading="lazy">
                        </div>
                        <div class="related-card-body" style="padding: 1.25rem; display: flex; flex-direction: column; flex-grow: 1;">
                            <div class="related-card-category" style="font-size: 0.78rem; color: var(--color-gold-primary); font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem;">
                                {{ $rel['category'] }} • {{ $rel['date'] }}
                            </div>
                            <h3 class="related-card-title" style="font-family: var(--font-heading); font-size: 1.02rem; line-height: 1.4; color: var(--color-text-white); margin: 0 0 0.6rem; font-weight: 600; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $rel['title'] }}
                            </h3>
                            <p class="related-card-excerpt" style="font-size: 0.85rem; color: var(--color-text-muted); line-height: 1.5; margin-bottom: 1.25rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $rel['excerpt'] }}
                            </p>
                            <div class="related-card-link" style="margin-top: auto; color: var(--color-gold-primary); font-weight: 600; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 0.4rem;">
                                <span>Read Article</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Explore All Articles Button -->
            <div style="text-align: center; margin-top: 3.5rem;">
                <a href="{{ route('blog.index') }}" class="btn btn-gold">
                    <span>Explore All Articles</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>

    </article>
</main>
@endsection
