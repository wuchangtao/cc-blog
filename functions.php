<?php
/**
 * 极简博客主题功能配置
 * @package simple-blog
 */

// 禁止直接访问
if (!defined('ABSPATH')) {
    exit;
}

// 主题初始化
add_action('after_setup_theme', 'simple_blog_setup');
function simple_blog_setup() {
    // 加载主题翻译
    load_theme_textdomain('simple-blog', get_template_directory() . '/languages');

    // 自动添加标题标签
    add_theme_support('title-tag');

    // 支持特色图片
    add_theme_support('post-thumbnails');
    add_image_size('simple-blog-card', 400, 300, true); // 文章卡片缩略图
    add_image_size('simple-blog-cover', 1200, 600, true); // 文章封面图

    // 注册导航菜单
    register_nav_menus(array(
        'primary' => esc_html__('主导航', 'simple-blog'),
        'footer' => esc_html__('页脚导航', 'simple-blog'),
    ));

    // HTML5支持
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // 自动feed链接
    add_theme_support('automatic-feed-links');
}

// 引入样式和脚本
add_action('wp_enqueue_scripts', 'simple_blog_scripts');
function simple_blog_scripts() {
    // 引入Font Awesome图标库
    wp_enqueue_style('font-awesome', 'https://gcore.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.2.0/css/all.min.css', array(), '7.2.0');

    // 引入主题主样式
    wp_enqueue_style('simple-blog-style', get_stylesheet_uri(), array(), '1.0');

    // 引入主题交互脚本
    wp_enqueue_script('simple-blog-script', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true);
}

// 注册侧边栏小工具区域
add_action('widgets_init', 'simple_blog_widgets_init');
function simple_blog_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('博客侧边栏', 'simple-blog'),
        'id'            => 'blog-sidebar',
        'description'   => esc_html__('显示在博客首页、分类页、详情页的侧边栏', 'simple-blog'),
        'before_widget' => '<div class="sidebar-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title"><i class="fa-solid fa-cube"></i>',
        'after_title'   => '</h3>',
    ));
}

// 面包屑导航函数
function simple_blog_breadcrumb() {
    if (!is_front_page()) {
        echo '<div class="breadcrumb">';
        echo '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('首页', 'simple-blog') . '</a>';
        echo '<span class="separator">/</span>';

        if (is_category() || is_single()) {
            $category = get_the_category();
            if ($category) {
                $first_cat = $category[0];
                echo '<a href="' . esc_url(get_category_link($first_cat->term_id)) . '">' . esc_html($first_cat->name) . '</a>';
                echo '<span class="separator">/</span>';
            }
            if (is_single()) {
                echo '<span class="current">' . get_the_title() . '</span>';
            } else {
                echo '<span class="current">' . single_cat_title('', false) . '</span>';
            }
        } elseif (is_tag()) {
            echo '<span class="current">' . esc_html__('标签：', 'simple-blog') . single_tag_title('', false) . '</span>';
        } elseif (is_archive()) {
            echo '<span class="current">' . get_the_archive_title() . '</span>';
        } elseif (is_page()) {
            echo '<span class="current">' . get_the_title() . '</span>';
        } elseif (is_search()) {
            echo '<span class="current">' . esc_html__('搜索结果：', 'simple-blog') . get_search_query() . '</span>';
        } elseif (is_404()) {
            echo '<span class="current">' . esc_html__('页面不存在', 'simple-blog') . '</span>';
        }

        echo '</div>';
    }
}

// 自定义分页函数
function simple_blog_pagination() {
    global $wp_query;
    $big = 999999999;

    $paginate = paginate_links(array(
        'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format'    => '?paged=%#%',
        'current'   => max(1, get_query_var('paged')),
        'total'     => $wp_query->max_num_pages,
        'type'      => 'array',
        'prev_text' => '<i class="fa-solid fa-chevron-left"></i>',
        'next_text' => '<i class="fa-solid fa-chevron-right"></i>',
    ));

    if ($paginate) {
        echo '<div class="pagination">';
        foreach ($paginate as $page) {
            if (strpos($page, 'current') !== false) {
                echo str_replace('page-numbers', 'page-item current', $page);
            } else {
                echo str_replace('page-numbers', 'page-item', $page);
            }
        }
        echo '</div>';
    }
}

// 自定义评论列表回调
function simple_blog_comment_callback($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    ?>
    <li <?php comment_class('comment-item'); ?> id="comment-<?php comment_ID(); ?>">
        <div class="comment-header">
            <?php echo get_avatar($comment, 40, '', '', array('class' => 'comment-avatar')); ?>
            <div class="comment-info">
                <div class="comment-author"><?php echo get_comment_author_link(); ?></div>
                <div class="comment-time">
                    <?php echo get_comment_date('Y-m-d H:i'); ?>
                </div>
            </div>
        </div>
        <div class="comment-content">
            <?php if ($comment->comment_approved == '0') : ?>
                <p class="comment-awaiting-moderation"><?php esc_html_e('您的评论正在等待审核', 'simple-blog'); ?></p>
            <?php endif; ?>
            <?php comment_text(); ?>
        </div>
        <div class="comment-reply">
            <?php
            comment_reply_link(array_merge($args, array(
                'depth'     => $depth,
                'max_depth' => $args['max_depth'],
                'before'    => '',
                'after'     => '',
            )));
            ?>
        </div>
    </li>
    <?php
}

// 后台自定义配置（外观-自定义）
add_action('customize_register', 'simple_blog_customize_register');
function simple_blog_customize_register($wp_customize) {
    // 1. 首页设置面板
    $wp_customize->add_panel('simple_blog_home_settings', array(
        'title'       => esc_html__('首页设置', 'simple-blog'),
        'priority'    => 10,
    ));

    // 英雄区设置
    $wp_customize->add_section('simple_blog_hero_section', array(
        'title'       => esc_html__('英雄区设置', 'simple-blog'),
        'panel'       => 'simple_blog_home_settings',
    ));

    // 英雄区标题
    $wp_customize->add_setting('simple_blog_hero_title', array(
        'default'     => '分享技术，记录生活',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('simple_blog_hero_title', array(
        'label'       => esc_html__('英雄区主标题', 'simple-blog'),
        'section'     => 'simple_blog_hero_section',
        'type'        => 'text',
    ));

    // 英雄区描述
    $wp_customize->add_setting('simple_blog_hero_desc', array(
        'default'     => '这里是我的个人博客，专注于PHP开发、技术实践与生活感悟，用文字沉淀思考，用分享传递价值',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('simple_blog_hero_desc', array(
        'label'       => esc_html__('英雄区描述', 'simple-blog'),
        'section'     => 'simple_blog_hero_section',
        'type'        => 'textarea',
    ));

    // 2. 博主信息设置
    $wp_customize->add_section('simple_blog_author_section', array(
        'title'       => esc_html__('博主信息设置', 'simple-blog'),
        'priority'    => 20,
    ));

    // 博主头像
    $wp_customize->add_setting('simple_blog_author_avatar', array(
        'default'     => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'simple_blog_author_avatar', array(
        'label'       => esc_html__('博主头像', 'simple-blog'),
        'section'     => 'simple_blog_author_section',
    )));

    // 博主昵称
    $wp_customize->add_setting('simple_blog_author_name', array(
        'default'     => '博主昵称',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('simple_blog_author_name', array(
        'label'       => esc_html__('博主昵称', 'simple-blog'),
        'section'     => 'simple_blog_author_section',
        'type'        => 'text',
    ));

    // 博主简介
    $wp_customize->add_setting('simple_blog_author_desc', array(
        'default'     => 'PHP开发工程师 | 技术分享博主 | 热爱代码与生活',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('simple_blog_author_desc', array(
        'label'       => esc_html__('博主简介', 'simple-blog'),
        'section'     => 'simple_blog_author_section',
        'type'        => 'textarea',
    ));

    // 社交链接
    $socials = array(
        'github'   => 'GitHub',
        'juejin'   => '掘金',
        'zhihu'    => '知乎',
        'weixin'   => '微信',
        'gitee'    => '码云',
        'tiktok'   => '抖音',
        'bilibili' => 'B站',
        'qq'       => 'QQ',
        'weibo'    => '微博',
    );
    foreach ($socials as $key => $label) {
        $wp_customize->add_setting('simple_blog_social_' . $key, array(
            'default'     => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control('simple_blog_social_' . $key, array(
            'label'       => sprintf(esc_html__('%s链接', 'simple-blog'), $label),
            'section'     => 'simple_blog_author_section',
            'type'        => 'url',
        ));
    }

    // 3. 主题样式设置
    $wp_customize->add_section('simple_blog_style_section', array(
        'title'       => esc_html__('主题样式设置', 'simple-blog'),
        'priority'    => 30,
    ));

    // 主题主色
    $wp_customize->add_setting('simple_blog_primary_color', array(
        'default'     => '#165DFF',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'simple_blog_primary_color', array(
        'label'       => esc_html__('主题主色调', 'simple-blog'),
        'section'     => 'simple_blog_style_section',
    )));

    // 4. 页脚设置
    $wp_customize->add_section('simple_blog_footer_section', array(
        'title'       => esc_html__('页脚设置', 'simple-blog'),
        'priority'    => 40,
    ));

    // 版权信息
    $wp_customize->add_setting('simple_blog_copyright', array(
        'default'     => '© 2026 辰辰的笔记 All Rights Reserved. 保留所有权利',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('simple_blog_copyright', array(
        'label'       => esc_html__('页脚版权信息', 'simple-blog'),
        'section'     => 'simple_blog_footer_section',
        'type'        => 'text',
    ));

    // ICP备案
    $wp_customize->add_setting('simple_blog_ICP', array(
            'default'     => '*ICP备**********号',
            'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('simple_blog_ICP', array(
            'label'       => esc_html__('ICP备案号', 'simple-blog'),
            'section'     => 'simple_blog_footer_section',
            'type'        => 'text',
    ));

    // 公安备案
    $wp_customize->add_setting('simple_blog_gongan', array(
            'default'     => '*公网安备**************号',
            'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('simple_blog_gongan', array(
            'label'       => esc_html__('公安备案号', 'simple-blog'),
            'section'     => 'simple_blog_footer_section',
            'type'        => 'text',
    ));
}

// 输出自定义主题色
add_action('wp_head', 'simple_blog_custom_color');
function simple_blog_custom_color() {
    $primary_color = get_theme_mod('simple_blog_primary_color', '#165DFF');
    if ($primary_color) {
        echo '<style>:root { --primary: ' . esc_attr($primary_color) . '; }</style>';
    }
}

// 自定义文章阅读量统计
function simple_blog_get_post_views($post_id = 0) {
    $post_id = $post_id ? $post_id : get_the_ID();
    $count_key = 'simple_blog_post_views';
    $count = get_post_meta($post_id, $count_key, true);
    return $count ? $count : '0';
}

function simple_blog_set_post_views() {
    global $post;
    if (is_single() && $post) {
        $post_id = $post->ID;
        $count_key = 'simple_blog_post_views';
        $count = get_post_meta($post_id, $count_key, true);
        if ($count === '') {
            update_post_meta($post_id, $count_key, '1');
        } else {
            update_post_meta($post_id, $count_key, (string)($count + 1));
        }
    }
}
add_action('wp_head', 'simple_blog_set_post_views');

// 移除头部冗余代码
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

// 禁止WordPress自动缩放大图片
add_filter('big_image_size_threshold', '__return_false');

// 搜索结果只显示文章
add_filter('pre_get_posts', 'simple_blog_search_filter');
function simple_blog_search_filter($query) {
    if ($query->is_search() && !$query->is_admin()) {
        $query->set('post_type', 'post');
    }
    return $query;
}

// 标签链接适配主题样式
add_filter('wp_tag_cloud', 'simple_blog_tag_cloud_filter');
function simple_blog_tag_cloud_filter($tags) {
    $tags = str_replace('wp-tag-cloud', 'tag-cloud', $tags);
    $tags = str_replace('tag-link-', 'tag-item tag-link-', $tags);
    return $tags;
}

// 文章标签适配主题样式
add_filter('the_tags', 'simple_blog_the_tags_filter');
function simple_blog_the_tags_filter($tags) {
    $tags = str_replace('<a href=', '<a class="tag-item" href=', $tags);
    return $tags;
}
