<?php
/**
 * Booking Package Extension
 *
 * @package road_cms
 */

/*
	CSS読み込み
/*-------------------------------------------*/
function road_booking_package_load_css() {
	wp_enqueue_style( 'road-booking-package-style', get_template_directory_uri() . '/plugin-support/booking-package/css/style.css', array(), ROAD_THEME_VERSION );
}
add_action( 'wp_enqueue_scripts', 'road_booking_package_load_css' );
