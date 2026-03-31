<?php
get_header();
?>

<section class="category-header">
    <h1 class="category-title"><?php the_archive_title(); ?></h1>
    <?php if (the_archive_description()) : ?>
        <div class="category-desc"><?php the_archive_description(); ?></div>
    <?php endif; ?>
</section>

<div class="content-wrapper">
    <div class="post-list">
        <h2 class="section-title">
            <i class="fa-solid fa-list"></i>
            <?php the_archive_title(); ?>
        </h2>

        <div class="post-cards">
            <?php if (have_posts()) :
                while (have_posts()) : the_post(); ?>
                    <article class="post-card">
                        <div class="post-card-image">
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('simple-blog-card'); ?>
                                <?php else : ?>
                                    <img src="https://picsum.photos/seed/<?php the_ID(); ?>/400/300.jpg" alt="">
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="post-card-content">
                            <div class="post-meta">
                                <?php $category = get_the_category(); if ($category) : ?>
                                    <a href="<?php echo get_category_link($category[0]->term_id); ?>" class="post-category"><?php echo $category[0]->name; ?></a>
                                <?php endif; ?>
                                <span class="post-meta-text"><?php the_date('Y-m-d'); ?></span>
                            </div>
                            <h3 class="post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <p class="post-excerpt"><?php the_excerpt(); ?></p>
                            <a href="<?php the_permalink(); ?>" class="read-more">阅读全文 <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php endwhile;
            else : ?>
                <div class="post-card">
                    <div class="post-card-content">
                        <h3 class="post-title">暂无内容</h3>
                        <p class="post-excerpt">该分类下暂无文章。</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php simple_blog_pagination(); ?>
    </div>

    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
