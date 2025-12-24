<?php
/**
 * WooCommerce Customize Function
 *
 * @package road_cms
 */

/**
 * Customize_register
 *
 * @param object $wp_customize customize object.
 * @return void
 */
function road_woo_customize_register( $wp_customize ) {

	$wp_customize->add_setting(
		'ltg_woo_image_setting',
		array(
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		new VK_Custom_Html_Control(
			$wp_customize,
			'ltg_woo_image_setting',
			array(
				'label'            => __( 'Border Setting', 'road_cms' ) . ' (' . road_get_theme_name() . ')',
				'section'          => 'woocommerce_product_images',
				'type'             => 'text',
				'custom_title_sub' => __( 'Add border to item image', 'road_cms' ),
				'custom_html'      => '',
				'priority'         => 600,
			)
		)
	);

	$wp_customize->add_setting(
		'road_woo_options[image_border_archive]',
		array(
			'default'           => false,
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => array( 'VK_Helpers', 'sanitize_checkbox' ),
		)
	);
	$wp_customize->add_control(
		'road_woo_options[image_border_archive]',
		array(
			'label'    => __( 'Item list section', 'road_cms' ),
			'section'  => 'woocommerce_product_images',
			'settings' => 'road_woo_options[image_border_archive]',
			'type'     => 'checkbox',
			'priority' => 800,
		)
	);
	$wp_customize->add_setting(
		'road_woo_options[image_border_single]',
		array(
			'default'           => false,
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => array( 'VK_Helpers', 'sanitize_checkbox' ),
		)
	);
	$wp_customize->add_control(
		'road_woo_options[image_border_single]',
		array(
			'label'    => __( 'Single page', 'road_cms' ),
			'section'  => 'woocommerce_product_images',
			'settings' => 'road_woo_options[image_border_single]',
			'type'     => 'checkbox',
			'priority' => 800,
		)
	);
}
add_action( 'customize_register', 'road_woo_customize_register' );

/**
 * Print css
 *
 * @return void
 */
function road_woo_add_common_dynamic_css() {
	$dynamic_css = '';
	$options     = get_option( 'road_woo_options' );
	if ( ! empty( $options['image_border_archive'] ) ) {
		$dynamic_css .= '.woocommerce ul.products li.product a img {
			border:1px solid var( --color-woo-image-border );
		}';
	}
	if ( ! empty( $options['image_border_single'] ) ) {
		$dynamic_css .= '.woocommerce .woocommerce-product-gallery__image {
			border:1px solid var( --color-woo-image-border );
		}';
	}
	// delete before after space.
	$dynamic_css = trim( $dynamic_css );
	// convert tab and br to space.
	$dynamic_css = preg_replace( '/[\n\r\t]/', '', $dynamic_css );
	// Change multiple spaces to single space.
	$dynamic_css = preg_replace( '/\s(?=\s)/', '', $dynamic_css );
	wp_add_inline_style( 'road-design-style', $dynamic_css );
}
add_action( 'wp_enqueue_scripts', 'road_woo_add_common_dynamic_css' );
