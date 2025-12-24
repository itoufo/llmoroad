<?php
/**
 * Road CMS functions
 *
 * @package road_cms
 */

/*
Functions List

road_get_no_post_text()
road_get_class_names()
road_the_class_name()
road_get_theme_options_default()
road_get_theme_options()
road_get_print_headlogo()
road_print_headlogo()
road_get_the_archive_title()
road_the_footer_copyight()
road_get_theme_name()
road_get_theme_name_short()
road_get_prefix()
road_get_prefix_customize()
road_get_prefix_customize_panel()
road_get_entry_meta()
*/

/**
 * Undocumented function
 *
 * @return string $message : no post message
 */
function road_get_no_post_text() {

	$post_type_info = VK_Helpers::get_post_type_info();

	if ( empty( $post_type_info['name'] ) ) {
		$name = __( 'Post', 'road_cms' );
	} else {
		$name = $post_type_info['name'];
	}

	if ( is_search() ) {
		/* translators: %s: post type name */
		$message = sprintf( __( 'There is no corresponding no %s.', 'road_cms' ), $name );
	} else {
		/* translators: %s: post type name */
		$message = sprintf( __( 'There are no %ss.', 'road_cms' ), $name );
	}
	return apply_filters( 'road_no_posts_text', $message );
}

/**
 * Road CMS Dynamic class names
 *
 * @param string $position class name position.
 *
 * @return array $class_names class names
 */
function road_get_class_names( $position = '' ) {

	$class_names = array(
		'site-header'  => array(
			'site-header',
			'site-header--layout--nav-float',
		),
		'global-nav'   => array(
			'global-nav',
			'global-nav--layout--float-right',
		),
		'site-body'    => array( 'site-body' ),
		'main-section' => array( 'main-section' ),
		'sub-section'  => array( 'sub-section' ),
	);

	if ( empty( $class_names[ $position ] ) ) {
		$class_names[ $position ][] = $position;
	}

	/**
	 * カラムでの配列操作
	 * （本来はカラムコントローラーからフックで処理するのが望ましい）
	 */
	if ( road_is_layout_onecolumn() && road_is_subsection() ) {

		$class_names['main-section'][] = 'main-section--margin-bottom--on';

	} elseif ( ! road_is_layout_onecolumn() ) {

		$class_names['main-section'][] = 'main-section--col--two';
		$class_names['sub-section'][]  = 'sub-section--col--two';
		// 2 column
		$options = get_option( 'road_theme_options' );
		// sidebar-position.
		if ( isset( $options['sidebar_position'] ) && $options['sidebar_position'] === 'left' ) {
			$class_names['main-section'][] = 'main-section--pos--right';
			$class_names['sub-section'][]  = 'sub-section--pos--left';
		}
	}

	if ( road_is_site_body_padding_off() ) {
		$class_names['site-body'][]    = 'site-body--padding-vertical--off';
		$class_names['main-section'][] = 'main-section--margin-vertical--off';
	}

	$class_names = apply_filters( 'road_get_class_names', $class_names );
	return $class_names;
}

/**
 * Road CMS Dynamic class name
 *
 * @param string $position class name position.
 *
 * @return string $class_name class name
 */
function road_get_the_class_name( $position = '' ) {
	$class_names = road_get_class_names( $position );

	// すべてのクラス名から単一のクラスを代入.
	if ( $position && empty( $class_names[ $position ] ) ) {
		$class_name = $position;
	} else {
		$class_name = implode( ' ', $class_names[ $position ] );
	}

	// 元の配列（road_get_class_names）はフック操作が少し難しいので単純に書き換えたい人用.
	$class_name = esc_attr( apply_filters( 'road_get_the_class_name_' . $position, $class_name ) );

	return esc_attr( apply_filters( 'road_get_the_class_name', $class_name, $position ) );
}

/**
 * Escaped dynamic class name
 *
 * @param string $position class name position.
 *
 * @return void
 */
function road_the_class_name( $position = '' ) {
	echo esc_attr( road_get_the_class_name( $position ) );
}

/**
 * Theme default options
 *
 * @return array $theme_options_default
 */
function road_get_theme_options_default() {
	$theme_options_default = array(
		'color_key' => '#337ab7',
		'layout'    => array(
			'front-page' => 'col-one-no-subsection',
		),
	);
	return $theme_options_default;
}

/**
 * Road CMS Theme options
 *
 * @return $road_theme_options
 */
function road_get_theme_options() {
	$road_theme_options_default = road_get_theme_options_default();
	$road_theme_options         = get_option( 'road_theme_options', $road_theme_options_default );
	$road_theme_options         = wp_parse_args( $road_theme_options, $road_theme_options_default );
	return apply_filters( 'road_get_theme_options', $road_theme_options );
}

/**
 * Head logo
 *
 * @return string image tag or site name text
 */
function road_get_print_headlogo() {
	$options = get_option( 'road_theme_options' );
	if ( ! empty( $options['head_logo'] ) ) {
		$head_logo = apply_filters( 'road_head_logo_image_url', $options['head_logo'] );
		if ( $head_logo ) {
			return '<img src="' . esc_url( $head_logo ) . '" alt="' . esc_attr( get_bloginfo( 'name', 'display' ) ) . '" />';
		}
	}
	return get_bloginfo( 'name', 'display' );
}

/**
 * Echo Head Logo
 *
 * @return void
 */
function road_print_headlogo() {
	echo wp_kses_post( road_get_print_headlogo() );
}

/**
 * Archive title
 *
 * @return string archive title
 */
function road_get_the_archive_title() {
	$title = '';
	if ( is_category() ) {
		$title = single_cat_title( '', false );
	} elseif ( is_tag() ) {
		$title = single_tag_title( '', false );
	} elseif ( is_author() ) {
		$title = get_the_author();
	} elseif ( is_year() ) {
		$title = get_the_date( _x( 'Y', 'yearly archives date format', 'road_cms' ) );
	} elseif ( is_month() ) {
		$title = get_the_date( _x( 'F Y', 'monthly archives date format', 'road_cms' ) );
	} elseif ( is_day() ) {
		$title = get_the_date( _x( 'F j, Y', 'daily archives date format', 'road_cms' ) );
	} elseif ( is_post_type_archive() ) {
		$title = post_type_archive_title( '', false );
	} elseif ( is_tax() ) {
		$title = single_term_title( '', false );
	} elseif ( is_home() && ! is_front_page() ) {
		// Get post top page by setting display page.
		$post_top_id = get_option( 'page_for_posts' );
		if ( $post_top_id ) {
			$title = get_the_title( $post_top_id );
		}
	} else {
		global $wp_query;
		// get post type.
		if ( isset( $wp_query->query_vars['post_type'] ) ) { // cope with All in One SEO Plugin.
			$post_type = $wp_query->query_vars['post_type'];
			$title     = get_post_type_object( $post_type )->labels->name;
		} else {
			$title = __( 'Archives', 'road_cms' );
		}
	}
	return apply_filters( 'road_get_the_archive_title', $title );
}
add_filter( 'get_the_archive_title', 'road_get_the_archive_title' );

/**
 * Undocumented function
 *
 * @return void
 */
function road_the_footer_copyight() {

	// copyright.
	/* translators: %s: site name */
	$road_footer_copy_right = '<p>' . sprintf( __( 'Copyright &copy; %s All Rights Reserved.', 'road_cms' ), get_bloginfo( 'name', 'display' ) ) . '</p>';
	echo wp_kses_post( apply_filters( 'road_footerCopyRightCustom', $road_footer_copy_right ) );

	// Powered.
	$road_footer_powered = __( '<p>Powered by <a href="https://wordpress.org/">WordPress</a> &amp; Road CMS Theme.</p>', 'road_cms' );
	echo wp_kses_post( apply_filters( 'road_footerPoweredCustom', $road_footer_powered ) );
}

/**
 * Theme name
 *
 * @return string theme name
 */
function road_get_theme_name() {
	return apply_filters( 'road_theme_name', 'Road CMS' );
}

/**
 * Theme short name
 *
 * @return string theme short name
 */
function road_get_theme_name_short() {
	return apply_filters( 'road_get_theme_name_short', 'LTG' );
}

/**
 * Prefix Name
 *
 * @return string Prefix Name
 */
function road_get_prefix() {
	$prefix = apply_filters( 'road_get_prefix', 'LTG' );
	if ( $prefix ) {
		$prefix .= ' ';
	}
	return $prefix;
}

/**
 * Customize Panel Prefix
 *
 * @return string
 */
function road_get_prefix_customize_panel() {
	$prefix_customize_panel = apply_filters( 'road_get_prefix_customize_panel', 'Road CMS' );
	if ( $prefix_customize_panel ) {
		$prefix_customize_panel .= ' ';
	}
	return $prefix_customize_panel;
}

/**
 * Get post entry meta
 *
 * This is not used in Road CMS but for G3 Pro Unit
 *
 * @param array $options : display item options.
 * @return string $html : post entry meta html.
 */
function road_get_entry_meta( $options = array() ) {

	$defaults = array(
		'published'    => true,
		'updated'      => true,
		'author_name'  => true,
		'author_image' => true,
		'class_outer'  => 'entry-meta',
	);

	$option = apply_filters( 'road_get_entry_meta_options', wp_parse_args( $options, $defaults ) );
	$html   = '';
	if ( $option['published'] || $option['updated'] || $option['author_name'] || $option['author_image'] ) {
		$html .= '<div class="' . $option['class_outer'] . '">';

		if ( $option['published'] ) {
			$html .= '<span class="entry-meta-item entry-meta-item-date">
			<i class="far fa-calendar-alt"></i>
			<span class="published">' . esc_html( get_the_date() ) . '</span>
			</span>';
		}

		if ( $option['updated'] ) {
			$html .= '<span class="entry-meta-item entry-meta-item-updated">
			<i class="fas fa-history"></i>
			<span class="screen-reader-text">' . __( 'Last updated', 'road_cms' ) . ' : </span>
			<span class="updated">' . get_the_modified_date( '' ) . '</span>
			</span>';
		}

		if ( $option['author_name'] || $option['author_image'] ) {
			// Post author
			// For post type where author does not exist.
			// get_the_author() がページヘッダーで呼び出された時に効かないので、取得失敗した場合はグローバル $post オブジェクトから直接取得する.
			$author = get_the_author();
			if ( ! $author ) {
				global $post;
				if ( $post && ! empty( $post->post_author ) ) {
					$author_data = get_userdata( $post->post_author );
					if ( $author_data ) {
						$author = $author_data->display_name;
					}
				}

			}
			if ( $author ) {
				$meta_hidden_author = ( ! empty( $options['postAuthor_hidden'] ) ) ? ' entry-meta_hidden' : '';

				$html .= '<span class="entry-meta-item entry-meta-item-author' . $meta_hidden_author . '">
				<span class="vcard author" itemprop="author">';

				if ( $option['author_image'] ) {
					// VK Post Author Display の画像を取得.
					$profile_image_id = get_the_author_meta( 'user_profile_image' );
					if ( $profile_image_id ) {
						$vk_post_author_display_image_src = wp_get_attachment_image_src( $profile_image_id, 'thumbnail' );
					}
					// 画像がメディアライブラリ側で削除されたりもするため、 is_array で判定.
					if ( isset( $vk_post_author_display_image_src ) && is_array( $vk_post_author_display_image_src ) ) {
						$profile_image = '<img src="' . $vk_post_author_display_image_src[0] . '" alt="' . esc_attr( $author ) . '" />';
					} else {
						// プロフィール画像がない場合は Gravatar.
						$profile_image = get_avatar( get_the_author_meta( 'email' ), 30 );
					}

					if ( $profile_image ) {
						$html .= '<span class="entry-meta-item-author-image">';
						$html .= $profile_image;
						$html .= '</span>';
					}
				}

				if ( $option['author_name'] ) {
					$html .= '<span class="fn" itemprop="name">' . esc_html( $author ) . '</span>';
				}

				$html .= '</span></span>';

			}
		}

		$html .= '</div>';
	}

	return apply_filters( 'road_get_entry_meta', $html );
}

/**
 * Display Entry meta
 *
 * @param array $options : display item options.
 * @return void
 */
function road_the_entry_meta( $options = array() ) {
	echo wp_kses_post( road_get_entry_meta( $options ) );
}

/**
 * Judge wooCommerce page
 *
 * @return bool
 */
function road_is_woo_page() {
	if ( ! class_exists( 'woocommerce' ) ) {
		return false;
	}
	$post_type_info = VK_Helpers::get_post_type_info();
	if ( isset( $post_type_info['slug'] ) && 'product' === $post_type_info['slug'] ) {
		return true;
	}
	return false;
}
