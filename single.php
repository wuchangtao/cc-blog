<?php
get_header();
simple_blog_breadcrumb();
?>

<div class="content-wrapper">
    <div class="article-main">
        <?php while (have_posts()) : the_post(); ?>
            <article class="article-card">
                <div class="article-header">
                    <h1 class="article-title"><?php the_title(); ?></h1>
                    <div class="post-meta">
                        <?php $category = get_the_category(); if ($category) : ?>
                            <a href="<?php echo get_category_link($category[0]->term_id); ?>" class="post-category"><?php echo $category[0]->name; ?></a>
                        <?php endif; ?>
                        <span class="post-meta-text"><?php the_date('Y-m-d'); ?></span>
                        <span class="post-meta-text"><?php echo simple_blog_get_post_views(); ?> 阅读</span>
                    </div>
                </div>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="article-cover">
                        <?php the_post_thumbnail('simple-blog-cover', ['alt' => get_the_title()]); ?>
                    </div>
                <?php endif; ?>

                <div class="article-content">
                    <?php the_content(); ?>
                </div>

                <div class="article-footer">
                    <?php the_tags('<div class="article-tags">', '', '</div>'); ?>
                </div>
            </article>

            <div class="post-navigation">
                <div class="post-nav-item prev">
                    <div class="post-nav-label"><i class="fa-solid fa-angle-left"></i> 上一篇</div>
                    <?php previous_post_link('%link', '%title'); ?>
                </div>
                <div class="post-nav-item next">
                    <div class="post-nav-label">下一篇 <i class="fa-solid fa-angle-right"></i></div>
                    <?php next_post_link('%link', '%title'); ?>
                </div>
            </div>

            <?php comments_template(); ?>
        <?php endwhile; ?>
    </div>

    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
