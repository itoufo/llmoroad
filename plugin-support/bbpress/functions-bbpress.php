<?php
/**
 * bbPress Extension
 *
 * @package road_cms
 */

function road_is_bbpress() {
	$body_class = get_body_class();
	if ( in_array( 'bbpress', $body_class ) ) {
		return true;
	}
}
function road_bbp_is_singular( $return ) {
	if ( bbp_is_single_user() || road_is_bbpress() ) {
		$return = true;
	}
	return $return;
}
add_filter( 'road_is_singular', 'road_bbp_is_singular' );

/*
  CSS読み込み
/*-------------------------------------------*/
function road_bbp_load_css() {
	wp_enqueue_style( 'road-bbp-extension-style', get_template_directory_uri() . '/plugin-support/bbpress/css/style.css', array(), ROAD_THEME_VERSION );
}
add_action( 'wp_enqueue_scripts', 'road_bbp_load_css' );

/*
  トピックの内容の前にトピックタイトル追加
/*-------------------------------------------*/
function road_bbp_add_topic_title() {
	echo '<div><h2>' . esc_html( bbp_get_topic_title() ) . '</h2></div>';
}
add_action( 'bbp_template_before_single_topic', 'road_bbp_add_topic_title' );

/**
 * ユーザープロフィールページのページヘッダー
 */
function road_bbp_page_header_title( $page_title ) {
	if ( bbp_is_single_user() ) {
		$page_title = '<div class="page-header-title">' . __( 'User Profile', 'road_cms' ) . '</div>';
	}
	return $page_title;
}
add_filter( 'road_page_header_title_html', 'road_bbp_page_header_title' );


/**
 * ユーザープロフィールページの投稿タイプ
 */
function road_bbp_get_post_type( $post_type ) {
	if ( bbp_is_single_user() ) {
		$post_type['slug'] = 'bbp_user';
	}
	return $post_type;
}
add_filter( 'vk_get_post_type_info', 'road_bbp_get_post_type' );


/**
 * bbPressのユーザーページでだけ使える表示名
 * 
 * @return string
 */
function road_get_the_bbp_display_name() {
	global $wp_query;
	$display_name = '';
	if ( isset( $wp_query->query['bbp_user'] ) && ! empty( $wp_query->query['bbp_user'] ) ) {
		$user = get_user_by( 'login', $wp_query->query['bbp_user'] );
		if ( $user && isset( $user->data->display_name ) ) {
			$display_name = $user->data->display_name;
		}
	}
	return esc_html( $display_name );
}

function road_bbp_breadcrumb_array( $array ) {
	if ( bbp_is_single_user() ) {

		global $wp_query;
		if ( isset( $wp_query->query['bbp_user'] ) && ! empty( $wp_query->query['bbp_user'] ) ) {
			$users = get_users( array( 'search' => $wp_query->query['bbp_user'] ) );
			$array[] = array(
				'name'  => road_get_the_bbp_display_name(),
				'id'    => '',
				'url'   => '',
				'class' => '',
			);
		}
	}
	return $array;

}
add_filter( 'vk_breadcrumb_array', 'road_bbp_breadcrumb_array' );

function road_bbp_hide_element( $return ) {
	if ( road_is_bbpress() ) {
		$post_type = get_post_type();
		if ( 'topic' === $post_type || 'forum' === $post_type ) {
			$return = false;
		}
	}
	return $return;
}
add_filter( 'road_is_next_prev', 'road_bbp_hide_element' );
add_filter( 'road_is_entry_header', 'road_bbp_hide_element' );

function road_bbp_get_displayed_user_field( $value, $field, $filter ) {
	if ( 'user_nicename' === $field ) {
		$value = road_get_the_bbp_display_name();
	}
	return $value;
}
add_filter( 'bbp_get_displayed_user_field', 'road_bbp_get_displayed_user_field', 10, 3 );
