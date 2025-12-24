<?php
/*
  customize_register
/*-------------------------------------------*/
add_action( 'customize_register', 'road_customize_register_basic' );
function road_customize_register_basic( $wp_customize ) {

	$wp_customize->add_section(
		'road_function',
		array(
			'title'    => road_get_prefix_customize_panel() . __( 'Function Settings', 'road_cms' ),
			'priority' => 450,
		)
	);

}
