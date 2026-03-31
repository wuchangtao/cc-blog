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
                </div>
                <div class="article-content">
                    <?php the_content(); ?>
                </div>
            </article>
            <?php comments_template(); ?>
        <?php endwhile; ?>
    </div>
    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
