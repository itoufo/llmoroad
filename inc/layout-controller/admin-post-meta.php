<?php
/*
	Add metabox
/*-------------------------------------------*/
add_action( 'admin_menu', 'road_add_design_meta_box' );

// add meta_box
function road_add_design_meta_box() {

	// 投稿トップは固定ページでなくアーカイプページ判定されるので、
	// 投稿トップにわりあてた固定ページで指定したカラム数は反映されない。
	// よって、誤解を避けるためにレイアウト設定を含む Road CMSデザイン設定のmetabox自体表示しないようにする
	if ( isset( $_GET['post'] ) && $_GET['post'] === get_option( 'page_for_posts' ) && 'page' === get_option( 'show_on_front' ) ) {
		return;
	}

	$args       = array(
		'public' => true,
	);
	$post_types = get_post_types( $args, 'object' );

	foreach ( $post_types as $post_type => $value ) {
		add_meta_box(
			'road_design_setting',
			__( 'Road CMS design setting', 'road_cms' ),
			'road_design_setting_meta_fields',
			$post_type,
			'side'
		);
	}
}

/*
	入力フィールドの生成
/*-------------------------------------------*/

function road_design_setting_meta_fields() {

	echo '<div class="road_design_setting_meta_fields">';

	// CSRF対策の設定（フォームにhiddenフィールドとして追加するためのnonceを「'noncename__road_desigin」として設定）
	wp_nonce_field( wp_create_nonce( __FILE__ ), 'noncename__road_desigin' );

	global $post;

	/*
	  Layout setting
	/*-------------------------------------------*/
	echo '<h4>' . __( 'Layout setting', 'road_cms' ) . '</h4>';

	$id              = '_road_design_setting[layout]';
	$saved_post_meta = get_post_meta( $post->ID, '_road_design_setting', true );

	if ( ! empty( $saved_post_meta['layout'] ) ) {
		$saved = $saved_post_meta['layout'];
	} else {
		$saved = '';
	}

	$options = array(
		'default'               => __( 'Use common settings', 'road_cms' ),
		'col-two'               => __( '2 column', 'road_cms' ),
		'col-one-no-subsection' => __( '1 column', 'road_cms' ),
		'col-one'               => __( '1 column (with sidebar element)', 'road_cms' ),
	);
	$options = apply_filters( 'lighghtning_columns_setting_choice', $options );

	$form = '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">';
	foreach ( $options as $key => $value ) {
		$selected = '';
		if ( $key === $saved ) {
			$selected = ' selected';
		}
		$form .= '<option value="' . esc_attr( $key ) . '"' . $selected . '>' . esc_html( $value ) . '</option>';
	}
	$form .= '</select>';

	/*
	  .siteContent padding
	/*-------------------------------------------*/
	$form .= '<h4>' . __( 'Padding and margin setting', 'road_cms' ) . '</h4>';

	$id    = '_road_design_setting[site_body_padding]';
	$name  = '_road_design_setting[site_body_padding]';
	$label = __( 'Delete site-body padding', 'road_cms' );

	$form .= '<ul>';

	$checked = '';
	if ( ! empty( $saved_post_meta['site_body_padding'] ) ) {
		$checked = ' checked';
	}

	$form .= '<li class="vk_checklist_item vk_checklist_item-style-vertical">' . '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="true"' . $checked . ' class="vk_checklist_item_input"><label for="' . esc_attr( $name ) . '" class="vk_checklist_item_label">' . wp_kses_post( $label ) . '</label></li>';
	$form .= '</ul>';

	echo $form;

	do_action( 'road_design_setting_meta_fields' );

	echo '</div>';

}

/*
	Save meta
/*-------------------------------------------*/
add_action( 'save_post', 'road_design_setting_save' );

function road_design_setting_save( $post_id ) {

	// // Recieve nonce ( CSRF )
	$noncename__road_desigin = isset( $_POST['noncename__road_desigin'] ) ? $_POST['noncename__road_desigin'] : null;

	if ( ! wp_verify_nonce( $noncename__road_desigin, wp_create_nonce( __FILE__ ) ) ) {
		return $post_id;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return $post_id; }

	$field       = '_road_design_setting';
	$field_value = ( isset( $_POST[ $field ] ) ) ? $_POST[ $field ] : '';

	if ( get_post_meta( $post_id, $field ) == '' ) {
		add_post_meta( $post_id, $field, $field_value, true );

	} elseif ( $field_value == '' ) {
		delete_post_meta( $post_id, $field, get_post_meta( $post_id, $field, true ) );

	} else {
		update_post_meta( $post_id, $field, $field_value );
	}

}
