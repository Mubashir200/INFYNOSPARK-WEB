<?php
/**
 * INFYNOSPARK TECHNOLOGIES - Technical Insights & Enterprise Blog
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/blog-data.php';

$selected_category = isset($_GET['category']) ? trim($_GET['category']) : 'All';
$current_page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Get filtered & paginated posts
$filtered_posts = get_filtered_blog_posts($selected_category);
$pagination_data = get_paginated_blog_posts($filtered_posts, $current_page_num, 6);
$posts = $pagination_data['posts'];
$total_pages = $pagination_data['total_pages'];
$current_page_num = $pagination_data['current_page'];

$page_title = "Blog & Insights — Enterprise Tech, AI & Cloud Engineering";
$page_description = "Read technical insights, system architecture deep dives, AI research, and cybersecurity analysis from the INFYNOSPARK engineering team.";
$current_page = "blog";

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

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
                            <?php
                            $categories = get_blog_categories();
                            $all_posts = get_all_blog_posts();
                            foreach ($categories as $cat):
                                $cat_count = ($cat === 'All') ? count($all_posts) : count(get_filtered_blog_posts($cat));
                                $is_active = (strcasecmp($selected_category, $cat) === 0) ? 'active' : '';
                                $cat_url = url('pages/blog.php') . ($cat === 'All' ? '' : '?category=' . urlencode($cat));
                            ?>
                                <li>
                                    <a href="<?php echo $cat_url; ?>" class="blog-category-link <?php echo $is_active; ?>">
                                        <span><?php echo htmlspecialchars($cat); ?></span>
                                        <span class="blog-category-count"><?php echo $cat_count; ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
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
                    <?php if (empty($posts)): ?>
                        <div class="glass-card" style="padding: 4rem 2rem; text-align: center;">
                            <i class="fa-solid fa-folder-open" style="font-size: 3rem; color: var(--color-gold-primary); margin-bottom: 1rem;"></i>
                            <h3 style="color: var(--color-text-white); font-size: 1.3rem;">No Articles Found</h3>
                            <p style="color: var(--color-text-muted); margin-bottom: 1.5rem;">There are no published articles under the selected category at this time.</p>
                            <a href="<?php echo url('pages/blog.php'); ?>" class="btn btn-gold">
                                <span>View All Articles</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Blog Post Cards Grid (6 Cards Per Page) -->
                        <div class="blog-post-card-grid">
                            <?php foreach ($posts as $post): ?>
                                <article class="blog-post-card">
                                    <a href="<?php echo url('pages/blog-post.php?id=' . $post['id']); ?>" class="blog-post-thumb">
                                        <img src="<?php echo asset(str_replace('assets/', '', $post['featured_image'])); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" loading="lazy">
                                    </a>
                                    <div class="blog-post-content">
                                        <div class="blog-post-meta">
                                            <span class="blog-card-category" style="margin-bottom: 0;"><?php echo htmlspecialchars($post['category']); ?></span>
                                            <span>•</span>
                                            <span><i class="fa-regular fa-calendar"></i> <?php echo htmlspecialchars($post['date']); ?></span>
                                        </div>
                                        <h3 class="blog-post-title">
                                            <a href="<?php echo url('pages/blog-post.php?id=' . $post['id']); ?>">
                                                <?php echo htmlspecialchars($post['title']); ?>
                                            </a>
                                        </h3>
                                        <p class="blog-post-excerpt">
                                            <?php echo htmlspecialchars($post['excerpt']); ?>
                                        </p>
                                        <a href="<?php echo url('pages/blog-post.php?id=' . $post['id']); ?>" class="blog-post-link">
                                            <span>Read More</span>
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <!-- PHP Pagination Bar -->
                        <?php if ($total_pages > 1): ?>
                            <nav class="blog-pagination" aria-label="Blog pagination">
                                <!-- Previous Button -->
                                <?php if ($pagination_data['has_prev']): ?>
                                    <?php 
                                    $prev_page = $current_page_num - 1;
                                    $prev_url = url('pages/blog.php') . '?page=' . $prev_page . ($selected_category !== 'All' ? '&category=' . urlencode($selected_category) : '');
                                    ?>
                                    <a href="<?php echo $prev_url; ?>" class="pagination-btn">
                                        <i class="fa-solid fa-chevron-left" style="margin-right: 0.4rem;"></i> Previous
                                    </a>
                                <?php endif; ?>

                                <!-- Page Number Links -->
                                <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                                    <?php 
                                    $p_url = url('pages/blog.php') . '?page=' . $p . ($selected_category !== 'All' ? '&category=' . urlencode($selected_category) : '');
                                    $is_curr = ($p === $current_page_num) ? 'active' : '';
                                    ?>
                                    <a href="<?php echo $p_url; ?>" class="pagination-btn <?php echo $is_curr; ?>">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endfor; ?>

                                <!-- Next Button -->
                                <?php if ($pagination_data['has_next']): ?>
                                    <?php 
                                    $next_page = $current_page_num + 1;
                                    $next_url = url('pages/blog.php') . '?page=' . $next_page . ($selected_category !== 'All' ? '&category=' . urlencode($selected_category) : '');
                                    ?>
                                    <a href="<?php echo $next_url; ?>" class="pagination-btn">
                                        Next <i class="fa-solid fa-chevron-right" style="margin-left: 0.4rem;"></i>
                                    </a>
                                <?php endif; ?>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>
</main>

<?php
include __DIR__ . '/../includes/footer.php';
?>
