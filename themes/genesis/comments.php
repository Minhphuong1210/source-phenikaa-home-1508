<?php
if (post_password_required()) {
    return;
}
?>
<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php printf('%s bình luận', get_comments_number()); ?>
        </h2>
        <ul class="comment-list">
            <?php
            wp_list_comments(array(
                'style'      => 'ul',
                'short_ping' => true,
            ));
            ?>
        </ul>
    <?php endif; ?>

    <?php
    // Chỉnh sửa form bình luận
    $comment_fields = array(
        'author' => '<p class="comment-form-author">
            <label for="author">Họ và tên <span class="required">*</span></label>
            <input id="author" name="author" type="text" required />
        </p>',
        'email' => '<p class="comment-form-email">
            <label for="email">Email <span class="required">*</span></label>
            <input id="email" name="email" type="email" required />
        </p>',
        'phone' => '<p class="comment-form-phone">
            <label for="phone">Số điện thoại <span class="required">*</span></label>
            <input id="phone" name="phone" type="tel" required />
        </p>'
    );

    $comment_args = array(
        'fields'        => $comment_fields,
        'comment_field' => '<p class="comment-form-comment">
            <label for="comment">Nội dung bình luận</label>
            <textarea id="comment" name="comment" required></textarea>
        </p>',
        'title_reply'   => 'Để lại bình luận',
        'label_submit'  => 'Gửi bình luận'
    );

    comment_form($comment_args);
    ?>
</div>
