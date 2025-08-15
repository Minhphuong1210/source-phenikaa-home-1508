<?php get_header(); ?>

<div class="container text-center page-404">
	<div class="img-404">
		<img src="/wp-content/uploads/2025/03/image.svg" alt="">	
	</div>
	<h1 class="title-page">Không tìm thấy đường dẫn này</h1>
	<p class="pls">Vui lòng kiểm tra lại!</p>

	<div class="row-2">
		<div class="col-6 col-search">
			<form class="search-form" itemprop="potentialAction" itemscope="" itemtype="https://schema.org/SearchAction" method="get" action="https://phenikaa.khoweb.top/" role="search"><label class="search-form-label screen-reader-text" for="searchform-67cb0880252c58.96547414">Search this website</label><input class="search-form-input" type="search" itemprop="query-input" name="s" id="searchform-67cb0880252c58.96547414" placeholder="Tìm kiếm... "><input class="search-form-submit" type="submit" value="Search"><meta itemprop="target" content="https://phenikaa.khoweb.top/?s={s}"></form>
		</div>
		<div class="col-6">
			<a href="<?php echo home_url(); ?>" class="btn btn-primary">Về trang chủ</a>
		</div>
	</div>

	<div class="post-relate">
		<?php
		// Lấy 3 bài viết mới nhất
		$args = array(
			'post_type'      => 'post', // Lấy bài viết từ post type "post"
			'posts_per_page' => 3,      // Số lượng bài viết hiển thị
			'orderby'        => 'date', // Sắp xếp theo ngày đăng
			'order'          => 'DESC'  // Hiển thị bài viết mới nhất trước
		);

		$query = new WP_Query($args);

		if ($query->have_posts()) : ?>
		<div class="related-posts">
			<h2 class="error-title">Có thể bạn quan tâm</h2>
			<div class="posts-list">
				<?php while ($query->have_posts()) : $query->the_post(); ?>
				<div class="post-item">
					<a href="<?php the_permalink(); ?>">
						<div class="post-thumbnail">
							<?php if (has_post_thumbnail()) : ?>
							<?php the_post_thumbnail('medium'); ?>
							<?php else : ?>
							<img src="https://via.placeholder.com/300x200" alt="<?php the_title(); ?>">
							<?php endif; ?>
						</div>
						<div class="post-info">
							<span class="post-date"><?php echo get_the_date('d/m/Y'); ?></span>
							<h3 class="post-title"><?php the_title(); ?></h3>
						</div>
					</a>
				</div>
				<?php endwhile; ?>
			</div>
		</div>
		<?php wp_reset_postdata(); ?>
		<?php endif; ?>

	</div>

</div>

<?php get_footer(); ?>