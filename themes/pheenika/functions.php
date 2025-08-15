<?php

// Child theme (Do not remove!).
define( 'CHILD_THEME_NAME', 'Phenikaa School' );
define( 'CHILD_THEME_URL', 'https://yourcart.co/' );
define( 'CHILD_THEME_VERSION', '1.1.0' );
define( 'MAI_THEME_SP', true );

//xóa thông báo
add_action('admin_head', 'wpcb_disable_notice'); 
function wpcb_disable_notice() { ?> <style> .notice { display: none;} </style> <?php }

function enqueue_swiper_assets() {
	wp_enqueue_style('swiper-css', get_stylesheet_directory_uri() . '/js/swiper-bundle.min.css');
	wp_enqueue_script('swiper-js', get_stylesheet_directory_uri() . '/js/swiper-bundle.min.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'enqueue_swiper_assets');



// Support the Mai Theme Engine (Do not remove!).
add_theme_support( 'mai-theme-engine' );

/**
	 * Mai Theme dependencies (Do not remove!).
	 * This auto-installs Mai Theme Engine plugin,
	 * which is required for the theme to function properly.
	 *
	 * @version 1.3.2
	 */
require_once 'includes/dependencies/wp-dependency-installer.php';
WP_Dependency_Installer::instance()->run( dirname( __FILE__ ) . '/includes/dependencies' );

// Don't do anything else if the Mai Theme Engine plugin is not active.
if ( ! class_exists( 'Mai_Theme_Engine' ) ) {
	return;
}

// Include all php files in the /includes/ directory.
foreach ( glob( dirname( __FILE__ ) . '/includes/*.php' ) as $file ) { include $file; }


/**********************************
	 * Add your customizations below! *
	 **********************************/


// Enqueue CSS files.
add_action( 'wp_enqueue_scripts', 'maitheme_enqueue_fonts' );
function maitheme_enqueue_fonts() {
	wp_enqueue_style( 'maitheme-google-fonts', '//fonts.googleapis.com/css?family=Muli:200,200i|Open+Sans:300,300i,400,400i,700,700i|Playfair+Display:700,700i', array(), CHILD_THEME_VERSION );
	wp_enqueue_style( 'font-awesome', 'https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css', array(), CHILD_THEME_VERSION );
}

// Customize the site footer text.
add_filter( 'genesis_footer_creds_text', 'maitheme_site_footer_text' );
function maitheme_site_footer_text( $text ) {
	$url  = 'http://phenikaa.yourcart.co';
	$name = 'Mai Theme';
	return sprintf( 'Copyright &copy; %s <a href="%s" title="%s">%s</a> &middot; All Rights Reserved &middot',
				   date('Y'),
				   get_bloginfo('url'),
				   get_bloginfo('name'),
				   get_bloginfo('name'),
				   $url,
				   $name
				  );
}
add_image_size( 'post_featured_square', 300, 300, TRUE );
add_image_size( 'post_featured_a', 550, 240, TRUE );
add_image_size( 'post_featured_a1', 540, 260, TRUE );
add_image_size( 'post_featured_c', 450, 290, TRUE );
add_image_size( 'post_featured_b', 360, 240, TRUE );
add_image_size( 'post_featured_b1', 600, 400, TRUE );
add_image_size( 'post_featured_d', 630, 420, TRUE );
add_image_size( 'post_featured_life', 350, 400, TRUE );
add_image_size( 'post_featured_life1', 600, 686, TRUE );
add_image_size( 'post_featured_life2', 800, 800, TRUE );


// Run before genesis display the page.
add_action( 'genesis_before', function() {
	// Remove all banner content in Mai Theme.
	remove_action( 'mai_banner_content', 'mai_do_banner_content' );
	add_action( 'mai_banner_content', 'add_slide_to_all' );
});

function add_slide_to_all() {
	echo do_shortcode('[metaslider id="1974"]');
}
add_action( 'genesis_before_loop', 'genesis_do_posts_page_heading' );

function wpforo_search_form( $html ) {

	$html = str_replace( 'placeholder="Search this website', 'placeholder="Tìm kiếm... ', $html );

	return $html;
}
add_filter( 'get_search_form', 'wpforo_search_form' );

function pw_remove_genesis_comments() {
	remove_action( 'genesis_after_post', 'genesis_get_comments_template' );
}

add_action( 'wp_enqueue_scripts', 'pw_remove_genesis_comments' );

remove_action( 'genesis_after_post', 'genesis_get_comments_template' );

add_filter( 'get_the_content_more_link', 'sp_read_more_link', 99 );
function sp_read_more_link() {
	return '<p class="more-link-wrap"><a class="more-link" href="' . get_permalink() . '">Xem tiếp ></a></p>';
}

add_filter( 'genesis_prev_link_text', 'modify_previous_link_text' );
function modify_previous_link_text($text) {
	$text = '<';
	return $text;
}

add_filter( 'genesis_next_link_text', 'modify_next_link_text' );
function modify_next_link_text($text) {
	$text = '>';
	return $text;
}

//* Reposition Page Title
add_action( 'genesis_before', 'centric_post_title' );
function centric_post_title() {
	if ( is_single() ) {
		add_filter( 'genesis_post_title_text', 'rv_custom_post_title_text', 1 );
		function rv_custom_post_title_text( $title ) {
			if (get_field( 'tieu_de' )) {
				$title = get_field( 'tieu_de' );
			}
			return $title;
		}
	}
}

function themeprefix_category_header() {
	if ( is_category() ) {
		$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1; // Lấy số trang hiện tại

		echo '<div class="archive-description term-description"><div class="su-heading su-heading-style-default su-heading-align-center" style="font-size:13px;margin-bottom:20px">';
		echo '<div class="su-heading-inner a">';
		echo '<h1>';
		single_cat_title();

		// Nếu không phải trang 1 thì hiển thị số trang
		if ( $paged > 1 ) {
			echo ' - Trang ' . $paged;
		}

		echo '</h1>';
		echo '</div>';
		echo '</div></div>';
	}
}
add_action( 'genesis_before_loop' , 'themeprefix_category_header' );

//Exclude pages from WordPress Search
if (!is_admin()) {
	function wpb_search_filter($query) {
		if ($query->is_search) {
			$query->set('post_type', 'post');
		}
		return $query;
	}
	add_filter('pre_get_posts','wpb_search_filter');
}

function wpsites_image_before_posts() {
	if ( is_search() ) {
		echo '<div class="su-heading su-heading-style-default su-heading-align-center" style="font-size:13px;margin-bottom:20px"><div class="su-heading-inner">Kết quả tìm kiếm</div></div>';
	}
};
/**
	* @author Brad Dalton - WP Sites
	* @link http://wp.me/p1lTu0-9Jr
	*/
add_action('genesis_before_loop', 'wpsites_image_before_posts');

function wpdocs_custom_excerpt_length( $length ) {
	return 160;
}
add_filter( 'excerpt_length', 'wpdocs_custom_excerpt_length', 160 );

add_action( 'wp_enqueue_scripts', 'sp_disable_superfish' );
function sp_disable_superfish() {
	wp_deregister_script( 'superfish' );
	wp_deregister_script( 'superfish-args' );
}

function add_canonical_for_search() {
	if (is_search()) {
		echo '<link rel="canonical" href="' . home_url('/') . '" />';
	}
}
add_action('wp_head', 'add_canonical_for_search');


add_action('init', 'custom_remove_category_base');
function custom_remove_category_base(){
	global $wp_rewrite;
	$wp_rewrite->extra_permastructs['category']['struct'] = '%category%'; 
	$wp_rewrite->flush_rules(); // Cập nhật lại rewrite rules
}

add_filter('term_link', 'custom_category_permalink_remove_base', 10, 3);
function custom_category_permalink_remove_base($url, $term, $taxonomy) {
	if ($taxonomy == 'category') {
		$url = home_url('/' . $term->slug . '/'); // Chỉ lấy slug danh mục con
	}
	return $url;
}

add_filter('rewrite_rules_array', 'custom_category_rewrite_rules_fix');
function custom_category_rewrite_rules_fix($rules) {
	$new_rules = [];
	$categories = get_categories(['hide_empty' => false]);

	foreach ($categories as $category) {
		$slug = $category->slug;

		// Quy tắc cho trang chính của danh mục
		$new_rules[$slug . '/?$'] = 'index.php?category_name=' . $slug;

		// Quy tắc cho phân trang của danh mục
		$new_rules[$slug . '/page/([0-9]{1,})/?$'] = 'index.php?category_name=' . $slug . '&paged=$matches[1]';
	}

	return $new_rules + $rules;
}



// Sửa lỗi 404 khi tạo mới category
function custom_flush_rewrite_on_category_save() {
	custom_category_rewrite_rules();
}
add_action('created_category', 'custom_flush_rewrite_on_category_save');
add_action('edited_category', 'custom_flush_rewrite_on_category_save');


add_action('init', 'custom_add_html_to_post_permalink');
function custom_add_html_to_post_permalink() {
	global $wp_rewrite;
	if (substr($wp_rewrite->permalink_structure, -5) !== '.html') { 
		$wp_rewrite->permalink_structure .= '.html'; 
	}
	flush_rewrite_rules(false); // Flush để cập nhật lại rules
}

// Đảm bảo không bị thêm .html lần thứ 2
add_filter('post_link', 'custom_post_permalink_html', 10, 2);
function custom_post_permalink_html($permalink, $post) {
	if ($post->post_type == 'post') {
		if (substr($permalink, -5) !== '.html') { // Nếu chưa có .html thì mới thêm
			$permalink = rtrim($permalink, '/') . '.html';
		}
	}
	return $permalink;
}

add_filter('post_link', 'custom_post_permalink_with_category', 10, 3);
function custom_post_permalink_with_category($permalink, $post, $leavename) {
	if ($post->post_type == 'post') {
		$categories = get_the_category($post->ID);
		if (!empty($categories)) {
			// Lấy danh mục con cấp thấp nhất
			foreach ($categories as $category) {
				if ($category->parent == 0 || !get_term_children($category->term_id, 'category')) {
					$category_slug = $category->slug;
					break;
				}
			}
			$permalink = home_url('/' . $category_slug . '/' . $post->post_name . '.html'); // Giữ .html
		}
	}
	return $permalink;
}


function custom_post_rewrite_rules() {
	$categories = get_categories(['hide_empty' => false]);
	foreach ($categories as $category) {
		if ($category->parent == 0 || !get_term_children($category->term_id, 'category')) {
			// Quy tắc cho bài viết có đuôi .html
			add_rewrite_rule(
				'^' . $category->slug . '/([^/]+)\.html$',
				'index.php?name=$matches[1]',
				'top'
			);
		}
	}

	// Quy tắc phân trang cho danh mục (không có .html)
	add_rewrite_rule(
		'^([^/]+)/page/([0-9]+)/?$',
		'index.php?category_name=$matches[1]&paged=$matches[2]',
		'top'
	);
}
add_action('init', 'custom_post_rewrite_rules');

function custom_pagination_remove_html($link) {
	// Loại bỏ .html khỏi đường dẫn phân trang
	$link = preg_replace('/\.html\/page\/([0-9]+)\/?/', '/page/$1/', $link);
	$link = preg_replace('/\.html$/', '', $link);

	return $link;
}
add_filter('paginate_links', 'custom_pagination_remove_html');



add_action('init', 'custom_add_html_to_page_permalink');
function custom_add_html_to_page_permalink() {
	global $wp_rewrite;
	$wp_rewrite->page_structure = $wp_rewrite->root . '%pagename%.html';
	$wp_rewrite->flush_rules(); // Cập nhật lại rewrite rules
}

add_filter('page_link', 'custom_page_permalink_html', 10, 2);
function custom_page_permalink_html($url, $post) {
	if ($post->post_type == 'page') {
		$url = rtrim($url, '/') . '.html';
	}
	return $url;
}


function custom_page_rewrite_rules() {
	add_rewrite_rule(
		'^([^/]+)\.html$',
		'index.php?pagename=$matches[1]',
		'top'
	);
}
add_action('init', 'custom_page_rewrite_rules');



function phenikaa_schools_shortcode() {
	ob_start(); ?>


<div class="phenikaa-container">
	<div class="row">
		<div class="phenikaa-header col-3">
			<h2>Tại sao chọn Phenikaa Schools?</h2>
		</div>		
		<div class="col-flex col-6">
			<div class="phenikaa-item blue-bg">
				<img src="https://phenikaa.khoweb.top/wp-content/uploads/2025/03/cis-logo-01-qifbekuscqgu5hrzk1tinlkguyg7r8wpkxgw7wqlkg.png" alt="CIS">
				<p>Thành viên chính thức của Hội đồng các trường quốc tế (CIS)</p>
			</div>
			<div class="phenikaa-item">
				<img src="https://phenikaa.khoweb.top/wp-content/uploads/2025/03/7-mon-hoc-qifbelslsdnvymmrk02jlq9jukqz6wn8a3vtxy90ds.png" alt="">
				<p>Liên kết đào tạo với Mount Vernon School<br>Top 10 trường đổi mới sáng tạo tại Mỹ năm 2017</p>
			</div>
			<div class="phenikaa-item">
				<img src="https://phenikaa.khoweb.top/wp-content/uploads/2025/03/7-mon-hoc-qifbelslsdnvymmrk02jlq9jukqz6wn8a3vtxy90ds.png" alt="">
				<p>Độc quyền 07<br> môn học đổi mới sáng tạo từ Mỹ</p>
			</div>
			<div class="phenikaa-item blue-bg">
				<img src="https://phenikaa.khoweb.top/wp-content/uploads/2025/03/7-mon-hoc-qifbelslsdnvymmrk02jlq9jukqz6wn8a3vtxy90ds.png" alt="">
				<p>Trường học tiên phong áp dụng phương pháp Design Thinking tại Việt Nam</p>
			</div>
		</div>
		<div class="col-flex col-3 item-3">
			<p><strong>5 chương trình học</strong> đa dạng, hệ thống đánh giá và tiêu chuẩn đầu ra rõ ràng</p>

		</div>
	</div>

	<div class="row">
		<div class="phenikaa-item col-3 blue-bg">
			<img src="https://phenikaa.khoweb.top/wp-content/uploads/2025/03/7-mon-hoc-qifbelslsdnvymmrk02jlq9jukqz6wn8a3vtxy90ds.png" alt="">
			<p>Cá nhân hóa kế hoạch học tập cùng chuyên gia tư vấn hướng nghiệp & du học</p>
		</div>
		<div class="phenikaa-item col-6 co-so">

			<p>Cơ sở vật chất hiện đại đạt giải Kiến trúc Quốc gia & Quốc tế</p>
		</div>

		<div class="phenikaa-item col-3">
			<img src="https://phenikaa.khoweb.top/wp-content/uploads/2025/03/7-mon-hoc-qifbelslsdnvymmrk02jlq9jukqz6wn8a3vtxy90ds.png" alt="">
			<p>Cơ hội du học chuyển tiếp tại Mỹ</p>
		</div>
	</div>


</div>
<?php
	return ob_get_clean();
}
add_shortcode('phenikaa_schools_sc4', 'phenikaa_schools_shortcode');


function swiper_slider_student_shortcode($atts) {
	$students = get_field('thong_tin_hoc_sinh', 'option');
	if (!$students) return '<p>Không có dữ liệu học sinh.</p>';

	

	// Determine if loop should be enabled
	$loop = count($students) >= 2 ? 'true' : 'false';

	ob_start();
	?>

	<div class="swiper-container-wrapper">
		<div class="swiper student-slider">
			<div class="swiper-wrapper">
				<?php foreach ($students as $student) : ?>
					<div class="swiper-slide student-slide">
						<div class="student-image">
							<img src="<?php echo esc_url($student['anh_hoc_sinh']['url']); ?>" alt="<?php echo esc_attr($student['ho_va_ten']); ?>" />
						</div>
						<div class="student-info">
							<h3><?php echo esc_html($student['ho_va_ten']); ?></h3>
							<p class="school-name"><?php echo esc_html($student['truong_hoc']); ?></p>
							<p class="nien-khoa"><?php echo esc_html($student['nien_khoa']); ?></p>
							<p class="student-description"><?php echo nl2br(esc_html($student['mo_ta'])); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="nav-slide">
				<div class="swiper-button-prev"></div>
				<div class="swiper-button-next"></div>
			</div>

			<div class="swiper-pagination"></div>
		</div>
	</div>

	<script>
		jQuery(document).ready(function ($) {
			new Swiper(".student-slider", {
				slidesPerView: 1,
				spaceBetween: 0,
				loop: <?php echo $loop; ?>,
				loopAdditionalSlides: 2,
				speed: 500,
				pagination: {
					el: '.swiper-pagination',
					clickable: true,
				},
				navigation: {
					nextEl: '.swiper-button-next',
					prevEl: '.swiper-button-prev',
				},
				breakpoints: {
					480: {
						slidesPerView: 1,
						spaceBetween: 10,
					},
					768: {
						slidesPerView: 2,
						spaceBetween: 15,
					},
					1024: {
						slidesPerView: 3,
						spaceBetween: 20,
					}
				}
			});
		});
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode('swiper_slider_student', 'swiper_slider_student_shortcode');





function save_custom_comment_fields($comment_id) {
	if (isset($_POST['phone'])) {
		$phone = sanitize_text_field($_POST['phone']);
		add_comment_meta($comment_id, 'phone', $phone, true);
	}
}
add_action('wp_insert_comment', 'save_custom_comment_fields', 10, 2);


// Thêm cột "Số điện thoại" vào bảng quản lý bình luận
function add_custom_comment_columns($columns) {
	$columns['phone'] = 'Số điện thoại';
	return $columns;
}
add_filter('manage_edit-comments_columns', 'add_custom_comment_columns');

// Hiển thị dữ liệu trong cột "Số điện thoại"
function show_custom_comment_column($column, $comment_ID) {
	if ($column === 'phone') {
		$phone = get_comment_meta($comment_ID, 'phone', true);
		echo esc_html($phone);
	}
}
add_action('manage_comments_custom_column', 'show_custom_comment_column', 10, 2);



function add_phone_to_comment($comment_text, $comment) {
	$phone = get_comment_meta($comment->comment_ID, 'phone', true);
	if ($phone) {
		$comment_text .= '<p><strong>Số điện thoại:</strong> ' . esc_html($phone) . '</p>';
	}
	return $comment_text;
}
add_filter('comment_text', 'add_phone_to_comment', 10, 2);



/*Code bài viết liên quan theo chuyên mục*/
function related_cat() {
	$output = '';
	if (is_single()) {
		global $post;
		$categories = get_the_category($post->ID);
		if ($categories) {
			$category_ids = array();
			foreach($categories as $individual_category) $category_ids[] = $individual_category->term_id;
			$args=array(
				'category__in' => $category_ids,
				'post__not_in' => array($post->ID),
				'posts_per_page'=>3,
				'ignore_sticky_posts'=>1
			);

			$my_query = new wp_query( $args );
			if( $my_query->have_posts() ):
			$output .= '<div class="related-box">';
			$output .= '<div class="related-head">Bài viết liên quan</div><div class="row related-post">';
			while ($my_query->have_posts()):$my_query->the_post();
			$output .= 
				'<div class="col large-4">
                            <a href="'.get_the_permalink().'" title="'.get_the_title().'">
                                <div class="feature">
                                    <div class="image" style="background-image:url('. get_the_post_thumbnail_url() .');"></div>
                                </div>                            
                            </a>
                            <div class="related-title"><a href="'.get_the_permalink().'" title="'.get_the_title().'">'.get_the_title().'</a></div>
                        </div>';
			endwhile;
			$output .= '</div>';
			$output .= '</div>';
			endif;   //End if.
			wp_reset_query();
		}
		return $output;
	}
}
add_shortcode('related_cat','related_cat');
/*End Code bài viết liên quan theo chuyên mục*/


add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );
add_filter( 'use_widgets_block_editor', '__return_false' );

function custom_comment_form_defaults($defaults) {
	$defaults['title_reply_before'] = '<div id="reply-title" class="comment-reply-title">';
	$defaults['title_reply_after'] = '</div>';
	return $defaults;
}
add_filter('comment_form_defaults', 'custom_comment_form_defaults');

//chèn nofollow
function add_nofollow_to_external_links($content) {
	if (is_single() || is_page()) {
		$dom = new DOMDocument();
		libxml_use_internal_errors(true);
		$dom->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));
		libxml_clear_errors();

		$links = $dom->getElementsByTagName('a');
		foreach ($links as $link) {
			$href = $link->getAttribute('href');
			if ($href && strpos($href, get_site_url()) === false) { // Kiểm tra nếu không phải link nội bộ
				$rel = $link->getAttribute('rel');
				$rel .= ' nofollow';
				$link->setAttribute('rel', trim($rel));
			}
		}

		return $dom->saveHTML();
	}
	return $content;
}
add_filter('the_content', 'add_nofollow_to_external_links');

function custom_inline_sticky_script() {
	$script = "
    document.addEventListener('DOMContentLoaded', function () {
        const siteHeader = document.querySelector('.site-header');

        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                siteHeader.classList.add('sticky-header');
            } else {
                siteHeader.classList.remove('sticky-header');
            }
        });
    });
    ";

	// Load jQuery hoặc script trống để có chỗ nhúng inline script
	wp_register_script('custom-inline-script', '', [], '', true);
	wp_enqueue_script('custom-inline-script');
	wp_add_inline_script('custom-inline-script', $script);
}
add_action('wp_enqueue_scripts', 'custom_inline_sticky_script');


function phenikaa_school_ban_sac_shortcode() {
	ob_start();
?>
<div class="phenikaa-bansac">
	<div class="phenikaa-left">
		<h2 class="title-bansac">TRƯỜNG PHỔ THÔNG LIÊN CẤP <br><span class="highlight">PHENIKAA</span></h2>
		<div class="des-ban-sac">
			<p>Nằm ở phía tây Hà Nội, Phenikaa School là trường liên cấp Tiểu Học, THCS và THPT, mang khát vọng kiến tạo thế hệ trẻ Việt Nam nhân văn, sáng tạo với nền tảng giáo dục và năng lực ngoại ngữ, công nghệ vững vàng, phát triển toàn diện, tự tin là công dân toàn cầu, không ngừng học hỏi hiện thực hóa mục tiêu.
			</p>
			<p>Thầy cô giáo nhà trường tận tâm với nghề, dạy học sáng tạo và truyền cảm hứng, lấy học sinh làm trung tâm, học hỏi và nâng cấp bản thân hằng ngày để mang lại các giá trị tốt hơn cho các em học sinh.</p>
		</div>
		<a href="#" class="phenikaa-btn">XEM THÊM >>></a>
	</div>
	<div class="phenikaa-right">
		<div class="phenikaa-col-box">
			<div class="image"><img src="/wp-content/uploads/2025/05/ban-sac-4.png" alt=""></div>
			<div class="box dark"><div class="number"><p>03 ha</p><span>TỔNG DIỆN TÍCH KHUÔN VIÊN TRƯỜNG</span></div></div>
		</div>
		<div class="phenikaa-col-box col-center">
			<div class="image"><img src="/wp-content/uploads/2025/05/ban-sac-1-scaled.jpg" alt=""></div>
			<div class="box orange"><div class="number"><p>05</p><span>CHƯƠNG TRÌNH ĐƯỢC THIẾT KẾ ĐẶC BIỆT</span></div></div>
			<div class="image"><img src="/wp-content/uploads/2025/05/ban-sac-2-scaled.jpg" alt=""></div>
		</div>
		<div class="phenikaa-col-box">
			<div class="box dark"><div class="number"><p>2000+</p><span>GIẢI THƯỞNG</span></div></div>
			<div class="image"><img src="/wp-content/uploads/2025/05/ban-sac-3-scaled.jpg" alt=""></div>
			<div class="box dark"><div class="number"><p>35%</p><span>GIÁO VIÊN CÓ TRÌNH ĐỘ THẠC SĨ - TIẾN SĨ</span></div></div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('phenikaa_school_sc_ban_sac', 'phenikaa_school_ban_sac_shortcode');



function phenikaa_slider_ct_hoc_shortcode() {
	ob_start();

	if (have_rows('chuong_trinh_giao_duc', 'option')) :
	?>
	<!-- Swiper Container -->
	<div class="phenikaa-slider-ct-hoc swiper">
		<div class="swiper-wrapper">
			<?php while (have_rows('chuong_trinh_giao_duc', 'option')) : the_row(); 
				$image_ct = get_sub_field('hinh_anh_chuong_trinh'); // Đúng, không dùng get_field ở đây
				$title_ct = get_sub_field('tieu_de_chuong_trinh');
				$link_ct  = get_sub_field('duong_dan_chuong_trinh');

				// Xử lý ảnh (nếu là ID thì lấy URL)
				if (is_numeric($image_ct)) {
					$image_url = wp_get_attachment_image_url($image_ct, 'full');
				} elseif (is_array($image_ct)) {
					$image_url = $image_ct['url'];
				} else {
					$image_url = $image_ct; // URL trực tiếp
				}
			?>
			<div class="swiper-slide slide-box">
				<a href="<?php echo esc_url($link_ct); ?>">
					<?php if (!empty($image_url)) : ?>
						<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title_ct); ?>">
					<?php endif; ?>
					<div class="slide-caption"><?php echo esc_html($title_ct); ?></div>
				</a>
			</div>
			<?php endwhile; ?>
		</div>

		<!-- Navigation buttons -->
		<div class="swiper-button-prev"></div>
		<div class="swiper-button-next"></div>

		<!-- Pagination -->
		<div class="swiper-pagination"></div>
	</div>

	<!-- Swiper Init -->
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			function initSwiperIfReady() {
				if (typeof Swiper !== 'undefined') {
					new Swiper('.phenikaa-slider-ct-hoc', {
						slidesPerView: 1,
						spaceBetween: 20,
						loop: true,
						pagination: {
							el: '.swiper-pagination',
							clickable: true,
						},
						navigation: {
							nextEl: '.swiper-button-next',
							prevEl: '.swiper-button-prev',
						},
						breakpoints: {
							768: {
								slidesPerView: 3
							}
						}
					});
				} else {
					setTimeout(initSwiperIfReady, 100);
				}
			}
			initSwiperIfReady();
		});
	</script>
	<?php
	else :
		echo '<p>Không có chương trình giáo dục nào được cấu hình.</p>';
	endif;

	return ob_get_clean();
}
add_shortcode('phenikaa_slider_ct_hoc', 'phenikaa_slider_ct_hoc_shortcode');



function phenikaa_cuoc_song_hd_shortcode() {
	ob_start();

	if (have_rows('cuoc_song_hoc_duong', 'option')) :
		$counter = 0;
		echo '<div class="phenikaa-cuoc-song-hd">';
		echo '<div class="sv-box-left">';

		while (have_rows('cuoc_song_hoc_duong', 'option')) : the_row();

			// Lấy dữ liệu
			$title_cs = get_sub_field('tieu_de_cuoc_song');
			$image_cs = get_sub_field('hinh_anh_cuoc_song');
			$link_cs  = get_sub_field('duong_dan_cuoc_song');

			// Xử lý ảnh
			if (is_numeric($image_cs)) {
				$image_url = wp_get_attachment_image_url($image_cs, 'full');
			} elseif (is_array($image_cs) && isset($image_cs['url'])) {
				$image_url = $image_cs['url'];
			} else {
				$image_url = $image_cs;
			}

			// Nếu đến phần tử thứ 2 thì đóng sv-box-left và mở sv-box-right
			if ($counter === 2) {
				echo '</div>'; // đóng .sv-box-left
				echo '<div class="sv-box-right">';
			}
			?>
			<div class="service-box">
				<div class="box-img">
					<a href="<?php echo esc_url($link_cs); ?>">
						<?php if (!empty($image_url)) : ?>
							<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title_cs); ?>">
						<?php endif; ?>
					</a>
				</div>
				<h3><?php echo esc_html($title_cs); ?></h3>
				<a class="read-more <?php echo ($counter % 2 === 0) ? 'left' : 'right'; ?>" href="<?php echo esc_url($link_cs); ?>">
					<?php echo ($counter < 2) ? 'Xem thêm >>>' : '<<< Xem thêm'; ?>
				</a>
			</div>
			<?php
			$counter++;
		endwhile;

		echo '</div>'; // đóng .sv-box-right
		echo '</div>'; // đóng .phenikaa-cuoc-song-hd

	else :
		echo '<p>Không có dữ liệu cuộc sống học đường.</p>';
	endif;

	return ob_get_clean();
}
add_shortcode('phenikaa_cuoc_song_hd', 'phenikaa_cuoc_song_hd_shortcode');

add_filter('wpseo_breadcrumb_output', 'add_link_to_breadcrumb_last_item', 10, 1);
function add_link_to_breadcrumb_last_item($output) {
    // Dùng DOMDocument để xử lý HTML breadcrumb
    libxml_use_internal_errors(true); // Tránh cảnh báo HTML không hợp lệ

    $doc = new DOMDocument();
    $doc->loadHTML('<?xml encoding="utf-8" ?>' . $output);

    $xpath = new DOMXPath($doc);
    $spans = $xpath->query("//span[contains(@class, 'breadcrumb_last')]");

    if ($spans->length > 0) {
        $span = $spans->item(0);
        $text = $span->nodeValue;
        $current_url = home_url($_SERVER['REQUEST_URI']);

        // Tạo thẻ <a> mới
        $a = $doc->createElement('a', $text);
        $a->setAttribute('href', $current_url);
        $a->setAttribute('class', 'breadcrumb_last');

        // Thay <span> bằng <a>
        $span->parentNode->replaceChild($a, $span);
    }

    // Trả về HTML đã xử lý, bỏ phần doctype
    $new_output = $doc->saveHTML();
    $new_output = preg_replace('/^.*<body>(.*)<\/body>.*$/s', '$1', $new_output);

    return $new_output;
}

add_filter('wpseo_canonical', 'fix_yoast_canonical_pagination');
function fix_yoast_canonical_pagination($canonical) {
    if (is_paged()) {
        global $wp;
        // Trả về URL hiện tại bao gồm cả /page/x
        return trailingslashit(home_url($wp->request));
    }

    return $canonical;
}

//tắt schema trang chủ
add_filter('wpseo_json_ld_output', 'disable_yoast_schema_on_home_and_single', 10, 2);
function disable_yoast_schema_on_home_and_single($data, $context) {
    if (is_front_page() || (is_single() && get_post_type() === 'post')) {

        return []; // Tắt schema cho trang chủ và bài viết đơn
    }
    return $data;
}

//schema chi tiết bài viết
add_action('wp_head', 'add_custom_article_schema', 99);
function add_custom_article_schema() {
    // Chỉ áp dụng với bài viết dạng 'post'
    if (!(is_single() && get_post_type() === 'post')) {
        return;
    }

    global $post;
    $post_id = $post->ID;

    // Dữ liệu bài viết
    $headline       = get_the_title($post_id);
    $raw_excerpt    = get_the_excerpt($post_id);
    $description    = html_entity_decode(wp_strip_all_tags($raw_excerpt), ENT_QUOTES, 'UTF-8');
    $url            = get_permalink($post_id);
    $image_url      = get_the_post_thumbnail_url($post_id, 'full');
    $date_published = get_the_date('c', $post_id);
    $date_modified  = get_the_modified_date('c', $post_id);

    // Fallback nếu không có ảnh đại diện
    if (!$image_url) {
        $image_url = 'https://phenikaa.edu.vn/wp-content/uploads/2025/06/logo.png';
    }

    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Article",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?php echo esc_url($url); ?>"
      },
      "headline": "<?php echo esc_js($headline); ?>",
      "description": "<?php echo esc_js($description); ?>",
      "image": "<?php echo esc_url($image_url); ?>",
      "author": {
        "@type": "Organization",
        "name": "Phenikaa Shool"
      },
      "publisher": {
        "@type": "Organization",
        "name": "Phenikaa School",
        "logo": {
          "@type": "ImageObject",
          "url": "https://phenikaa.edu.vn/wp-content/uploads/2025/06/logo.png"
        }
      },
      "datePublished": "<?php echo esc_attr($date_published); ?>",
      "dateModified": "<?php echo esc_attr($date_modified); ?>"
    }
    </script>
    <?php
}
class Auto_Save_Images{
 
    function __construct(){     
        
        add_filter( 'content_save_pre',array($this,'post_save_images') ); 
    }
    
    function post_save_images( $content ){
        if( ($_POST['save'] || $_POST['publish'] )){
            set_time_limit(240);
            global $post;
            $post_id=$post->ID;
            $preg=preg_match_all('/<img.*?src="(.*?)"/',stripslashes($content),$matches);
            if($preg){
                foreach($matches[1] as $image_url){
                    if(empty($image_url)) continue;
                    $pos=strpos($image_url,$_SERVER['HTTP_HOST']);
                    if($pos===false){
                        $res=$this->save_images($image_url,$post_id);
                        $replace=$res['url'];
                        $content=str_replace($image_url,$replace,$content);
                    }
                }
            }
        }
        remove_filter( 'content_save_pre', array( $this, 'post_save_images' ) );
        return $content;
    }
    
    function save_images($image_url,$post_id){
        $file=file_get_contents($image_url);
        $post = get_post($post_id);
        $posttitle = $post->post_title;
        $postname = sanitize_title($posttitle);
        $im_name = "$postname-$post_id.jpg";
        $res=wp_upload_bits($im_name,'',$file);
        $this->insert_attachment($res['file'],$post_id);
        return $res;
    }
    
    function insert_attachment($file,$id){
        $dirs=wp_upload_dir();
        $filetype=wp_check_filetype($file);
        $attachment=array(
            'guid'=>$dirs['baseurl'].'/'._wp_relative_upload_path($file),
            'post_mime_type'=>$filetype['type'],
            'post_title'=>preg_replace('/\.[^.]+$/','',basename($file)),
            'post_content'=>'',
            'post_status'=>'inherit'
        );
        $attach_id=wp_insert_attachment($attachment,$file,$id);
        $attach_data=wp_generate_attachment_metadata($attach_id,$file);
        wp_update_attachment_metadata($attach_id,$attach_data);
        return $attach_id;
    }
}
new Auto_Save_Images();

add_action('wp_head', 'custom_add_breadcrumb_jsonld', 1);

function custom_add_breadcrumb_jsonld() {
    if (!is_single()) return; // Chỉ hiển thị trên trang bài viết

    global $post;
    
    $post_title = get_the_title($post);
    $post_url = get_permalink($post);
    
    $home_url = get_home_url();
    $home_name = get_bloginfo('name');

    // Lấy danh mục chính (mặc định là cái đầu tiên)
    $categories = get_the_category($post->ID);
    if ($categories && !is_wp_error($categories)) {
        $cat_name = $categories[0]->name;
        $cat_link = get_category_link($categories[0]->term_id);
    } else {
        $cat_name = '';
        $cat_link = '';
    }

    // Tạo mảng breadcrumb
    $breadcrumb = [
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => []
    ];

    $breadcrumb["itemListElement"][] = [
        "@type" => "ListItem",
        "position" => 1,
        "name" => $home_name,
        "item" => $home_url
    ];

    if ($cat_name && $cat_link) {
        $breadcrumb["itemListElement"][] = [
            "@type" => "ListItem",
            "position" => 2,
            "name" => $cat_name,
            "item" => $cat_link
        ];
    }

    $breadcrumb["itemListElement"][] = [
        "@type" => "ListItem",
        "position" => 3,
        "name" => $post_title,
        "item" => $post_url
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($breadcrumb, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
}

