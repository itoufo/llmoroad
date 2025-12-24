<?php

/*
  customize_register
/*-------------------------------------------*/
add_action( 'customize_register', 'road_customize_register_sidebar' );
function road_customize_register_sidebar( $wp_customize ) {
	/*--------------------------------------*/
	/*	Sidebar Setting
	/*--------------------------------------*/
	$wp_customize->add_section(
		'road_sidebar',
		array(
			'title'    	=> __( 'Sidebar Setting', 'road_cms' ),
			'panel'		=> 'road_layout',
		)
	);
	$wp_customize->add_setting(
		'ltg_sidebar_setting',
		array(
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		new VK_Custom_Html_Control(
			$wp_customize,
			'ltg_sidebar_setting',
			array(
				'label'            => __( 'Sidebar Setting', 'road_cms' ),
				'section'          => 'road_sidebar',
				'type'             => 'text',
				'custom_title_sub' => '',
				'custom_html'      => '',
				// 'priority'         => 700,
			)
		)
	);

	// sidebar_position
	$wp_customize->add_setting(
		'road_theme_options[sidebar_position]',
		array(
			'default'           => 'right',
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => array( 'VK_Helpers', 'sanitize_choice' ),
		)
	);
	$wp_customize->add_control(
		'road_theme_options[sidebar_position]',
		array(
			'label'    => __( 'Sidebar position ( PC mode )', 'road_cms' ),
			'section'  => 'road_sidebar',
			'settings' => 'road_theme_options[sidebar_position]',
			'type'     => 'radio',
			'choices'  => array(
				'right' => __( 'Right', 'road_cms' ),
				'left'  => __( 'Left', 'road_cms' ),
			),
		)
	);

	// sidebar_fix
	$wp_customize->add_setting(
		'ltg_sidebar_fix_setting_title',
		array(
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		new VK_Custom_Html_Control(
			$wp_customize,
			'ltg_sidebar_fix_setting_title',
			array(
				'label'            => '',
				'section'          => 'road_sidebar',
				'type'             => 'text',
				'custom_title_sub' => __( 'Sidebar fix', 'road_cms' ),
				'custom_html'      => '',
			)
		)
	);
	$wp_customize->add_setting(
		'road_theme_options[sidebar_fix]',
		array(
			'default'           => 'priority-top',
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'road_theme_options[sidebar_fix]',
		array(
			'label'    => __( 'Sidebar fix setting', 'road_cms' ),
			'section'  => 'road_sidebar',
			'settings' => 'road_theme_options[sidebar_fix]',
			'type'     => 'select',
			'choices'  => array(
				'priority-top'		=> __( 'Fix top priority', 'road_cms' ),
				'priority-bottom'	=> __( 'Fix bottom priority', 'road_cms' ),
				'no-fix' 			=> __( 'Don\'t fix the sidebar', 'road_cms' ),
			)
		)
	);
	$wp_customize->selective_refresh->add_partial(
		'road_theme_options[sidebar_fix]',
		array(
			'selector'        => '.sub-section',
			'render_callback' => '',
		)
	);
}