<?php

add_action( 'customize_register', 'road_customize_register_panel' );
function road_customize_register_panel( $wp_customize ) {
	/*
	  Layout Panel
	 /*-------------------------------------------*/
	$wp_customize->add_panel(
		'road_layout',
		array(
			'priority'       => 532,
			'capability'     => 'edit_theme_options',
			'theme_supports' => '',
			'title'          => __( 'Road CMS Layout Settings', 'road_cms' ),
		)
	);
}