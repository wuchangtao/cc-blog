<?php
get_header();
simple_blog_breadcrumb();
?>

<div class="content-wrapper">
    <div class="article-main" style="width: 100%">
        <article class="article-card" style="text-align: center;">
            <h1 style="font-size: 8rem;color: var(--primary)">404</h1>
            <p style="font-size: 1.5rem;font-weight:500;color: var(--dark-text);">页面走丢了</p>
            <p style="font-size: 1rem;color: var(--secondary);padding-top: 20px;">
                你访问的页面不存在、已被移动或删除，请检查链接后重试。</p>
            <div class="btn-container" style="margin-top: 20px;">
                <button class="btn btn-border" type="button" onclick="history.back()">返回上一页</button>
                <a class="btn" href="/">返回首页</a>
            </div>
        </article>
    </div>
</div>

<?php get_footer(); ?>
