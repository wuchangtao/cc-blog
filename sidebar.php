<?php
/**
 * 公共侧边栏模板
 * @package simple-blog
 */
?>

<aside class="sidebar">
    <!-- 博主信息模块 -->
    <div class="sidebar-widget author-widget">
        <?php
        $avatar = get_theme_mod('simple_blog_author_avatar', '');
        $name = get_theme_mod('simple_blog_author_name', '辰辰');
        $desc = get_theme_mod('simple_blog_author_desc', 'PHP开发工程师 | 技术分享博主 | 热爱代码与生活');
        ?>
        <img src="<?php echo esc_url($avatar ? $avatar : 'https://picsum.photos/seed/avatar/200/200.jpg'); ?>" alt="<?php echo esc_attr($name); ?>" class="author-avatar">
        <h3 class="author-name"><?php echo esc_html($name); ?></h3>
        <p class="author-desc"><?php echo esc_html($desc); ?></p>
        <div class="social-links">
            <?php
            $socials = array(
                'github'   => 'fa-brands fa-github',
                'juejin'   => 'fa-brands fa-js',
                'zhihu'    => 'fa-brands fa-zhihu',
                'weixin'   => 'fa-brands fa-weixin',
                'gitee'    => 'fa-brands fa-gitee',
                'tiktok'   => 'fa-brands fa-tiktok',
                'bilibili' => 'fa-brands fa-bilibili',
                'qq'       => 'fa-brands fa-qq',
                'weibo'    => 'fa-brands fa-weibo',
            );
            foreach ($socials as $key => $icon) {
                $url = get_theme_mod('simple_blog_social_' . $key, '#');
                if ($url && $url !== '#') {
                    echo '<a href="' . esc_url($url) . '" class="social-link" target="_blank" rel="noopener noreferrer"><i class="' . esc_attr($icon) . '"></i></a>';
                }
            }
            ?>
        </div>
    </div>

    <!-- 文章分类模块 -->
    <?php if (get_categories()) : ?>
        <div class="sidebar-widget">
            <h3 class="widget-title"><i class="fa-solid fa-folder"></i><?php esc_html_e('文章分类', 'simple-blog'); ?></h3>
            <ul class="category-list">
                <?php
                wp_list_categories(array(
                    'title_li' => '',
                    'show_count' => 1,
                    'walker' => new class extends Walker_Category {
                        function start_el(&$output, $category, $depth = 0, $args = array(), $id = 0) {
                            $link = '<a href="' . esc_url(get_category_link($category->term_id)) . '">';
                            $link .= '<span class="category-name">' . esc_html($category->name) . '</span>';
                            $link .= '<span class="category-count">' . esc_html($category->count) . '</span>';
                            $link .= '</a>';
                            $output .= '<li class="category-item">' . $link . '</li>';
                        }
                    }
                ));
                ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- 热门文章模块 -->
    <div class="sidebar-widget">
        <h3 class="widget-title"><i class="fa-solid fa-fire"></i><?php esc_html_e('热门文章', 'simple-blog'); ?></h3>
        <ul class="hot-post-list">
            <?php
            $hot_posts = new WP_Query(array(
                'posts_per_page' => 5,
                'meta_key' => 'simple_blog_post_views',
                'orderby' => 'meta_value_num',
                'order' => 'DESC',
                'ignore_sticky_posts' => 1
            ));
            $num = 1;
            while ($hot_posts->have_posts()) : $hot_posts->the_post();
                ?>
                <li class="hot-post-item">
                    <div class="hot-post-num"><?php echo $num++; ?></div>
                    <div>
                        <h4 class="hot-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                        <div class="hot-post-views"><?php echo simple_blog_get_post_views(); ?> <?php esc_html_e('阅读', 'simple-blog'); ?></div>
                    </div>
                </li>
            <?php endwhile; wp_reset_postdata(); ?>
        </ul>
    </div>

    <!-- 标签云模块 -->
    <?php if (get_tags()) : ?>
        <div class="sidebar-widget">
            <h3 class="widget-title"><i class="fa-solid fa-tags"></i><?php esc_html_e('标签云', 'simple-blog'); ?></h3>
            <?php wp_tag_cloud(array(
                'smallest' => 12,
                'largest'  => 12,
                'unit'     => 'px',
                'number'   => 20
            )); ?>
        </div>
    <?php endif; ?>

    <!-- 自定义小工具 -->
    <?php dynamic_sidebar('blog-sidebar'); ?>
</aside>
