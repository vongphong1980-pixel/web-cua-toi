<?php
/**
 * Plugin Name: Quán Nhà Mình - Restaurant Tools
 * Plugin URI:  https://baothy10828.id.vn/
 * Description: Plugin hỗ trợ website Quán Nhà Mình: liên kết chi tiết toàn bộ món ăn & bài viết, AJAX thêm vào giỏ không chuyển trang, đồng bộ Header/Footer Quán Nhà Mình cho trang con (Single Product & Single Post), nút nổi Zalo/Facebook, mã giảm giá thử nghiệm và form liên hệ.
 * Version:     2.0.0
 * Author:      Nhóm Quán Nhà Mình
 * Text Domain: qnm-tools
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper: Kiểm tra trang hiện tại có phải trang con không dùng Elementor Canvas.
 */
function qnm_tools_is_subpage_sync() {
	if ( is_admin() ) {
		return false;
	}
	return ( function_exists( 'is_product' ) && is_product() ) || is_singular( 'post' ) || is_home() || is_archive();
}

/**
 * 1. Nạp CSS giao diện chung, sửa menu mobile, đồng bộ Single Product & Single Post.
 */
function qnm_tools_enqueue_styles() {
	$css = '
		:root {
			--qnm-cream: #FAF7F2;
			--qnm-green: #1E3A2B;
			--qnm-green-hover: #274C38;
			--qnm-footer: #162C20;
			--qnm-gold: #C89B3C;
			--qnm-price: #B45309;
			--qnm-ink: #1F2923;
			--qnm-muted: #5A655E;
			--qnm-line: #E6DFD1;
			--qnm-font-serif: "Playfair Display", Georgia, "Times New Roman", serif;
			--qnm-font-sans: "Be Vietnam Pro", system-ui, -apple-system, sans-serif;
		}

		/* Đảm bảo menu mobile đẩy nội dung xuống thay vì position:absolute đè Hero */
		@media (max-width: 900px) {
			.header .links.open,
			.qnm-mobile-nav.open {
				position: relative !important;
				top: auto !important;
				left: auto !important;
				right: auto !important;
				width: 100% !important;
				box-shadow: none !important;
			}
		}

		/* Hiệu ứng hover & con trỏ cho món ăn được gắn link chi tiết */
		.qnm-dish-clickable {
			cursor: pointer !important;
			transition: transform 0.2s ease, opacity 0.2s ease, color 0.2s ease;
		}
		.qnm-dish-clickable:hover {
			opacity: 0.9;
		}

		/* Toast thông báo AJAX thêm vào giỏ hàng */
		#qnm-ajax-toast {
			position: fixed;
			right: 20px;
			top: 24px;
			z-index: 99999;
			background: #1E3A2B;
			color: #FFFFFF;
			padding: 13px 20px;
			border-radius: 14px;
			font-family: var(--qnm-font-sans);
			font-size: 14px;
			font-weight: 600;
			box-shadow: 0 12px 32px rgba(22, 44, 32, 0.28);
			display: none;
			align-items: center;
			gap: 12px;
			border: 1px solid rgba(200, 155, 60, 0.45);
		}
		#qnm-ajax-toast.show {
			display: flex;
		}
		#qnm-ajax-toast a {
			color: #F3D184 !important;
			text-decoration: underline;
			font-weight: 700;
			white-space: nowrap;
		}

		/* Thanh nút nổi Zalo / Facebook ở góc phải */
		.qnm-social-float {
			position: fixed;
			right: 18px;
			bottom: 20px;
			z-index: 9999;
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		.qnm-social-btn {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 10px 16px;
			border-radius: 999px;
			color: #fff !important;
			font-family: inherit;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none !important;
			box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
			transition: transform 0.2s ease;
		}
		.qnm-social-btn:hover { transform: translateY(-2px); }
		.qnm-zalo { background: #0068ff; }
		.qnm-fb { background: #1877f2; }

		/* Box Form & Coupon & Blog */
		.qnm-box {
			background: #fff;
			border: 1px solid #e8e1d5;
			border-radius: 18px;
			padding: 24px;
			font-family: inherit;
		}
		.qnm-input {
			width: 100%;
			padding: 11px 14px;
			border: 1px solid #dcd4c6;
			border-radius: 10px;
			margin: 6px 0 14px 0;
			box-sizing: border-box;
		}
		.qnm-btn {
			background: #1E3A2B;
			color: #fff;
			border: none;
			border-radius: 999px;
			padding: 11px 22px;
			font-weight: 700;
			cursor: pointer;
			text-decoration: none;
			display: inline-block;
		}
		.qnm-btn:hover { opacity: 0.92; }
		.qnm-msg-ok {
			background: #edf7ed;
			color: #1e4620;
			padding: 12px 16px;
			border-radius: 10px;
			margin-top: 12px;
		}
		.qnm-msg-err {
			background: #fdecea;
			color: #611a15;
			padding: 12px 16px;
			border-radius: 10px;
			margin-top: 12px;
		}

		/* ==============================================================
		   HEADER & FOOTER QUÁN NHÀ MÌNH CHO TRANG CON (KHÔNG ĐỤNG CANVAS)
		   ============================================================== */
		body:not(.elementor-template-canvas).single-product,
		body:not(.elementor-template-canvas).single-post,
		body:not(.elementor-template-canvas).blog,
		body:not(.elementor-template-canvas).archive {
			background-color: var(--qnm-cream) !important;
			color: var(--qnm-ink);
			font-family: var(--qnm-font-sans);
			margin: 0;
		}

		/* Ẩn Header & Footer mặc định của theme Twenty Twenty-Five / Astra trên trang con */
		body:not(.elementor-template-canvas).single-product header.wp-block-template-part,
		body:not(.elementor-template-canvas).single-product footer.wp-block-template-part,
		body:not(.elementor-template-canvas).single-post header.wp-block-template-part,
		body:not(.elementor-template-canvas).single-post footer.wp-block-template-part,
		body:not(.elementor-template-canvas).blog header.wp-block-template-part,
		body:not(.elementor-template-canvas).blog footer.wp-block-template-part,
		body:not(.elementor-template-canvas).archive header.wp-block-template-part,
		body:not(.elementor-template-canvas).archive footer.wp-block-template-part,
		body:not(.elementor-template-canvas) .site-header,
		body:not(.elementor-template-canvas) .site-footer {
			display: none !important;
		}

		.qnm-site-notice {
			background: #1E3A2B;
			color: #F4EFE6;
			text-align: center;
			padding: 8px 16px;
			font-size: 13px;
			font-family: var(--qnm-font-sans);
		}
		.qnm-site-header {
			background: #FFFFFF;
			border-bottom: 1px solid var(--qnm-line);
			position: sticky;
			top: 0;
			z-index: 999;
			font-family: var(--qnm-font-sans);
		}
		.qnm-site-header-inner {
			max-width: 1180px;
			margin: 0 auto;
			padding: 12px 20px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			flex-wrap: wrap;
		}
		.qnm-brand {
			display: flex;
			align-items: center;
			gap: 10px;
			text-decoration: none !important;
		}
		.qnm-brand-mark {
			width: 40px;
			height: 40px;
			border-radius: 50%;
			background: var(--qnm-green);
			color: #FFFFFF;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-weight: 700;
			font-size: 18px;
		}
		.qnm-brand-title {
			font-weight: 800;
			font-size: 16px;
			color: var(--qnm-green);
			line-height: 1.15;
		}
		.qnm-brand-sub {
			font-size: 10px;
			letter-spacing: 1px;
			color: var(--qnm-gold);
			font-weight: 700;
		}
		.qnm-nav {
			display: flex;
			align-items: center;
			gap: 18px;
			flex-wrap: wrap;
		}
		.qnm-nav a {
			color: var(--qnm-ink);
			text-decoration: none;
			font-size: 14px;
			font-weight: 600;
		}
		.qnm-nav a:hover {
			color: var(--qnm-green);
		}
		.qnm-header-cta {
			background: var(--qnm-green);
			color: #FFFFFF !important;
			padding: 9px 18px;
			border-radius: 999px;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none !important;
		}
		.qnm-site-footer {
			background: var(--qnm-footer);
			color: #EDE7DA;
			padding: 48px 20px 28px;
			margin-top: 64px;
			font-family: var(--qnm-font-sans);
		}
		.qnm-site-footer-inner {
			max-width: 1160px;
			margin: 0 auto;
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 28px;
		}
		@media (max-width: 768px) {
			.qnm-site-footer-inner { grid-template-columns: 1fr; }
		}
		.qnm-site-footer h3 {
			color: #FFFFFF;
			font-family: var(--qnm-font-serif);
			margin: 0 0 12px 0;
			font-size: 18px;
		}
		.qnm-site-footer p,
		.qnm-site-footer a {
			color: #D8D1C3;
			font-size: 14px;
			line-height: 1.7;
			text-decoration: none;
			display: block;
			margin: 0 0 6px 0;
		}
		.qnm-site-footer a:hover { color: #F3D184; }
		.qnm-site-copy {
			max-width: 1160px;
			margin: 28px auto 0;
			padding-top: 18px;
			border-top: 1px solid rgba(255, 255, 255, 0.14);
			text-align: center;
			font-size: 13px;
			color: #BFB8A8;
		}

		/* ==============================================================
		   SINGLE PRODUCT WOOCOMMERCE (BLOCK THEME & CLASSIC)
		   ============================================================== */
		body.single-product h1,
		body.single-product h2,
		body.single-product h3,
		body.single-post h1,
		body.single-post h2,
		body.single-post h3 {
			font-family: var(--qnm-font-serif);
			color: var(--qnm-green);
		}
		body.single-product div.product {
			display: block !important;
			max-width: 1140px;
			margin: 32px auto;
			padding: 0 20px;
		}
		body.single-product div.product > .wp-block-group {
			max-width: 100% !important;
		}
		body.single-product .wp-block-columns {
			gap: 36px;
			align-items: flex-start;
		}
		body.single-product div.product div.images img,
		body.single-product .woocommerce-product-gallery__image img {
			width: 100%;
			border-radius: 18px;
			box-shadow: 0 14px 36px rgba(30, 58, 43, 0.10);
			object-fit: cover;
		}
		body.single-product .wp-block-columns > .wp-block-column:nth-child(2),
		body.single-product div.product div.summary {
			background: #FFFFFF;
			border: 1px solid var(--qnm-line);
			border-radius: 20px;
			padding: 28px 32px;
			box-shadow: 0 10px 30px rgba(30, 58, 43, 0.05);
		}
		body.single-product .wp-block-post-title,
		body.single-product .product_title {
			font-size: 32px !important;
			line-height: 1.25 !important;
			margin: 0 0 10px 0 !important;
			white-space: normal !important;
		}
		body.single-product .wp-block-woocommerce-product-price,
		body.single-product p.price,
		body.single-product span.price {
			color: var(--qnm-price) !important;
			font-size: 24px !important;
			font-weight: 800 !important;
		}
		body.single-product form.cart {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 12px;
			margin: 16px 0;
		}
		body.single-product form.cart .quantity .qty {
			width: 76px;
			height: 46px;
			border: 1px solid var(--qnm-line);
			border-radius: 999px;
			text-align: center;
			font-weight: 700;
			background: var(--qnm-cream);
		}
		body.single-product button.single_add_to_cart_button,
		body.single-product .wp-block-button__link,
		body.single-product .woocommerce #respond input#submit,
		body.single-product .woocommerce a.button,
		body.single-product .woocommerce button.button,
		body.single-product .cr-review-form-submit {
			background-color: var(--qnm-green) !important;
			color: #FFFFFF !important;
			border: none !important;
			border-radius: 999px !important;
			padding: 12px 24px !important;
			font-weight: 700 !important;
			font-size: 14px !important;
			white-space: nowrap !important;
			cursor: pointer;
		}
		body.single-product .product_meta .posted_in,
		body.single-product .taxonomy-product_cat {
			display: none !important;
		}
		body.single-product .woocommerce-tabs {
			background: #FFFFFF;
			border: 1px solid var(--qnm-line);
			border-radius: 20px;
			padding: 28px 32px;
			margin-top: 28px;
		}
		body.single-product .woocommerce-tabs ul.tabs {
			display: flex;
			gap: 12px;
			border-bottom: 1px solid var(--qnm-line);
			padding: 0 0 14px 0;
			margin: 0 0 24px 0;
			list-style: none;
		}
		body.single-product .woocommerce-tabs ul.tabs li a {
			padding: 9px 18px;
			border-radius: 999px;
			background: var(--qnm-cream);
			color: var(--qnm-ink);
			font-weight: 700;
			font-size: 14px;
			text-decoration: none;
		}
		body.single-product .woocommerce-tabs ul.tabs li.active a {
			background: var(--qnm-green);
			color: #FFFFFF;
		}
		body.single-product .cr-summaryBox-wrap,
		body.single-product #review_form_wrapper,
		body.single-product .cr-review-form-wrap,
		body.single-product #comments ol.commentlist li,
		body.single-product .cr-review-card {
			background: var(--qnm-cream);
			border: 1px solid var(--qnm-line);
			border-radius: 14px;
			padding: 18px 20px;
			margin-bottom: 16px;
			list-style: none;
		}
		body.single-product .star-rating span::before,
		body.single-product p.stars a,
		body.single-product .cr-star-rating {
			color: var(--qnm-gold) !important;
		}

		/* Sửa lỗi Sản phẩm liên quan (Related Products) chia đều 3 cột cân đối */
		body.single-product section.related.products,
		body.single-product .wp-block-woocommerce-related-products {
			max-width: 1140px;
			margin: 36px auto 0;
			width: 100%;
		}
		body.single-product section.related.products ul.products,
		body.single-product .wp-block-woocommerce-related-products ul.wc-block-product-template {
			display: grid !important;
			grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
			gap: 22px !important;
			padding: 0 !important;
			margin: 18px 0 0 0 !important;
			list-style: none !important;
			width: 100% !important;
		}
		@media (max-width: 900px) {
			body.single-product section.related.products ul.products,
			body.single-product .wp-block-woocommerce-related-products ul.wc-block-product-template {
				grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
			}
		}
		@media (max-width: 600px) {
			body.single-product section.related.products ul.products,
			body.single-product .wp-block-woocommerce-related-products ul.wc-block-product-template {
				grid-template-columns: 1fr !important;
			}
		}
		body.single-product section.related.products ul.products li.product,
		body.single-product .wp-block-woocommerce-related-products ul.wc-block-product-template > li {
			width: 100% !important;
			float: none !important;
			margin: 0 !important;
			background: #FFFFFF;
			border: 1px solid var(--qnm-line);
			border-radius: 18px;
			padding: 16px;
			box-sizing: border-box;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
		}
		body.single-product section.related.products ul.products li.product img,
		body.single-product .wp-block-woocommerce-related-products img {
			width: 100%;
			height: 190px;
			object-fit: cover;
			border-radius: 12px;
			margin-bottom: 10px;
		}
		body.single-product section.related.products .woocommerce-loop-product__title,
		body.single-product .wp-block-woocommerce-related-products .wp-block-post-title {
			font-size: 17px !important;
			line-height: 1.35 !important;
			white-space: normal !important;
			word-break: normal !important;
			margin: 0 0 8px 0 !important;
		}

		/* ==============================================================
		   TIN TỨC [luoi_tin_tuc] & SINGLE POST
		   ============================================================== */
		.qnm-news-wrap {
			background: var(--qnm-cream);
			padding: 12px 0;
		}
		.qnm-news-grid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 24px;
		}
		@media (max-width: 960px) {
			.qnm-news-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
		}
		@media (max-width: 640px) {
			.qnm-news-grid { grid-template-columns: 1fr; }
		}
		.qnm-news-card {
			background: #FFFFFF;
			border: 1px solid var(--qnm-line);
			border-radius: 18px;
			overflow: hidden;
			display: flex;
			flex-direction: column;
			box-shadow: 0 8px 24px rgba(30, 58, 43, 0.05);
		}
		.qnm-news-thumb {
			display: block;
			width: 100%;
			height: 205px;
			overflow: hidden;
			background: #EDE7DA;
		}
		.qnm-news-thumb img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}
		.qnm-news-body {
			padding: 20px;
			display: flex;
			flex-direction: column;
			flex: 1;
		}
		.qnm-news-date {
			font-size: 12px;
			font-weight: 700;
			color: var(--qnm-gold);
			margin-bottom: 6px;
		}
		.qnm-news-title {
			font-family: var(--qnm-font-serif);
			font-size: 19px;
			line-height: 1.35;
			margin: 0 0 10px 0;
		}
		.qnm-news-title a {
			color: var(--qnm-green);
			text-decoration: none;
		}
		.qnm-news-excerpt {
			color: var(--qnm-muted);
			font-size: 14px;
			line-height: 1.6;
			margin: 0 0 16px 0;
			flex: 1;
		}
		.qnm-news-more {
			align-self: flex-start;
			background: var(--qnm-green);
			color: #FFFFFF !important;
			padding: 8px 16px;
			border-radius: 999px;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none !important;
		}

		body.single-post main {
			max-width: 820px;
			margin: 36px auto;
			padding: 36px 32px;
			background: #FFFFFF;
			border: 1px solid var(--qnm-line);
			border-radius: 22px;
			box-shadow: 0 10px 30px rgba(30, 58, 43, 0.05);
		}
		body.single-post .entry-content,
		body.single-post .wp-block-post-content {
			font-size: 16px;
			line-height: 1.75;
			color: var(--qnm-ink);
		}
		body.single-post .entry-content img,
		body.single-post .wp-block-post-content img {
			display: block;
			margin: 22px auto;
			border-radius: 16px;
			max-width: 100%;
			height: auto;
		}
		.qnm-post-bottom {
			margin-top: 36px;
			padding-top: 24px;
			border-top: 1px solid var(--qnm-line);
		}
	';

	wp_register_style( 'qnm-tools-inline', false );
	wp_enqueue_style( 'qnm-tools-inline' );
	wp_add_inline_style( 'qnm-tools-inline', $css );
}
add_action( 'wp_enqueue_scripts', 'qnm_tools_enqueue_styles', 99 );

/**
 * 2. Hiển thị Header đồng bộ Quán Nhà Mình trên trang con (Single Product & Single Post).
 */
function qnm_tools_render_subpage_header() {
	if ( ! qnm_tools_is_subpage_sync() ) {
		return;
	}
	$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	?>
	<div class="qnm-site-notice">Ẩm thực Việt · Lẩu · Nướng · Hải sản | Quán Nhà Mình – Vị ngon sum họp</div>
	<header class="qnm-site-header">
		<div class="qnm-site-header-inner">
			<a class="qnm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="qnm-brand-mark">家</span>
				<span>
					<div class="qnm-brand-title">QUÁN NHÀ MÌNH</div>
					<div class="qnm-brand-sub">VỊ NGON SUM HỌP · ẤM ÁP NHƯ NHÀ</div>
				</span>
			</a>
			<nav class="qnm-nav" aria-label="Điều hướng chính">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
				<a href="<?php echo esc_url( home_url( '/quan-nha-minh-gioi-thieu/' ) ); ?>">Giới thiệu</a>
				<a href="<?php echo esc_url( home_url( '/quan-nha-minh-thuc-don/' ) ); ?>">Thực đơn</a>
				<a href="<?php echo esc_url( home_url( '/quan-nha-minh-thu-vien-anh/' ) ); ?>">Không gian quán</a>
				<a href="<?php echo esc_url( home_url( '/quan-nha-minh-tin-tuc-moi/' ) ); ?>">Tin tức</a>
				<a href="<?php echo esc_url( home_url( '/quan-nha-minh-lien-he/' ) ); ?>">Liên hệ</a>
				<a href="<?php echo esc_url( home_url( '/?page_id=375' ) ); ?>">Giỏ hàng (<span class="qnm-cart-count"><?php echo esc_html( $cart_count ); ?></span>)</a>
			</nav>
			<a class="qnm-header-cta" href="<?php echo esc_url( home_url( '/quan-nha-minh-dat-ban/' ) ); ?>">Đặt bàn</a>
		</div>
	</header>
	<?php
}
add_action( 'wp_body_open', 'qnm_tools_render_subpage_header', 5 );

/**
 * 3. Hiển thị Footer đồng bộ Quán Nhà Mình trên trang con, Toast AJAX và nút nổi Zalo/FB.
 */
function qnm_tools_render_footer_and_scripts() {
	if ( qnm_tools_is_subpage_sync() ) {
		?>
		<footer class="qnm-site-footer">
			<div class="qnm-site-footer-inner">
				<div>
					<h3>Quán Nhà Mình</h3>
					<p>Không gian ẩm thực Việt ấm cúng với các món lẩu, nướng, hải sản và món ăn gia đình sum họp.</p>
					<p>Địa chỉ: 25 Nguyễn Trãi, Nha Trang</p>
					<p>Hotline: 0105 123 456</p>
				</div>
				<div>
					<h3>Khám phá</h3>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
					<a href="<?php echo esc_url( home_url( '/quan-nha-minh-thuc-don/' ) ); ?>">Thực đơn 30 món</a>
					<a href="<?php echo esc_url( home_url( '/quan-nha-minh-tin-tuc-moi/' ) ); ?>">Tin tức ẩm thực</a>
					<a href="<?php echo esc_url( home_url( '/?page_id=375' ) ); ?>">Giỏ hàng</a>
				</div>
				<div>
					<h3>Hỗ trợ khách hàng</h3>
					<a href="<?php echo esc_url( home_url( '/quan-nha-minh-dat-ban/' ) ); ?>">Đặt bàn trước</a>
					<a href="<?php echo esc_url( home_url( '/?page_id=473' ) ); ?>">Thanh toán đơn hàng</a>
					<a href="<?php echo esc_url( home_url( '/quan-nha-minh-lien-he/' ) ); ?>">Liên hệ góp ý</a>
					<a href="<?php echo esc_url( home_url( '/quan-nha-minh-chinh-sach/' ) ); ?>">Chính sách quán</a>
				</div>
			</div>
			<div class="qnm-site-copy">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Quán Nhà Mình. Bảo lưu mọi quyền.</div>
		</footer>
		<?php
	}

	// Map toàn bộ ID sản phẩm WooCommerce -> Permalink để JS gắn link xem chi tiết cho mọi món ăn.
	$product_map = array();
	$products    = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $products as $pid ) {
		$thumb = has_post_thumbnail( $pid ) ? get_the_post_thumbnail_url( $pid, 'large' ) : '';
		$product_map[ (string) $pid ] = array(
			'url' => get_permalink( $pid ),
			'img' => $thumb ? $thumb : '',
		);
	}
	$cart_url   = home_url( '/?page_id=375' );
	$ajax_url   = home_url( '/?wc-ajax=add_to_cart' );
	$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	?>
	<div id="qnm-ajax-toast" role="status" aria-live="polite">
		<span id="qnm-toast-text">✓ Đã thêm món vào giỏ hàng</span>
		<a href="<?php echo esc_url( $cart_url ); ?>">Xem giỏ hàng</a>
	</div>

	<div class="qnm-social-float" aria-label="Kênh liên hệ nhanh">
		<a class="qnm-social-btn qnm-zalo" href="https://zalo.me/0905123456" target="_blank" rel="noopener">💬 Zalo Quán</a>
		<a class="qnm-social-btn qnm-fb" href="https://www.facebook.com/" target="_blank" rel="noopener">📘 Facebook</a>
	</div>

	<script>
	(function() {
		var productMap = <?php echo wp_json_encode( $product_map ); ?>;
		var wcAjaxUrl  = <?php echo wp_json_encode( $ajax_url ); ?>;
		var cartCount  = <?php echo (int) $cart_count; ?>;

		function updateCartCountUI(newCount) {
			cartCount = newCount;
			document.querySelectorAll('.qnm-cart-count').forEach(function(el) {
				el.textContent = String(cartCount);
			});
			document.querySelectorAll('a[href*="page_id=375"], a[href*="gio-hang"]').forEach(function(link) {
				if (/Giỏ hàng\s*\(\d+\)/i.test(link.textContent)) {
					link.textContent = 'Giỏ hàng (' + cartCount + ')';
				}
			});
		}

		function showToast(msg) {
			var toast = document.getElementById('qnm-ajax-toast');
			var text  = document.getElementById('qnm-toast-text');
			if (!toast || !text) return;
			text.textContent = msg || '✓ Đã thêm món vào giỏ hàng';
			toast.classList.add('show');
			clearTimeout(window.qnmToastTimer);
			window.qnmToastTimer = setTimeout(function() {
				toast.classList.remove('show');
			}, 3200);
		}

		function getProductIdFromEl(el) {
			var pid = el.getAttribute('data-product_id');
			if (pid) return pid;
			var href = el.getAttribute('href') || '';
			var m = href.match(/[?&]add-to-cart=(\d+)/);
			return m ? m[1] : '';
		}

		function attachDishDetailLinks() {
			var isSingleProduct = document.body.classList.contains('single-product');
			var buttons = document.querySelectorAll('a[href*="add-to-cart="], [data-product_id]');
			buttons.forEach(function(btn) {
				var pid = getProductIdFromEl(btn);
				if (!pid || !productMap[pid]) return;
				var info = productMap[pid];
				var detailUrl = typeof info === 'string' ? info : info.url;
				var prodImg = (typeof info === 'object' && info.img) ? info.img : '';

				var card = btn.closest('.qnm-card, li.product, .e-div-block, .product');
				if (!card) return;
				if (isSingleProduct && card.classList.contains('product') && !card.closest('.related')) return;

				if (prodImg) {
					card.querySelectorAll('img').forEach(function(imgEl) {
						imgEl.src = prodImg;
						imgEl.removeAttribute('srcset');
					});
				}

				var targets = card.querySelectorAll('img, h2, h3, .woocommerce-loop-product__title');
				targets.forEach(function(target) {
					if (target.dataset.qnmLinked) return;
					target.dataset.qnmLinked = '1';
					target.classList.add('qnm-dish-clickable');
					target.addEventListener('click', function(e) {
						if (e.target.closest('a[href*="add-to-cart="]') || e.target.closest('.add_to_cart_button')) return;
						var existingLink = target.closest('a');
						if (existingLink && existingLink.getAttribute('href') === detailUrl) return;
						e.preventDefault();
						window.location.href = detailUrl;
					});
				});
			});
		}

		function bindAjaxAddToCart() {
			document.addEventListener('click', function(e) {
				var btn = e.target.closest('a[href*="add-to-cart="], button.single_add_to_cart_button');
				if (!btn) return;
				// Bỏ qua nút đang nằm trên trang Giỏ hàng
				if (window.location.href.indexOf('gio-hang') !== -1 || window.location.href.indexOf('page_id=375') !== -1) {
					if (btn.closest('.woocommerce-cart-form')) return;
				}

				var pid = getProductIdFromEl(btn);
				var qty = 1;
				if (!pid && btn.classList.contains('single_add_to_cart_button')) {
					var form = btn.closest('form.cart');
					if (form) {
						var idInput = form.querySelector('input[name="add-to-cart"], button[name="add-to-cart"]');
						var qtyInput = form.querySelector('input[name="quantity"]');
						pid = idInput ? idInput.value : btn.value;
						if (qtyInput && qtyInput.value) qty = parseInt(qtyInput.value, 10) || 1;
					}
				}
				if (!pid) return;

				e.preventDefault();
				var origText = btn.textContent;
				btn.style.opacity = '0.75';

				var body = new URLSearchParams();
				body.append('product_id', pid);
				body.append('quantity', String(qty));

				fetch(wcAjaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
					body: body.toString()
				})
				.then(function(res) { return res.json(); })
				.then(function(data) {
					btn.style.opacity = '1';
					if (data && data.error && data.product_url) {
						window.location.href = data.product_url;
						return;
					}
					updateCartCountUI(cartCount + qty);
					showToast('✓ Đã thêm món vào giỏ hàng');
				})
				.catch(function() {
					btn.style.opacity = '1';
					btn.textContent = origText;
				});
			});
		}

		document.addEventListener('DOMContentLoaded', function() {
			attachDishDetailLinks();
			bindAjaxAddToCart();
		});
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'qnm_tools_render_footer_and_scripts', 99 );

/**
 * 4. Tự động thêm nút quay lại Tin tức & Bài viết liên quan ở cuối Single Post.
 */
function qnm_tools_append_related_posts( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$news_url = home_url( '/quan-nha-minh-tin-tuc-moi/' );
	$related  = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'post__not_in'   => array( get_the_ID() ),
		)
	);

	ob_start();
	?>
	<div class="qnm-post-bottom">
		<p style="margin-bottom:24px;">
			<a class="qnm-btn" href="<?php echo esc_url( $news_url ); ?>">← Quay lại trang Tin tức</a>
		</p>
		<?php if ( ! empty( $related ) ) : ?>
			<h3 style="margin:0 0 16px 0;font-size:22px;color:#1E3A2B;">Bài viết liên quan</h3>
			<div class="qnm-news-grid">
				<?php foreach ( $related as $post_item ) : ?>
					<article class="qnm-news-card">
						<a class="qnm-news-thumb" href="<?php echo esc_url( get_permalink( $post_item->ID ) ); ?>">
							<?php if ( has_post_thumbnail( $post_item->ID ) ) : ?>
								<?php echo get_the_post_thumbnail( $post_item->ID, 'medium_large' ); ?>
							<?php endif; ?>
						</a>
						<div class="qnm-news-body">
							<div class="qnm-news-date"><?php echo esc_html( get_the_date( 'd/m/Y', $post_item->ID ) ); ?></div>
							<h4 class="qnm-news-title"><a href="<?php echo esc_url( get_permalink( $post_item->ID ) ); ?>"><?php echo esc_html( get_the_title( $post_item->ID ) ); ?></a></h4>
							<a class="qnm-news-more" href="<?php echo esc_url( get_permalink( $post_item->ID ) ); ?>">Đọc tiếp →</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return $content . ob_get_clean();
}
add_filter( 'the_content', 'qnm_tools_append_related_posts' );

/**
 * 5. Shortcode [luoi_tin_tuc]: Lưới 3 cột toàn bộ bài viết trên nền kem ấm #FAF7F2.
 */
function qnm_tools_news_grid_shortcode() {
	$search = isset( $_GET['qnm_q'] ) ? sanitize_text_field( wp_unslash( $_GET['qnm_q'] ) ) : '';
	$cat_id = isset( $_GET['qnm_cat'] ) ? absint( $_GET['qnm_cat'] ) : 0;

	$args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( '' !== $search ) {
		$args['s'] = $search;
	}
	if ( $cat_id > 0 ) {
		$args['cat'] = $cat_id;
	}

	$query      = new WP_Query( $args );
	$categories = get_categories( array( 'hide_empty' => false ) );

	ob_start();
	?>
	<div class="qnm-news-wrap">
		<form method="get" class="qnm-news-filter" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:24px;align-items:center;">
			<input type="text" name="qnm_q" value="<?php echo esc_attr( $search ); ?>" class="qnm-input" style="flex:1;min-width:220px;margin:0;" placeholder="Tìm kiếm bài viết ẩm thực, thực đơn...">
			<select name="qnm_cat" class="qnm-input" style="width:230px;margin:0;">
				<option value="0">Tất cả chuyên mục</option>
				<?php foreach ( $categories as $cat ) : ?>
					<option value="<?php echo esc_attr( $cat->term_id ); ?>" <?php selected( $cat_id, $cat->term_id ); ?>>
						<?php echo esc_html( $cat->name ); ?> (<?php echo intval( $cat->count ); ?>)
					</option>
				<?php endforeach; ?>
			</select>
			<button type="submit" class="qnm-btn">Tìm / Lọc</button>
			<?php if ( '' !== $search || $cat_id > 0 ) : ?>
				<a class="qnm-btn" href="<?php echo esc_url( get_permalink() ); ?>" style="background:#5A655E;">Xóa lọc</a>
			<?php endif; ?>
		</form>

		<?php if ( $query->have_posts() ) : ?>
			<div class="qnm-news-grid">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					$permalink = get_permalink();
					$cats      = get_the_category();
					$cat_name  = ! empty( $cats ) ? $cats[0]->name : 'Tin tức';
					?>
					<article class="qnm-news-card">
						<a class="qnm-news-thumb" href="<?php echo esc_url( $permalink ); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large' ); ?>
							<?php endif; ?>
						</a>
						<div class="qnm-news-body">
							<div class="qnm-news-date"><?php echo esc_html( $cat_name . ' · ' . get_the_date( 'd/m/Y' ) ); ?></div>
							<h3 class="qnm-news-title"><a href="<?php echo esc_url( $permalink ); ?>"><?php the_title(); ?></a></h3>
							<p class="qnm-news-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<a class="qnm-news-more" href="<?php echo esc_url( $permalink ); ?>">Đọc tiếp →</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p style="color:#5A655E;">Chưa có bài viết tin tức nào phù hợp với từ khóa/chuyên mục đã chọn.</p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'luoi_tin_tuc', 'qnm_tools_news_grid_shortcode' );

/**
 * 6. Shortcode [qnm_coupon_checker]: Kiểm tra mã giảm giá thử nghiệm (NHAMINH10, SUMHOP50K).
 */
function qnm_tools_coupon_shortcode() {
	ob_start();
	?>
	<div class="qnm-box">
		<h3 style="margin-top:0;color:#244b35;">🎟️ Kiểm tra mã giảm giá (Chế độ thử)</h3>
		<p style="font-size:13px;color:#6e7169;">Thử nhập <strong>NHAMINH10</strong> (giảm 10%) hoặc <strong>SUMHOP50K</strong> (giảm 50.000đ cho đơn từ 300.000đ).</p>
		<div style="display:flex;gap:10px;flex-wrap:wrap;">
			<input type="text" id="qnm-coupon-code" class="qnm-input" style="flex:1;min-width:180px;margin:0;" placeholder="Nhập mã giảm giá...">
			<input type="number" id="qnm-order-total" class="qnm-input" style="width:160px;margin:0;" value="350000" min="0" step="1000" placeholder="Tổng đơn (đ)">
			<button type="button" class="qnm-btn" onclick="qnmApplyCoupon()">Áp dụng</button>
		</div>
		<div id="qnm-coupon-result" style="margin-top:12px;font-weight:600;color:#244b35;"></div>
	</div>
	<script>
	function qnmApplyCoupon() {
		var code = (document.getElementById('qnm-coupon-code').value || '').trim().toUpperCase();
		var total = Number(document.getElementById('qnm-order-total').value || 0);
		var out = document.getElementById('qnm-coupon-result');
		if (code === 'NHAMINH10') {
			var disc = Math.round(total * 0.1);
			out.textContent = 'Áp dụng NHAMINH10 thành công! Giảm ' + disc.toLocaleString('vi-VN') + 'đ → Còn ' + (total - disc).toLocaleString('vi-VN') + 'đ.';
		} else if (code === 'SUMHOP50K') {
			if (total < 300000) {
				out.textContent = 'Mã SUMHOP50K chỉ áp dụng cho đơn từ 300.000đ trở lên.';
			} else {
				out.textContent = 'Áp dụng SUMHOP50K thành công! Giảm 50.000đ → Còn ' + (total - 50000).toLocaleString('vi-VN') + 'đ.';
			}
		} else {
			out.textContent = 'Mã giảm giá không hợp lệ. Vui lòng thử NHAMINH10 hoặc SUMHOP50K.';
		}
	}
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode( 'qnm_coupon_checker', 'qnm_tools_coupon_shortcode' );

/**
 * 7. Shortcode [qnm_contact_form]: Form liên hệ bảo mật với WP Nonce và sanitize dữ liệu.
 */
function qnm_tools_contact_form_shortcode() {
	$notice = '';
	if ( isset( $_POST['qnm_contact_submit'] ) ) {
		if ( ! isset( $_POST['qnm_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qnm_contact_nonce'] ) ), 'qnm_contact_action' ) ) {
			$notice = '<div class="qnm-msg-err">Phiên gửi form không hợp lệ. Vui lòng tải lại trang.</div>';
		} else {
			$name    = sanitize_text_field( wp_unslash( $_POST['qnm_name'] ?? '' ) );
			$phone   = sanitize_text_field( wp_unslash( $_POST['qnm_phone'] ?? '' ) );
			$message = sanitize_textarea_field( wp_unslash( $_POST['qnm_message'] ?? '' ) );
			if ( empty( $name ) || empty( $phone ) || empty( $message ) ) {
				$notice = '<div class="qnm-msg-err">Vui lòng điền đầy đủ Họ tên, Số điện thoại và Nội dung.</div>';
			} else {
				$to      = get_option( 'admin_email' );
				$subject = '[Quán Nhà Mình] Liên hệ mới từ ' . $name;
				$body    = "Họ tên: {$name}\nSố điện thoại: {$phone}\nNội dung:\n{$message}";
				wp_mail( $to, $subject, $body );
				$notice = '<div class="qnm-msg-ok">Cảm ơn ' . esc_html( $name ) . '! Quán Nhà Mình đã ghi nhận tin nhắn và sẽ liên hệ lại sớm nhất.</div>';
			}
		}
	}

	ob_start();
	?>
	<form method="post" class="qnm-box">
		<?php wp_nonce_field( 'qnm_contact_action', 'qnm_contact_nonce' ); ?>
		<label><strong>Họ và tên *</strong></label>
		<input type="text" name="qnm_name" class="qnm-input" required placeholder="Nhập họ và tên">
		<label><strong>Số điện thoại *</strong></label>
		<input type="tel" name="qnm_phone" class="qnm-input" required placeholder="Nhập số điện thoại">
		<label><strong>Nội dung lời nhắn *</strong></label>
		<textarea name="qnm_message" class="qnm-input" rows="4" required placeholder="Bạn muốn đặt bàn, hỏi món hay góp ý?"></textarea>
		<button type="submit" name="qnm_contact_submit" class="qnm-btn">Gửi liên hệ</button>
		<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'qnm_contact_form', 'qnm_tools_contact_form_shortcode' );

/**
 * 8. Shortcode [qnm_blog_archive]: Giữ tương thích ngược, hiển thị tìm kiếm + lọc chuyên mục + bài viết.
 */
function qnm_tools_blog_archive_shortcode() {
	$search = isset( $_GET['qnm_q'] ) ? sanitize_text_field( wp_unslash( $_GET['qnm_q'] ) ) : '';
	$cat_id = isset( $_GET['qnm_cat'] ) ? absint( $_GET['qnm_cat'] ) : 0;

	$args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 9,
		's'              => $search,
	);
	if ( $cat_id > 0 ) {
		$args['cat'] = $cat_id;
	}

	$query      = new WP_Query( $args );
	$categories = get_categories( array( 'hide_empty' => false ) );

	ob_start();
	?>
	<div class="qnm-box">
		<form method="get" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
			<input type="text" name="qnm_q" value="<?php echo esc_attr( $search ); ?>" class="qnm-input" style="flex:1;min-width:200px;margin:0;" placeholder="Tìm kiếm bài viết...">
			<select name="qnm_cat" class="qnm-input" style="width:220px;margin:0;">
				<option value="0">Tất cả chuyên mục</option>
				<?php foreach ( $categories as $cat ) : ?>
					<option value="<?php echo esc_attr( $cat->term_id ); ?>" <?php selected( $cat_id, $cat->term_id ); ?>>
						<?php echo esc_html( $cat->name ); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<button type="submit" class="qnm-btn">Lọc bài viết</button>
		</form>

		<?php if ( $query->have_posts() ) : ?>
			<div class="qnm-news-grid">
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					?>
					<article class="qnm-news-card">
						<a class="qnm-news-thumb" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large' ); ?>
							<?php endif; ?>
						</a>
						<div class="qnm-news-body">
							<div class="qnm-news-date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></div>
							<h3 class="qnm-news-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="qnm-news-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							<a class="qnm-news-more" href="<?php the_permalink(); ?>">Đọc tiếp →</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p style="color:#6e7169;">Chưa có bài viết nào phù hợp.</p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'qnm_blog_archive', 'qnm_tools_blog_archive_shortcode' );

/**
 * 9. Shortcode [bai_viet_noi_bat]: Hiển thị 1 bài viết nổi bật mới nhất trên trang Tin tức.
 */
function qnm_tools_featured_post_shortcode() {
	$q = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	if ( ! $q->have_posts() ) {
		return '';
	}
	ob_start();
	$q->the_post();
	$cats     = get_the_category();
	$cat_name = ! empty( $cats ) ? $cats[0]->name : 'Bài viết nổi bật';
	?>
	<div class="qnm-feat" style="display:grid;grid-template-columns:1.15fr 1fr;gap:28px;align-items:center;background:#fff;border-radius:16px;padding:24px;border:1px solid #E6DED2;box-shadow:0 8px 24px rgba(30,58,43,0.06);">
		<a href="<?php the_permalink(); ?>" style="display:block;overflow:hidden;border-radius:12px;">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'large', array( 'class' => 'qnm-feat-img', 'style' => 'width:100%;height:320px;object-fit:cover;border-radius:12px;display:block;' ) ); ?>
			<?php endif; ?>
		</a>
		<div>
			<div style="font-size:12px;font-weight:700;letter-spacing:0.6px;color:#B45309;text-transform:uppercase;margin-bottom:8px;">
				<?php echo esc_html( $cat_name . ' · ' . get_the_date( 'd/m/Y' ) ); ?>
			</div>
			<h2 style="font-size:26px;line-height:1.3;margin:0 0 12px 0;color:#1E3A2B;">
				<a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none;"><?php the_title(); ?></a>
			</h2>
			<p style="font-size:15px;line-height:1.65;color:#4B554E;margin:0 0 18px 0;">
				<?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?>
			</p>
			<a class="qnm-btn" href="<?php the_permalink(); ?>">Đọc bài viết →</a>
		</div>
	</div>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'bai_viet_noi_bat', 'qnm_tools_featured_post_shortcode' );
