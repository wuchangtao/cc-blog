<?php
/**
 * 首页模板
 * @package simple-blog
 */

get_header();
?>

    <!-- 英雄区 -->
    <section class="hero">
        <h1><?php echo esc_html(get_theme_mod('simple_blog_hero_title', '分享技术，记录生活')); ?></h1>
        <p><?php echo esc_html(get_theme_mod('simple_blog_hero_desc', '这里是我的个人博客，专注于PHP开发、技术实践与生活感悟，用文字沉淀思考，用分享传递价值')); ?></p>
        <div class="search-box">
            <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
                <input type="search" class="search-input" placeholder="<?php esc_attr_e('搜索文章...', 'simple-blog'); ?>" name="s" value="<?php echo get_search_query(); ?>">
                <button type="submit" class="search-btn" aria-label="<?php esc_attr_e('搜索', 'simple-blog'); ?>">
                    <i class="fa-solid fa-search"></i>
                </button>
            </form>
        </div>
    </section>

    <!-- 内容布局 -->
    <div class="content-wrapper">
        <!-- 文章列表 -->
        <div class="post-list">
<!--            <h2 class="section-title">-->
<!--                <i class="fa-solid fa-newspaper"></i>-->
<!--                --><?php //esc_html_e('最新文章', 'simple-blog'); ?>
<!--            </h2>-->

            <!-- 文章卡片列表 -->
            <div class="post-cards">
                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <article class="post-card">
                        <div class="post-card-image">
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('simple-blog-card', array('alt' => get_the_title(), 'loading' => 'lazy')); ?>
                                <?php else : ?>
                                    <img src="https://picsum.photos/seed/<?php the_ID(); ?>/400/300.jpg" alt="<?php the_title_attribute(); ?>" loading="lazy">
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="post-card-content">
                            <div class="post-meta">
                                <?php $category = get_the_category(); if ($category) : ?>
                                    <a href="<?php echo esc_url(get_category_link($category[0]->term_id)); ?>" class="post-category"><?php echo esc_html($category[0]->name); ?></a>
                                <?php endif; ?>
                                <span class="post-meta-text"><?php echo get_the_date('Y-m-d'); ?></span>
                                <span class="post-meta-text"><i class="fa-regular fa-clock"></i> <?php echo esc_html(ceil(str_word_count(get_the_content()) / 500)); ?><?php esc_html_e('分钟阅读', 'simple-blog'); ?></span>
                            </div>
                            <h3 class="post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <p class="post-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 120); ?>
                            </p>
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                <?php esc_html_e('阅读全文', 'simple-blog'); ?> <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php endwhile; else : ?>
                    <div class="post-card">
                        <div class="post-card-content">
                            <h3 class="post-title"><?php esc_html_e('暂无文章', 'simple-blog'); ?></h3>
                            <p class="post-excerpt"><?php esc_html_e('当前暂无发布的文章，请稍后再来查看。', 'simple-blog'); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 分页 -->
            <?php simple_blog_pagination(); ?>
        </div>

        <!-- 侧边栏 -->
        <?php get_sidebar(); ?>
    </div>

<?php
get_footer();
