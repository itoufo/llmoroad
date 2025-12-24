<?php
/**
 * Road CMS Theme Functions
 *
 * @package Road_CMS
 */

define( 'ROAD_CMS_DEBUG', false );

// Directory constants (empty because structure is flattened)
define( 'ROAD_G3_DIR', '' );
define( 'ROAD_G2_DIR', '' );

// Composer autoload
require_once __DIR__ . '/vendor/autoload.php';

if ( true === ROAD_CMS_DEBUG ) {
	function road_cms_debug_mode() {
		$options = road_get_theme_options();
		print '<pre style="text-align:left">';
		print_r( $options );
		print '</pre>';
	}
	add_action( 'road_site_header_after', 'road_cms_debug_mode' );
}

/**
 * Always return true for G3 compatibility
 */
function road_is_g3() {
	return true;
}

require __DIR__ . '/inc/class-road-template-redirect.php';

/**
 * Get template part (simplified - flat structure)
 */
if ( ! function_exists( 'road_get_template_part' ) ) {
	function road_get_template_part( $slug, $name = null, $args = array() ) {
		$template_path_array = array();
		$name                = (string) $name;

		// Child theme first
		if ( '' !== $name ) {
			$template_path_array[] = get_stylesheet_directory() . "/{$slug}-{$name}.php";
		}
		$template_path_array[] = get_stylesheet_directory() . "/{$slug}.php";

		// Parent theme
		if ( '' !== $name ) {
			$template_path_array[] = get_template_directory() . "/{$slug}-{$name}.php";
		}
		$template_path_array[] = get_template_directory() . "/{$slug}.php";

		foreach ( (array) $template_path_array as $template_path ) {
			if ( file_exists( $template_path ) ) {
				load_template( $template_path, false );
				break;
			}
		}
	}
}

// Core theme functions
require __DIR__ . '/inc/g3-functions.php';

// Includes
require __DIR__ . '/inc/customize-basic.php';
require __DIR__ . '/inc/tgm-plugin-activation/tgm-config.php';
require __DIR__ . '/inc/vk-old-options-notice/vk-old-options-notice-config.php';
require __DIR__ . '/inc/admin-mail-checker.php';
require __DIR__ . '/inc/functions-compatible.php';
require __DIR__ . '/inc/font-awesome/font-awesome-config.php';
require __DIR__ . '/inc/old-page-template.php';

require __DIR__ . '/inc/class-road-theme-json-activator.php';
new Road_Theme_Json_Activator();

/**
 * Road CMS: LLMO (Large Language Model Optimization) Features
 */
require __DIR__ . '/inc/llmo/class-llmo.php';
