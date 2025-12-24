<?php

/*
  customize_register
/*-------------------------------------------*/
add_action( 'customize_register', 'road_customize_register_column' );
function road_customize_register_column( $wp_customize ) {

	/*
	  Column Setting
	/*--------------------------------------*/

	$wp_customize->add_section(
		'road_column',
		array(
			'title' => __( 'Column setting', 'road_cms' ),
			'panel' => 'road_layout',
		)
	);

	// Add setting
	$wp_customize->add_setting(
		'ltg_column_setting',
		array(
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		new VK_Custom_Html_Control(
			$wp_customize,
			'ltg_column_setting',
			array(
				'label'            => __( 'Column setting', 'road_cms' ) . ' ( ' . __( 'PC mode', 'road_cms' ) . ' )',
				'section'          => 'road_column',
				'type'             => 'text',
				'custom_title_sub' => '',
				'custom_html'      => '',
				// 'priority'         => 700,
			)
		)
	);

	$page_types = array(
		'front-page'     => array(
			'label'       => __( 'Home page', 'road_cms' ),
			'description' => '',
			'default'     => 'col-one-no-subsection',
		),
		'search'         => array(
			'label' => __( 'Search', 'road_cms' ),
		),
		'error404'       => array(
			'label' => __( '404 page', 'road_cms' ),
		),
		'archive-author' => array(
			'label' => __( 'Archive Page', 'road_cms' ) . ' [' . __( 'Author', 'road_cms' ) . ']',
		),
		// If cope with custom post types that like a "archive-post" "single-post".
	);

	$get_post_types = get_post_types(
		array(
			'public' => true,
		),
		'object'
	);

	foreach ( $get_post_types as $get_post_type ) {
		$archive_link = get_post_type_archive_link( $get_post_type->name );
		if ( $archive_link ) {
			$page_types = $page_types + array(
				'archive-' . $get_post_type->name => array(
					'label' => __( 'Archive Page', 'road_cms' ) . ' [' . esc_html( $get_post_type->label ) . ']',
				),
			);
		}
	}

	foreach ( $get_post_types as $get_post_type ) {
		$page_types = $page_types + array(
			'single-' . $get_post_type->name => array(
				'label' => __( 'Single Page', 'road_cms' ) . ' [' . esc_html( $get_post_type->label ) . ']',
			),
		);
	}

	$choices = array(
		'default'               => __( 'Please select', 'road_cms' ),
		'col-two'               => __( '2 column', 'road_cms' ),
		'col-one-no-subsection' => __( '1 column', 'road_cms' ),
		'col-one'               => __( '1 column (with sidebar element)', 'road_cms' ),
	);
	$choices = apply_filters( 'lighghtning_columns_setting_choice', $choices );

	$wp_customize->selective_refresh->add_partial(
		'road_theme_options[layout][front-page]',
		array(
			'selector'        => '.main-section',
			'render_callback' => '',
		)
	);

	foreach ( $page_types as $key => $value ) {

		if ( isset( $value['default'] ) ) {
			$default = $value['default'];
		} else {
			$default = 'default';
		}

		$wp_customize->add_setting(
			'road_theme_options[layout][' . $key . ']',
			array(
				'default'           => $default,
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'road_theme_options[layout][' . $key . ']',
			array(
				'label'    => $value['label'],
				'section'  => 'road_column',
				'settings' => 'road_theme_options[layout][' . $key . ']',
				'type'     => 'select',
				'choices'  => $choices,
				// 'priority' => 700,
			)
		);
	}
}
