<?php
/**
 * Road CMS design skin system
 *
 * @package road_cms G3
 */

/**
 * Road_Design_Manager
 */
class Road_Design_Manager {

	/**
	 * Construct
	 */
	public function __construct() {

		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'load_skin_css_and_js' ) );

		// Don't use following action point "wp" that bring to phpunit test error.
		add_action( 'after_setup_theme', array( __CLASS__, 'load_skin_php' ) );

		add_action( 'wp', array( __CLASS__, 'load_skin_callback' ) );

		add_action( 'customize_register', array( __CLASS__, 'customize_register' ) );

		/*
		Caution
		add_editor_style はテーマ外（スキンプラグインなど）の https 以外のcss読み込みが効かない
		add_editor_style は .editor-styles-wrapper を付与するので詳細が高くなってしまう
		-> 編集画面のcssは全部 enqueue_block_editor_assets で処理する.
		*/

		// 読み込み順の 11 指定は共通CSSより後に読み込まれるようにするため.
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'load_skin_gutenberg_css' ), 11 );

		/**
		 * 編集画面において enqueue_block_editor_assets は上部で add_editor_style は下部で読み込まれる
		 * -> 両方書くと enqueue_block_editor_assets で定義した CSS に wp_add_inline_style で引っ掛けても効かない
		 */
		// add_editor_style は Classic Editor 専用に.
		// ※ 5.9 では enqueue_block_editor_assets より後に読み込まれる.
		// ※ 5.9 では admin_enqueue_scripts なら add_editor_style でクラシックエディタでちゃんと読み込まれる.
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'load_skin_editor_css' ), 11 );
	}

	/**
	 * Set default skin
	 *
	 * @return array スキン固有で読み込むファイル情報の配列
	 */
	public static function get_skins() {
		$skins = array(
			'plain'   => array(
				'label'          => __( 'Plain', 'road_cms' ),
				// plainは空だが中身が空でも指定しないと road-design-style が出力されずに インラインCSSが効かないため.
				'css_url'        => get_template_directory_uri() . '/design-skin/plain/css/style.css',
				'css_path'       => get_parent_theme_file_path( '/design-skin/plain/css/style.css' ),
				'editor_css_url' => '',
				'php_path'       => '',
				'js_url'         => '',
				'version'        => ROAD_THEME_VERSION,
				'bootstrap'      => '',
			),
			'origin3' => array(
				'label'          => __( 'Origin III', 'road_cms' ),
				'css_url'        => get_template_directory_uri() . '/design-skin/origin3/css/style.css',
				// path use for tree shaking.
				'css_path'       => get_parent_theme_file_path( '/design-skin/origin3/css/style.css' ),
				'editor_css_url' => get_template_directory_uri() . '/design-skin/origin3/css/editor.css',
				'php_path'       => get_parent_theme_file_path() . '/design-skin/origin3/origin3.php',
				'js_url'         => '',
				'version'        => ROAD_THEME_VERSION,
				'bootstrap'      => '',
			),
		);
		return apply_filters( 'road_g3_skins', $skins );
	}


	/**
	 * Only using deal with plugin skin deactive fallback.
	 *
	 * @return [array] Return plugin url to activate check.
	 */
	public static function get_skins_info() {
		// Road CMS uses its own skin system - legacy skins removed
		$skins = array();
		return $skins;
	}


	/**
	 * Get current skin function
	 *
	 * @return [string] If empty current skin that set default skin.
	 */
	public static function get_current_skin() {
		$skins        = self::get_skins();
		$current_skin = get_option( 'road_design_skin' );

		if ( ! $current_skin ) {
			$current_skin = 'origin3';
		}

		// If selected skin plugin is deactive that, set to default skin.
		if ( 'origin3' !== $current_skin ) {
			include_once ABSPATH . 'wp-admin/includes/plugin.php';
			$skins_info = self::get_skins_info();
			if ( isset( $skins_info[ $current_skin ]['plugin_path'] ) && ! is_plugin_active( $skins_info[ $current_skin ]['plugin_path'] ) ) {
				$current_skin = 'origin3';
			} elseif ( 'origin2' === $current_skin ) {
				$current_skin = 'origin3';
			}
		}

		if ( ! isset( $skins[ $current_skin ]['version'] ) ) {
			$skins[ $current_skin ]['version'] = '';
		}
		return $skins[ $current_skin ];
	}

	/**
	 * Load skin CSS and JavaScript
	 *
	 * @return void
	 */
	public static function load_skin_css_and_js() {
		$skin_info = self::get_current_skin();

		$skin_css_url = '';
		if ( ! empty( $skin_info['css_url'] ) ) {
			$skin_css_url = $skin_info['css_url'];
		}

		wp_enqueue_style( 'road-design-style', $skin_css_url, array( 'road-common-style' ), $skin_info['version'] );

		// load JS ///////////////////////.

		if ( ! empty( $skin_info['js_url'] ) ) {
			wp_enqueue_script( 'road-design-js', esc_url( $skin_info['js_url'] ), array(), $skin_info['version'], true );
		}

	}

	/**
	 * Load skin Editor CSS
	 *
	 * @return void
	 */
	public static function load_skin_editor_css() {
		$skin_info = self::get_current_skin();
		if ( ! empty( $skin_info['editor_css_url'] ) ) {
			add_editor_style( $skin_info['editor_css_url'] );
		}
	}

	/**
	 * Load_skin_gutenberg_css
	 *
	 * @return void
	 */
	public static function load_skin_gutenberg_css() {

		// カスタマイズ画面でも読み込んでしまうので抹殺.
		if ( is_customize_preview() ) {
			return;
		}
		$skin_info = self::get_current_skin();
		if ( ! empty( $skin_info['editor_css_url'] ) ) {
			wp_enqueue_style(
				'road-gutenberg-editor',
				$skin_info['editor_css_url'],
				array( 'wp-edit-blocks' ),
				$skin_info['version']
			);
		}
	}

	/**
	 * Load skin's php file
	 *
	 * @return void
	 */
	public static function load_skin_php() {
		$skin_info = self::get_current_skin();
		if ( ! empty( $skin_info['php_path'] ) && file_exists( $skin_info['php_path'] ) ) {
			require $skin_info['php_path'];
		}
	}

	/**
	 * Load skin callback function
	 *
	 * @return void
	 */
	public static function load_skin_callback() {
		$skin_info = self::get_current_skin();
		if ( ! empty( $skin_info['callback'] ) && $skin_info['callback'] ) {
			call_user_func_array( $skin_info['callback'], array() );
		}
	}

	/**
	 * Skin select customize
	 *
	 * @param array $wp_customize ...
	 * @return void
	 */
	public static function customize_register( $wp_customize ) {

		$wp_customize->add_setting(
			'skin_header',
			array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			new VK_Custom_Html_Control(
				$wp_customize,
				'skin_header',
				array(
					'label'            => __( 'Design skin', 'road_cms' ),
					'section'          => 'road_design',
					'type'             => 'text',
					'custom_title_sub' => '',
					'custom_html'      => '<span style="color:red;font-weight:bold;">' . __( 'If you change the skin, please save once and reload the page.', 'road_cms' ) . '</span>',
					'priority'         => 100,
				)
			)
		);

		$wp_customize->add_setting(
			'road_design_skin',
			array(
				'default'           => 'origin3',
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$skins = self::get_skins();
		foreach ( $skins as $k => $v ) {
			$skins[ $k ] = isset( $v['label'] ) ? $v['label'] : $k;
		}

		$wp_customize->add_control(
			'road_design_skin',
			array(
				'label'       => '',
				'section'     => 'road_design',
				'settings'    => 'road_design_skin',
				'description' => '',
				'type'        => 'select',
				'priority'    => 100,
				'choices'     => $skins,
			)
		);
	}
}

$road_design_manager = new Road_Design_Manager();
