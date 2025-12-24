<?php
/**
 * Road CMS index.php common template-file
 *
 * @package road_cms
 */

use VektorInc\VK_Breadcrumb\VkBreadcrumb;

?><?php road_get_template_part( 'header' ); ?>

<?php
do_action( 'road_site_header_before', 'road_site_header_before' );
if ( apply_filters( 'road_is_site_header', true, 'site_header' ) ) {
	road_get_template_part( 'template-parts/site-header' );
}
do_action( 'road_site_header_after', 'road_site_header_after' );
?>

<?php
if ( is_front_page() ) {
	if ( apply_filters( 'road_default_slide_display', true ) ) {
		// Road_G3_Slider クラスが存在する場合のみスライダーを表示
		// ※ ごくごく稀に Road_G3_Slider クラスが存在しない場合があるため
		if ( class_exists( 'Road_G3_Slider' ) ) {
			// スライダーのHTMLを出力（staticメソッド display_html を呼び出し）
			Road_G3_Slider::display_html();
		} else {
			// クラスが存在しない場合デバッグ用コメント
			echo '<!-- Road_G3_Slider class not found -->';
		}
	}
}
?>

<?php if ( ! is_front_page() ) : ?>

	<?php
	do_action( 'road_page_header_before', 'road_page_header_before' );
	if ( apply_filters( 'road_is_page_header', true, 'page_header' ) ) {
		road_get_template_part( 'template-parts/page-header' );
	}
	do_action( 'road_page_header_after', 'road_page_header_after' );
	?>

	<?php
	do_action( 'road_breadcrumb_before', 'road_breadcrumb_before' );
	if ( apply_filters( 'road_is_breadcrumb_position_normal', true, 'breadcrumb_position_normal' ) ) {
		if ( apply_filters( 'road_is_breadcrumb', true, 'breadcrumb' ) ) {
			$vk_breadcrumb      = new VkBreadcrumb();
			$breadcrumb_options = array(
				'id_outer'        => 'breadcrumb',
				'class_outer'     => 'breadcrumb',
				'class_inner'     => 'container',
				'class_list'      => 'breadcrumb-list',
				'class_list_item' => 'breadcrumb-list__item',
			);
			$vk_breadcrumb->the_breadcrumb( $breadcrumb_options );
		}
	}
	do_action( 'road_breadcrumb_after', 'road_breadcrumb_after' );
	?>

<?php endif; ?>

<?php do_action( 'road_site_body_before', 'road_site_body_before' ); ?>

<div class="<?php road_the_class_name( 'site-body' ); ?>">
	<?php do_action( 'road_site_body_prepend', 'road_site_body_prepend' ); ?>
	<div class="<?php road_the_class_name( 'site-body-container' ); ?> container">

		<div class="<?php road_the_class_name( 'main-section' ); ?>" id="main" role="main">
			<?php do_action( 'road_main_section_prepend', 'road_main_section_prepend' ); ?>

			<?php
			if ( apply_filters( 'road_is_main_section_template', true, 'main_section_template' ) ) {
				if ( road_is_woo_page() ) {
					road_get_template_part( 'template-parts/main-woocommerce' );
				} else {
					if ( apply_filters( 'road_is_singular', is_singular() ) ) {
						road_get_template_part( 'template-parts/main-singular' );
					} else {
						if ( is_404() ) {
							road_get_template_part( 'template-parts/main-404' );
						} else {
							road_get_template_part( 'template-parts/main-archive' );
						}
					}
				}
			}
			?>

			<?php do_action( 'road_main_section_append', 'road_main_section_append' ); ?>
		</div><!-- [ /.main-section ] -->

		<?php
		do_action( 'road_sub_section_before', 'road_sub_section_before' );
		if ( road_is_subsection() ) {
			if ( road_is_woo_page() ) {
				do_action( 'woocommerce_sidebar' );
			} else {
				road_get_template_part( 'sidebar', get_post_type() );
			}
		}
		do_action( 'road_sub_section_after', 'road_sub_section_after' );
		?>

	</div><!-- [ /.site-body-container ] -->

	<?php do_action( 'road_site_body_append', 'road_site_body_append' ); ?>

</div><!-- [ /.site-body ] -->

<?php if ( is_active_sidebar( 'footer-before-widget' ) ) : ?>
<div class="site-body-bottom">
	<div class="container">
		<?php dynamic_sidebar( 'footer-before-widget' ); ?>
	</div>
</div>
<?php endif; ?>

<?php
do_action( 'road_site_footer_before', 'road_site_footer_before' );
if ( apply_filters( 'road_is_site_footer', true, 'site_footer' ) ) {
	road_get_template_part( 'template-parts/site-footer' );
}
do_action( 'road_site_footer_after', 'road_site_footer_after' );
?>

<?php road_get_template_part( 'footer' ); ?>
