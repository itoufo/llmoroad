<?php
/**
 * VK Old Options Notice Config
 *
 * @package road_cms
 */

/**
 * Logic of display warnning
 *
 * 1. option : get option automatically and check
 * 2. post meta and so on : compale last chack version and now check version
 */

if ( ! class_exists( 'VK_Old_Options_Notice' ) ) {

	// アップデート状況識別用のoption値保存名.
	global $vk_old_options_name;
	$vk_old_options_name = 'road_old_options';

	global $vk_update_link;
	$vk_update_link = 'road-update-link';

	// 現存する変更が必要な古い情報の配列.
	global $road_old_setting_array;
	$road_old_setting_array = array(
		array(
			'data_type'    => 'option',
			'target_field' => 'road_theme_options',
			'old_value'    => array(
				'layout' => array(
					'archive' => 'col-one',
				),
			),
			'callback'     => 'road_options_compatible',
		),
		array(
			'data_type'    => 'option',
			'target_field' => 'road_theme_options',
			'old_value'    => array(
				'layout' => array(
					'archive' => 'col-two',
				),
			),
			'callback'     => 'road_options_compatible',
		),
		array(
			'data_type'    => 'option',
			'target_field' => 'road_theme_options',
			'old_value'    => array(
				'layout' => array(
					'archive' => 'col-one-no-subsection',
				),
			),
			'callback'     => 'road_options_compatible',
		),
		array(
			'data_type'    => 'option',
			'target_field' => 'road_theme_options',
			'old_value'    => array(
				'layout' => array(
					'single' => 'col-one',
				),
			),
			'callback'     => 'road_options_compatible',
		),
		array(
			'data_type'    => 'option',
			'target_field' => 'road_theme_options',
			'old_value'    => array(
				'layout' => array(
					'single' => 'col-two',
				),
			),
			'callback'     => 'road_options_compatible',
		),
		array(
			'data_type'    => 'option',
			'target_field' => 'road_theme_options',
			'old_value'    => array(
				'layout' => array(
					'single' => 'col-one-no-subsection',
				),
			),
			'callback'     => 'road_options_compatible',
		),
		array(
			'data_type'    => 'option',
			'target_field' => 'road_theme_options',
			'old_value'    => array(
				'layout' => array(
					'page' => 'col-one',
				),
			),
			'callback'     => 'road_options_compatible',
		),
		array(
			'data_type'    => 'option',
			'target_field' => 'road_theme_options',
			'old_value'    => array(
				'layout' => array(
					'page' => 'col-two',
				),
			),
			'callback'     => 'road_options_compatible',
		),
		array(
			'data_type'    => 'option',
			'target_field' => 'road_theme_options',
			'old_value'    => array(
				'layout' => array(
					'page' => 'col-one-no-subsection',
				),
			),
			'callback'     => 'road_options_compatible',
		),
		array(
			'data_type'     => 'meta',
			'check_version' => '0.1.0',
			'callback'      => 'road_pageheader_and_breadcrumb_compatible',
		),
		array(
			'data_type'     => 'meta',
			'check_version' => '0.1.1',
			'callback'      => 'road_g2_template_compatible',
		),
	);

	require_once dirname( __FILE__ ) . '/package/class-vk-old-options-notice.php';
}

