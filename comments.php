<?php
if (post_password_required()) return;
?>

<section class="comment-section">
    <h3 class="comment-title"><i class="fa-solid fa-comments"></i> 评论</h3>

    <?php if (have_comments()) : ?>
        <ul class="comment-list">
            <?php
            wp_list_comments([
                'callback' => 'simple_blog_comment_callback',
                'style' => 'ul'
            ]);
            ?>
        </ul>

        <?php the_comments_pagination([
            'prev_text' => '<i class="fa-solid fa-chevron-left"></i>',
            'next_text' => '<i class="fa-solid fa-chevron-right"></i>',
        ]); ?>

    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
        <p class="no-comments">评论已关闭</p>
    <?php endif; ?>

    <?php
    comment_form([
        'title_reply_before' => '<h3 class="comment-title"><i class="fa-solid fa-pen"></i> ',
        'title_reply_after' => '</h3>',
        'label_submit' => '提交评论',
        'submit_button' => '<button type="submit" class="btn">%4$s</button>',
    ]);
    ?>
</section>
