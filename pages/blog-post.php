<?php
/**
 * INFYNOSPARK TECHNOLOGIES - Single Column Enterprise Blog Detail Template
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/blog-data.php';

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post_slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

$post = null;
if ($post_id > 0) {
    $post = get_blog_post_by_id($post_id);
} elseif (!empty($post_slug)) {
    $post = get_blog_post_by_slug($post_slug);
}

if (!$post) {
    $post = get_blog_post_by_id(1);
}

$adjacent = get_adjacent_blog_posts($post['id']);
$prev_post = $adjacent['prev'];
$next_post = $adjacent['next'];
$related_posts = get_related_blog_posts($post['id'], 3);

$page_title = htmlspecialchars($post['title']) . " — INFYNOSPARK Insights";
$page_description = htmlspecialchars($post['excerpt']);
$current_page = "blog";

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main class="main-content">
    <!-- Single Centered Column Article Container -->
    <article class="single-article-container" style="max-width: 900px; width: min(900px, calc(100% - 40px)); margin: 0 auto; padding: 4rem 0 6rem;">
        
        <!-- Back to Blog Link -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <a href="<?php echo url('pages/blog.php'); ?>" class="article-back-link">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Blog</span>
            </a>
        </div>

        <!-- Article Header -->
        <header class="article-header" style="text-align: center; max-width: 800px; margin: 0 auto 2.5rem;">
            <div style="margin-bottom: 1.25rem;">
                <span class="blog-card-category" style="font-size: 0.85rem; padding: 0.3rem 0.95rem;"><?php echo htmlspecialchars($post['category']); ?></span>
            </div>

            <h1 class="article-title" style="font-size: clamp(2rem, 3.5vw, 3rem); line-height: 1.25; font-family: var(--font-heading); color: var(--color-text-white); margin-bottom: 1.5rem;">
                <?php echo htmlspecialchars($post['title']); ?>
            </h1>

            <div class="article-meta" style="display: flex; align-items: center; justify-content: center; gap: 1.25rem; color: var(--color-text-muted); font-size: 0.95rem; flex-wrap: wrap;">
                <span><i class="fa-regular fa-user" style="color: var(--color-gold-primary); margin-right: 0.35rem;"></i> <?php echo htmlspecialchars($post['author']); ?></span>
                <span style="opacity: 0.5;">•</span>
                <span><i class="fa-regular fa-calendar" style="color: var(--color-gold-primary); margin-right: 0.35rem;"></i> <?php echo htmlspecialchars($post['date']); ?></span>
                <span style="opacity: 0.5;">•</span>
                <span><i class="fa-regular fa-clock" style="color: var(--color-gold-primary); margin-right: 0.35rem;"></i> <?php echo htmlspecialchars($post['read_time']); ?></span>
            </div>
        </header>

        <!-- Featured Image (max-width: 900px, 16/9 ratio) -->
        <div class="article-featured-image-wrapper" style="margin-bottom: 3.5rem; text-align: center;">
            <img src="<?php echo asset(str_replace('assets/', '', $post['featured_image'])); ?>" 
                 alt="<?php echo htmlspecialchars($post['title']); ?>" 
                 class="article-featured-image"
                 style="width: 100%; max-width: 900px; aspect-ratio: 16 / 9; height: auto; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--color-gold-border); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7), 0 0 25px rgba(212, 175, 55, 0.12);">
        </div>

        <!-- Article Body Content (Single Column) -->
        <div class="article-body" style="font-size: 1.08rem; line-height: 1.85; color: var(--color-text-body); margin-bottom: 4.5rem;">
            <?php echo $post['content']; ?>
        </div>

        <!-- Previous / Next Article Navigation -->
        <nav class="article-prev-next-nav" style="margin-bottom: 5rem;">
            <?php if ($prev_post): ?>
                <a href="<?php echo url('pages/blog-post.php?id=' . $prev_post['id']); ?>" class="prev-next-card prev">
                    <span class="prev-next-label"><i class="fa-solid fa-arrow-left"></i> Previous Article</span>
                    <h4 class="prev-next-title"><?php echo htmlspecialchars($prev_post['title']); ?></h4>
                </a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>

            <?php if ($next_post): ?>
                <a href="<?php echo url('pages/blog-post.php?id=' . $next_post['id']); ?>" class="prev-next-card next">
                    <span class="prev-next-label">Next Article <i class="fa-solid fa-arrow-right"></i></span>
                    <h4 class="prev-next-title"><?php echo htmlspecialchars($next_post['title']); ?></h4>
                </a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>
        </nav>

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
                <?php foreach ($related_posts as $rel): ?>
                    <a href="<?php echo url('pages/blog-post.php?id=' . $rel['id']); ?>" class="related-card" style="display: flex; flex-direction: column; background: var(--color-bg-card); border: 1px solid var(--color-gold-border); border-radius: var(--radius-md); overflow: hidden; text-decoration: none; height: 100%;">
                        <div class="related-card-img-wrapper" style="width: 100%; height: 180px; max-height: 180px; overflow: hidden; background: #08080c; flex-shrink: 0;">
                            <img src="<?php echo asset(str_replace('assets/', '', $rel['featured_image'])); ?>" alt="<?php echo htmlspecialchars($rel['title']); ?>" class="related-card-img" style="width: 100%; height: 180px; max-height: 180px; object-fit: cover; display: block;" loading="lazy">
                        </div>
                        <div class="related-card-body" style="padding: 1.25rem; display: flex; flex-direction: column; flex-grow: 1;">
                            <div class="related-card-category" style="font-size: 0.78rem; color: var(--color-gold-primary); font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem;">
                                <?php echo htmlspecialchars($rel['category']); ?> • <?php echo htmlspecialchars($rel['date']); ?>
                            </div>
                            <h3 class="related-card-title" style="font-family: var(--font-heading); font-size: 1.02rem; line-height: 1.4; color: var(--color-text-white); margin: 0 0 0.6rem; font-weight: 600; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($rel['title']); ?>
                            </h3>
                            <p class="related-card-excerpt" style="font-size: 0.85rem; color: var(--color-text-muted); line-height: 1.5; margin-bottom: 1.25rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($rel['excerpt']); ?>
                            </p>
                            <div class="related-card-link" style="margin-top: auto; color: var(--color-gold-primary); font-weight: 600; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 0.4rem;">
                                <span>Read Article</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>



            <!-- Explore All Articles Button -->
            <div style="text-align: center; margin-top: 3.5rem;">
                <a href="<?php echo url('pages/blog.php'); ?>" class="btn btn-gold">
                    <span>Explore All Articles</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>

    </article>
</main>

<?php
include __DIR__ . '/../includes/footer.php';
?>
