</main>
<!-- 主内容区结束 -->

<!-- 页脚 -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div>
                <div class="footer-logo">
                    <i class="fa-solid fa-feather"></i>
                    <span><?php bloginfo('name'); ?></span>
                </div>
                <p class="footer-desc"><?php bloginfo('description'); ?></p>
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
                        if ($url) {
                            echo '<a href="' . esc_url($url) . '" class="social-link" target="_blank" rel="noopener noreferrer"><i class="' . esc_attr($icon) . '"></i></a>';
                        }
                    }
                    ?>
                </div>
            </div>

            <div>
                <h4 class="footer-nav-title"><?php esc_html_e('快速导航', 'simple-blog'); ?></h4>
                <ul class="footer-nav-list">
                    <?php
                    wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'items_wrap'     => '%3$s',
                            'fallback_cb'    => function () {
                                echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('首页', 'simple-blog') . '</a></li>';
                                echo '<li><a href="' . esc_url(admin_url('nav-menus.php')) . '">' . esc_html__('设置菜单', 'simple-blog') . '</a></li>';
                            },
                    ));
                    ?>
                </ul>
            </div>

            <div>
                <h4 class="footer-nav-title"><?php esc_html_e('搜索内容', 'simple-blog'); ?></h4>
                <p class="footer-desc"><?php esc_html_e('输入关键字，搜索相关内容', 'simple-blog'); ?></p>
                <form class="subscribe-form" action="<?php echo esc_url(home_url('/')); ?>" method="get">
                    <input type="search" name="s" value="<?php echo get_search_query(); ?>" class="subscribe-input" required>
                    <button type="submit" class="subscribe-btn"><?php esc_html_e('搜索', 'simple-blog'); ?></button>
                </form>
            </div>
        </div>

        <div class="footer-copyright">
            <p><?php echo esc_html(get_theme_mod('simple_blog_copyright')); ?></p>
            <p>
                <a href="https://beian.miit.gov.cn"><?php echo esc_html(get_theme_mod('simple_blog_ICP')); ?></a>
                <?php if(get_theme_mod('simple_blog_gongan')):?>
                    <span>&emsp;</span>
                    <img style="display: inline;height: 1em;vertical-align: middle;" src="https://beian.mps.gov.cn/web/assets/logo01.6189a29f.png" alt="">
                    <a href="https://beian.mps.gov.cn/#/query/webSearch?code=<?php preg_match('/备(.*?)号/',get_theme_mod('simple_blog_gongan'),$match);echo $match[1]??''; ?>"><?php echo esc_html(get_theme_mod('simple_blog_gongan')); ?></a>
                <?php endif;?>
            </p>

        </div>
    </div>
</footer>

<!-- 回到顶部按钮 -->
<button id="backToTop" class="back-to-top" aria-label="<?php esc_attr_e('回到顶部', 'simple-blog'); ?>">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- 主题交互脚本 -->
<script>
    // 移动端菜单切换
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuIcon = menuBtn.querySelector('i');

    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
        menuIcon.classList.toggle('fa-bars');
        menuIcon.classList.toggle('fa-xmark');
    });

    // 导航栏滚动效果
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('navbar-scrolled', window.scrollY > 50);
    });

    // 回到顶部按钮
    const backToTopBtn = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
        backToTopBtn.classList.toggle('show', window.scrollY > 300);
    });
    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({top: 0, behavior: 'smooth'});
    });

    // 锚点平滑滚动
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({behavior: 'smooth'});
            }
        });
    });
</script>

<?php wp_footer(); ?>
</body>
</html>
