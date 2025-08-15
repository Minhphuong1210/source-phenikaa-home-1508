<div class="su-posts su-posts-default-loop first-custom-loop">
	<?php $i = 0; ?>
	<?php if ( $posts->have_posts() ) : ?>
		<div class="row row-has-padding ">
		<?php while ( $posts->have_posts() ) : $posts->the_post();
			$date__time__posts = get_field('date__time__posts');
			$mon__time__posts = get_field('mon__time__posts');
// 			var_dump($date__time__posts);
			?>
			<?php if( $i == 0) : ?>
			<div id="su-post-<?php the_ID(); ?>" class="col col-sm-12">
				<div class="entry post">
					<?php if ( has_post_thumbnail( get_the_ID() ) ) : ?>
						<a class="alignleft" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('post_featured_life2'); ?></a>
					<?php endif; ?>
					<div class="entry-body">
						<div class="entry-header">
						<?php 
						if ($date__time__posts) {
						 ?>
							<div class="entry-meta">
								<time class="entry-time" itemprop="datePublished">
									<?php _e( '', 'shortcodes-ultimate' ); ?>
									<div class="day">
										<?php echo "<span>". $date__time__posts ."</span>" ?>
									</div>
									<?php echo "<span>Th". $mon__time__posts ."</span>" ?>
								</time>
							</div>
							<?php
						}else {
							?>
							<div class="entry-meta">
								<time class="entry-time" itemprop="datePublished">
									<?php _e( '', 'shortcodes-ultimate' ); ?>
									<div class="day">
										<?php the_time('j', '<span class="day">', '</span>'); ?>
									</div>
									<?php the_time('M', '<span class="month">', '</span>'); ?>
								</time>
							</div>
							<?php
						}
					   ?>	
						
							<h3 class="entry-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
						</div>
						<div class="su-post-excerpt">
							<?php the_excerpt(160); ?>
							<p class="more-link-wrap">
								<a class="more-link is-bold" href="<?php the_permalink(); ?>">Xem tiếp ></a>
							</p>
						</div>
						
					</div>
				</div>
			</div>
			<?php else : ?>
			<div id="su-post-<?php the_ID(); ?>" class="col col-sm-6">
				<div class="entry post">
					<?php if ( has_post_thumbnail( get_the_ID() ) ) : ?>
					<a class="alignleft" href="<?php the_permalink(); ?>">
						<?php the_post_thumbnail('post_featured_life2'); ?>
					</a>
					<?php endif; ?>
					<div class="entry-body">
						<div class="entry-header">
							<div class="entry-meta">
								<time class="entry-time" itemprop="datePublished">
									<?php _e( '', 'shortcodes-ultimate' ); ?>
									<div class="day">
										<?php echo "<span>". $date__time__posts ."</span>" ?>
									</div>
									<?php echo "<span>Th". $mon__time__posts ."</span>" ?>
								</time>
							</div>
							<h3 class="entry-title">
								<a class="title-22" href="<?php the_permalink(); ?>">
								<?php the_title(); ?>
								</a>
							</h3>
							<p class="more-link-wrap">
								<a class="more-link is-bold" href="<?php the_permalink(); ?>">Xem tiếp ></a>
							</p>
						</div>
					</div>
				</div>
			</div>
		<?php endif; ?>
		<?php $i++; ?>

		<?php endwhile; ?>
			</div>
	<?php else : ?>
		<h4><?php _e( 'Posts not found', 'shortcodes-ultimate' ); ?></h4>
	<?php endif; ?>

</div>
