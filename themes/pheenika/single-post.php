<?php get_header(); ?>

<div class="container">
	<div class="content-sidebar-wrap has-boxed-child">
		<!-- Nội dung chính -->
		<div class="col-md-8">
			<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="breadcrumb te"> 
					<?php
					if ( function_exists('yoast_breadcrumb') ) {
						yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
					}
					?>

				</div>
				<header class="entry-header"><h1 class="entry-title"><?php the_title(); ?></h1></header>
				<div class="post-meta">
					<?php if( !get_field('tat_ngay_thang') ) : ?>
					<img width="20" height="20" src="/wp-content/uploads/2025/03/calendar.png"> 
					<span class="date-post"><?php the_date(); ?></span>
					<?php endif; ?>
				</div>
				<?php 
				// Lấy nội dung bài viết (không echo)
				$post_content = get_the_content();

				// Kiểm tra nếu có ít nhất 1 thẻ heading (h2, h3, h4...)
				if ( preg_match('/<h[2-6][^>]*>.*?<\/h[2-6]>/', $post_content) ) {
					echo do_shortcode('[toc]');
				}
				?>
				<div class="post-content">
					<?php the_content(); ?>
				</div>

				<div class="share-fb">
					<?php
					// Lấy URL của bài viết hiện tại
					$post_url = urlencode(get_permalink());
					$post_title = urlencode(get_the_title());
					$fb_share_url = "https://www.facebook.com/sharer/sharer.php?u=$post_url";
					?>

					<a class="share-btn" href="<?php echo $fb_share_url; ?>" target="_blank">
						Chia sẻ
						<span class="fb-icon">
							<img src="/wp-content/uploads/2025/03/facebook.png">
						</span>
					</a>
				</div>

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
					$comment_fields = array(
						'author' => '<div class="comment-form-author col-3">
                <label for="author">Họ và tên <span class="required">*</span></label>
                <input id="author" name="author" placeholder="Nhập tên" type="text" required />
            </div>',
						'email' => '<div class="comment-form-email col-3">
                <label for="email">Email <span class="required">*</span></label>
                <input id="email" name="email" placeholder="Nhập email" type="email" required />
            </div>',
						'phone' => '<div class="comment-form-phone col-3">
                <label for="phone">Số điện thoại <span class="required">*</span></label>
                <input id="phone" name="phone" placeholder="Số điện thoại" type="tel" required />
            </div>',
					);

					$comment_args = array(
						'fields'        => '<div class="comment-row">' . implode('', $comment_fields) . '</div>',
						'comment_field' => '<div class="comment-form-comment">
            <div class="title-cmt" for="comment"><label class="title-cmt" for="comment">BÀI VIẾT NÀY CÓ HỮU ÍCH KHÔNG ?</label> ' . kk_star_ratings() . '</div>
            <textarea id="comment" name="comment" placeholder="Thêm bình luận..." required></textarea>
        </div>',
						'label_submit'  => 'Gửi bình luận',
					);

					?>

					<div class="row-cmt">
						<?php comment_form($comment_args); ?>
					</div>
				</div>
				<?php echo do_shortcode('[related_cat]'); ?>
			</article>
			<?php endwhile; endif; ?>
		</div>

		<!-- Sidebar bên phải -->
		<div class="col-md-4">
			<?php get_sidebar(); ?>
		</div>
	</div>
</div>

<?php get_footer(); ?>