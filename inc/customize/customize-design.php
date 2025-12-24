<?php
/*
	customize_register
/*-------------------------------------------*/
add_action( 'customize_register', 'road_customize_register_design' );
function road_customize_register_design( $wp_customize ) {

	$wp_customize->add_section(
		'road_design',
		array(
			'title'    => road_get_prefix_customize_panel() . __( 'Design settings', 'road_cms' ),
			'priority' => 501,
		)
	);

	$wp_customize->add_setting(
		'logo_header',
		array(
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		new VK_Custom_Html_Control(
			$wp_customize,
			'logo_header',
			array(
				'label'            => __( 'Header logo image', 'road_cms' ),
				'section'          => 'road_design',
				'type'             => 'text',
				'custom_title_sub' => '',
				'custom_html'      => __( 'Recommended image size : 500*120px', 'road_cms' ),
				'priority'         => 501,
			)
		)
	);

	// head logo.
	$wp_customize->add_setting(
		'road_theme_options[head_logo]',
		array(
			'default'           => '',
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'head_logo',
			array(
				'label'       => '',
				'section'     => 'road_design',
				'settings'    => 'road_theme_options[head_logo]',
				'priority'    => 501,
				'description' => '',
			)
		)
	);
	$wp_customize->selective_refresh->add_partial(
		'road_theme_options[head_logo]',
		array(
			'selector'        => '.site-header-logo',
			'render_callback' => '',
		)
	);

	// Logo max height (PC)
	$wp_customize->add_setting(
		'road_theme_options[logo_max_height_pc]',
		array(
			'default'           => '',
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new VK_Custom_Text_Control(
			$wp_customize,
			'logo_max_height_pc',
			array(
				'label'       => __( 'Logo max height [ PC ]', 'road_cms' ),
				'section'     => 'road_design',
				'settings'    => 'road_theme_options[logo_max_height_pc]',
				'type'        => 'number',
				'priority'    => 502,
				'description' => '',
				'input_after' => 'px',
			)
		)
	);

	// Logo max height (Mobile)
	$wp_customize->add_setting(
		'road_theme_options[logo_max_height_mobile]',
		array(
			'default'           => '',
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new VK_Custom_Text_Control(
			$wp_customize,
			'logo_max_height_mobile',
			array(
				'label'       => __( 'Logo max height [ Mobile ]', 'road_cms' ),
				'section'     => 'road_design',
				'settings'    => 'road_theme_options[logo_max_height_mobile]',
				'type'        => 'number',
				'priority'    => 503,
				'description' => '',
				'input_after' => 'px',
			)
		)
	);

	/*********************************************
	 * Color Setting
	 */
	$wp_customize->add_setting(
		'road_design[color_header]',
		array(
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		new VK_Custom_Html_Control(
			$wp_customize,
			'road_design[color_header]',
			array(
				'label'       => __( 'Color Setting', 'road_cms' ),
				'section'     => 'road_design',
				'type'        => 'text',
				'custom_html' => __(
					'Color settings can be made from the Appearance > Customize > Color panel.',
					'road_cms'
				),
				'priority'    => 600,
			)
		)
	);

	$wp_customize->add_setting(
		'road_theme_options[color_key]',
		array(
			'default'           => '#337ab7',
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'color_key',
			array(
				'label'    => __( 'Key color', 'road_cms' ),
				'section'  => 'colors',
				'settings' => 'road_theme_options[color_key]',
				'priority' => 500,
			)
		)
	);
}

/**
 * Road CMS common dynamic css
 *
 * @return string
 */
function road_get_common_inline_css() {
	$options         = road_get_theme_options();
	$color_key       = ! empty( $options['color_key'] ) ? esc_html( $options['color_key'] ) : '#337ab7';
	$vk_helpers      = new VK_Helpers();
	$color_key_dark  = $vk_helpers->color_auto_modifi( $color_key, 0.8 );
	$color_key_vivid = $vk_helpers->color_auto_modifi( $color_key, 1.1 );
	$dynamic_css     = '
	/* Road CMS */
	:root {
		--vk-color-primary:' . $color_key . ';
		--vk-color-primary-dark:' . $color_key_dark . ';
		--vk-color-primary-vivid:' . $color_key_vivid . ';
		--g_nav_main_acc_icon_open_url:url(' . get_template_directory_uri() . '/inc/vk-mobile-nav/package/images/vk-menu-acc-icon-open-black.svg);
		--g_nav_main_acc_icon_close_url: url(' . get_template_directory_uri() . '/inc/vk-mobile-nav/package/images/vk-menu-close-black.svg);
		--g_nav_sub_acc_icon_open_url: url(' . get_template_directory_uri() . '/inc/vk-mobile-nav/package/images/vk-menu-acc-icon-open-white.svg);
		--g_nav_sub_acc_icon_close_url: url(' . get_template_directory_uri() . '/inc/vk-mobile-nav/package/images/vk-menu-close-white.svg);
	}
	';

	// Logo max height
	$max_height_pc     = ! empty( $options['logo_max_height_pc'] ) ? absint( $options['logo_max_height_pc'] ) : '';
	$max_height_mobile = ! empty( $options['logo_max_height_mobile'] ) ? absint( $options['logo_max_height_mobile'] ) : '';

	if ( $max_height_pc ) {
		$dynamic_css .= '@media (min-width: 992px) { .site-header-logo img { max-height: ' . $max_height_pc . 'px; } }';
	}
	if ( $max_height_mobile ) {
		$dynamic_css .= '@media (max-width: 991px) { .site-header-logo img { max-height: ' . $max_height_mobile . 'px; } }';
	}

	// delete before after space.
	$dynamic_css = trim( $dynamic_css );
	// convert tab and br to space.
	$dynamic_css = preg_replace( '/[\n\r\t]/', '', $dynamic_css );
	// Change multiple spaces to single space.
	$dynamic_css = preg_replace( '/\s(?=\s)/', '', $dynamic_css );
	return $dynamic_css;
}

function road_add_common_dynamic_css() {
	$dynamic_css = road_get_common_inline_css();
	wp_add_inline_style( 'road-common-style', $dynamic_css );
}
add_action( 'wp_enqueue_scripts', 'road_add_common_dynamic_css', 11 );

function road_add_common_dynamic_css_to_editor() {
	$dynamic_css = road_get_common_inline_css();
	wp_add_inline_style( 'road-common-editor-gutenberg', $dynamic_css, 11 );
}
// 11 指定が無いと先に読み込んでしまって効かない
add_action( 'enqueue_block_editor_assets', 'road_add_common_dynamic_css_to_editor', 11 );
