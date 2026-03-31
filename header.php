<!DOCTYPE html>
<html lang="<?php language_attributes(); ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<!-- 导航栏 -->
<header id="navbar" class="navbar">
    <div class="container">
        <div class="navbar-inner">
            <!-- Logo -->
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <i class="fa-solid fa-feather"></i>
                <span><?php bloginfo('name'); ?></span>
            </a>

            <!-- 桌面端导航菜单 -->
            <nav class="desktop-nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'items_wrap'     => '%3$s',
                    'fallback_cb'    => function() {
                        echo '<a href="' . esc_url(home_url('/')) . '" class="current-menu-item">' . esc_html__('首页', 'simple-blog') . '</a>';
                        echo '<a href="' . esc_url(admin_url('nav-menus.php')) . '">' . esc_html__('设置菜单', 'simple-blog') . '</a>';
                    },
                ));
                ?>
            </nav>

            <!-- 导航按钮 -->
            <div class="nav-actions">
                <button id="menuBtn" class="icon-btn menu-btn" aria-label="<?php esc_attr_e('菜单', 'simple-blog'); ?>">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- 移动端导航菜单 -->
    <div id="mobileMenu" class="mobile-menu container">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'fallback_cb'    => function() {
                echo '<a href="' . esc_url(home_url('/')) . '" class="current-menu-item">' . esc_html__('首页', 'simple-blog') . '</a>';
                echo '<a href="' . esc_url(admin_url('nav-menus.php')) . '">' . esc_html__('设置菜单', 'simple-blog') . '</a>';
            },
        ));
        ?>
    </div>
</header>

<!-- 主内容区开始 -->
<main class="container" style="margin-top: 85px;">
