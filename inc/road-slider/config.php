<?php
/**
 * VK Slider Config
 *
 * @package road_cms
 */

if ( ! class_exists( 'Road_G3_Slider' ) ) {

	global $slide_otion_name;
	$slide_otion_name = 'road_theme_options';
	/**
	 * Default Options
	 */
	function road_g3_slider_default_options() {
		$img_url = get_template_directory_uri() . '/assets/images/';
		// $options = lighting_get_options();
		$options = array(
			'top_slide_prefix'              => 'road_',
			'top_slide_display'             => 'display',
			'top_slide_time'                => 4000,
			'top_slide_image_1'             => get_template_directory_uri() . '/assets/images/top_image_1.jpg',
			'top_slide_image_mobile_1'      => '',
			'top_slide_alt_1'               => '',
			'top_slide_url_1'               => '',
			'top_slide_link_blank_1'        => false,
			'top_slide_text_title_1'        => __( 'Accelerate your business', 'road_cms' ),
			'top_slide_text_caption_1'      => __( 'Lorem ipsum dolor sit amet, consectetur <br>adipiscing elit,sed do eiusmod tempor.', 'road_cms' ),
			'top_slide_text_btn_1'          => __( 'READ MORE', 'road_cms' ),
			'top_slide_text_align_1'        => 'left',
			'top_slide_text_color_1'        => '#000',
			'top_slide_cover_color_1'       => '',
			'top_slide_cover_opacity_1'     => '',
			'top_slide_text_shadow_use_1'   => true,
			'top_slide_text_shadow_color_1' => '#fff',

			'top_slide_image_2'             => get_template_directory_uri() . '/assets/images/top_image_2.jpg',
			'top_slide_image_mobile_2'      => '',
			'top_slide_alt_2'               => '',
			'top_slide_url_2'               => esc_url( home_url() ),
			'top_slide_link_blank_2'        => false,
			'top_slide_text_title_2'        => __( 'Johnijirou On Snow', 'road_cms' ),
			'top_slide_text_caption_2'      => __( 'Growing up everyday', 'road_cms' ),
			'top_slide_text_btn_2'          => __( 'READ MORE', 'road_cms' ),
			'top_slide_text_align_2'        => 'left',
			'top_slide_text_color_2'        => '#000',
			'top_slide_cover_color_2'       => '',
			'top_slide_cover_opacity_2'     => '',
			'top_slide_text_shadow_use_2'   => true,
			'top_slide_text_shadow_color_2' => '#fff',
		);
		$options = apply_filters( 'road_g3_slider_default_options', $options );
		return $options;
	}
	require_once dirname( __FILE__ ) . '/package/class-road-slider.php';
}

global $vk_advansed_slider_prefix;
$vk_advansed_slider_prefix = 'Road ';

/**
 * Adjustment swiper navigation allow color
 * Swiper のナビゲーションが青色になってしまうので上書き指定
 *
 * @since vk swiper composer version
 * @return void
 */
function road_add_swiper_adjustment_css() {
	wp_add_inline_style( 'road-common-style', ':root{--swiper-navigation-color: #fff;}' );
}
add_action( 'wp_enqueue_scripts', 'road_add_swiper_adjustment_css', 11 );
