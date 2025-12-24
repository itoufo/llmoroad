<?php
/**
 * LLMO Admin Settings
 *
 * @package Road_CMS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Road_CMS_LLMO_Admin
 * Admin settings page for LLMO features
 */
class Road_CMS_LLMO_Admin {

	/**
	 * Instance
	 *
	 * @var Road_CMS_LLMO_Admin
	 */
	private static $instance = null;

	/**
	 * Option name
	 *
	 * @var string
	 */
	const OPTION_NAME = 'road_cms_llmo_options';

	/**
	 * Get instance
	 *
	 * @return Road_CMS_LLMO_Admin
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	private function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ) );
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_theme_page(
			__( 'LLMO Settings', 'road_cms' ),
			__( 'LLMO Settings', 'road_cms' ),
			'manage_options',
			'road-cms-llmo',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Enqueue admin styles
	 *
	 * @param string $hook Current admin page.
	 */
	public function enqueue_admin_styles( $hook ) {
		if ( 'appearance_page_road-cms-llmo' !== $hook ) {
			return;
		}

		wp_add_inline_style( 'wp-admin', '
			.road-cms-llmo-wrap { max-width: 800px; }
			.road-cms-llmo-wrap .form-table th { width: 200px; }
			.road-cms-llmo-section { background: #fff; padding: 20px; margin-bottom: 20px; border: 1px solid #c3c4c7; }
			.road-cms-llmo-section h2 { margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #eee; }
			.road-cms-llmo-info { background: #f0f6fc; border-left: 4px solid #2271b1; padding: 12px; margin: 10px 0; }
			.road-cms-llmo-links { margin-top: 20px; padding: 15px; background: #f9f9f9; }
			.road-cms-llmo-links a { margin-right: 15px; }
		' );
	}

	/**
	 * Register settings
	 */
	public function register_settings() {
		register_setting( 'road_cms_llmo', self::OPTION_NAME, array( $this, 'sanitize_options' ) );

		// Structured Data Section
		add_settings_section(
			'road_cms_structured_data',
			__( 'Structured Data (JSON-LD)', 'road_cms' ),
			array( $this, 'render_structured_data_section' ),
			'road-cms-llmo'
		);

		$schema_fields = array(
			'enable_website_schema'      => __( 'WebSite Schema', 'road_cms' ),
			'enable_organization_schema' => __( 'Organization Schema', 'road_cms' ),
			'enable_article_schema'      => __( 'Article Schema', 'road_cms' ),
			'enable_breadcrumb_schema'   => __( 'Breadcrumb Schema', 'road_cms' ),
			'enable_faq_schema'          => __( 'FAQ Schema', 'road_cms' ),
		);

		foreach ( $schema_fields as $field_id => $label ) {
			add_settings_field(
				$field_id,
				$label,
				array( $this, 'render_checkbox_field' ),
				'road-cms-llmo',
				'road_cms_structured_data',
				array(
					'field_id' => $field_id,
					'label'    => $label,
				)
			);
		}

		// Organization Section
		add_settings_section(
			'road_cms_organization',
			__( 'Organization Information', 'road_cms' ),
			array( $this, 'render_organization_section' ),
			'road-cms-llmo'
		);

		$org_fields = array(
			'organization_name'    => array(
				'label' => __( 'Organization Name', 'road_cms' ),
				'type'  => 'text',
			),
			'organization_type'    => array(
				'label'   => __( 'Organization Type', 'road_cms' ),
				'type'    => 'select',
				'options' => array(
					'Organization'       => __( 'Organization', 'road_cms' ),
					'Corporation'        => __( 'Corporation', 'road_cms' ),
					'LocalBusiness'      => __( 'Local Business', 'road_cms' ),
					'Restaurant'         => __( 'Restaurant', 'road_cms' ),
					'MedicalBusiness'    => __( 'Medical Business', 'road_cms' ),
					'LegalService'       => __( 'Legal Service', 'road_cms' ),
					'EducationalOrganization' => __( 'Educational Organization', 'road_cms' ),
					'GovernmentOrganization'  => __( 'Government Organization', 'road_cms' ),
					'NGO'                => __( 'NGO', 'road_cms' ),
				),
			),
			'organization_email'   => array(
				'label' => __( 'Email', 'road_cms' ),
				'type'  => 'email',
			),
			'organization_phone'   => array(
				'label' => __( 'Phone', 'road_cms' ),
				'type'  => 'tel',
			),
			'organization_address' => array(
				'label' => __( 'Address', 'road_cms' ),
				'type'  => 'textarea',
			),
		);

		foreach ( $org_fields as $field_id => $field ) {
			add_settings_field(
				$field_id,
				$field['label'],
				array( $this, 'render_field' ),
				'road-cms-llmo',
				'road_cms_organization',
				array_merge( $field, array( 'field_id' => $field_id ) )
			);
		}

		// Social Profiles Section
		add_settings_section(
			'road_cms_social',
			__( 'Social Profiles', 'road_cms' ),
			array( $this, 'render_social_section' ),
			'road-cms-llmo'
		);

		$social_fields = array(
			'social_facebook'  => 'Facebook URL',
			'social_twitter'   => 'X (Twitter) URL',
			'social_instagram' => 'Instagram URL',
			'social_youtube'   => 'YouTube URL',
			'social_linkedin'  => 'LinkedIn URL',
		);

		foreach ( $social_fields as $field_id => $label ) {
			add_settings_field(
				$field_id,
				$label,
				array( $this, 'render_field' ),
				'road-cms-llmo',
				'road_cms_social',
				array(
					'field_id' => $field_id,
					'type'     => 'url',
				)
			);
		}

		// llms.txt Section
		add_settings_section(
			'road_cms_llms_txt',
			__( 'llms.txt Settings', 'road_cms' ),
			array( $this, 'render_llms_txt_section' ),
			'road-cms-llmo'
		);

		add_settings_field(
			'enable_llms_txt',
			__( 'Enable llms.txt', 'road_cms' ),
			array( $this, 'render_checkbox_field' ),
			'road-cms-llmo',
			'road_cms_llms_txt',
			array(
				'field_id' => 'enable_llms_txt',
				'label'    => __( 'Generate llms.txt file', 'road_cms' ),
			)
		);

		add_settings_field(
			'llms_txt_description',
			__( 'Site Description', 'road_cms' ),
			array( $this, 'render_field' ),
			'road-cms-llmo',
			'road_cms_llms_txt',
			array(
				'field_id'    => 'llms_txt_description',
				'type'        => 'textarea',
				'description' => __( 'Custom description for llms.txt. Leave empty to use site tagline.', 'road_cms' ),
			)
		);

		add_settings_field(
			'llms_txt_important_pages',
			__( 'Important Page IDs', 'road_cms' ),
			array( $this, 'render_field' ),
			'road-cms-llmo',
			'road_cms_llms_txt',
			array(
				'field_id'    => 'llms_txt_important_pages',
				'type'        => 'text',
				'description' => __( 'Comma-separated page IDs to include in llms.txt. Leave empty for auto-detection.', 'road_cms' ),
			)
		);

		add_settings_field(
			'llms_txt_custom_sections',
			__( 'Custom Sections', 'road_cms' ),
			array( $this, 'render_field' ),
			'road-cms-llmo',
			'road_cms_llms_txt',
			array(
				'field_id'    => 'llms_txt_custom_sections',
				'type'        => 'textarea',
				'rows'        => 8,
				'description' => __( 'Additional content to include in llms.txt (Markdown format).', 'road_cms' ),
			)
		);
	}

	/**
	 * Sanitize options
	 *
	 * @param array $input Input values.
	 * @return array
	 */
	public function sanitize_options( $input ) {
		$sanitized = array();

		// Checkboxes
		$checkbox_fields = array(
			'enable_website_schema',
			'enable_organization_schema',
			'enable_article_schema',
			'enable_breadcrumb_schema',
			'enable_faq_schema',
			'enable_llms_txt',
		);

		foreach ( $checkbox_fields as $field ) {
			$sanitized[ $field ] = ! empty( $input[ $field ] );
		}

		// Text fields
		$text_fields = array(
			'organization_name',
			'organization_phone',
			'llms_txt_important_pages',
		);

		foreach ( $text_fields as $field ) {
			$sanitized[ $field ] = isset( $input[ $field ] ) ? sanitize_text_field( $input[ $field ] ) : '';
		}

		// Email
		if ( isset( $input['organization_email'] ) ) {
			$sanitized['organization_email'] = sanitize_email( $input['organization_email'] );
		}

		// Textarea fields
		$textarea_fields = array(
			'organization_address',
			'llms_txt_description',
			'llms_txt_custom_sections',
		);

		foreach ( $textarea_fields as $field ) {
			$sanitized[ $field ] = isset( $input[ $field ] ) ? sanitize_textarea_field( $input[ $field ] ) : '';
		}

		// URL fields
		$url_fields = array(
			'social_facebook',
			'social_twitter',
			'social_instagram',
			'social_youtube',
			'social_linkedin',
		);

		foreach ( $url_fields as $field ) {
			$sanitized[ $field ] = isset( $input[ $field ] ) ? esc_url_raw( $input[ $field ] ) : '';
		}

		// Select fields
		if ( isset( $input['organization_type'] ) ) {
			$valid_types = array(
				'Organization', 'Corporation', 'LocalBusiness', 'Restaurant',
				'MedicalBusiness', 'LegalService', 'EducationalOrganization',
				'GovernmentOrganization', 'NGO',
			);
			$sanitized['organization_type'] = in_array( $input['organization_type'], $valid_types, true )
				? $input['organization_type']
				: 'Organization';
		}

		// Flush rewrite rules for llms.txt
		if ( ! empty( $sanitized['enable_llms_txt'] ) ) {
			flush_rewrite_rules();
		}

		return $sanitized;
	}

	/**
	 * Render settings page
	 */
	public function render_settings_page() {
		?>
		<div class="wrap road-cms-llmo-wrap">
			<h1><?php esc_html_e( 'Road CMS - LLMO Settings', 'road_cms' ); ?></h1>

			<div class="road-cms-llmo-info">
				<strong><?php esc_html_e( 'What is LLMO?', 'road_cms' ); ?></strong><br>
				<?php esc_html_e( 'LLMO (Large Language Model Optimization) helps AI systems like ChatGPT, Perplexity, and Google AI Overview better understand and reference your content.', 'road_cms' ); ?>
			</div>

			<form method="post" action="options.php">
				<?php
				settings_fields( 'road_cms_llmo' );
				do_settings_sections( 'road-cms-llmo' );
				submit_button();
				?>
			</form>

			<div class="road-cms-llmo-links">
				<strong><?php esc_html_e( 'Quick Links:', 'road_cms' ); ?></strong><br><br>
				<a href="<?php echo esc_url( home_url( '/llms.txt' ) ); ?>" target="_blank">
					<?php esc_html_e( 'View llms.txt', 'road_cms' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/llms-full.txt' ) ); ?>" target="_blank">
					<?php esc_html_e( 'View llms-full.txt', 'road_cms' ); ?>
				</a>
				<a href="https://search.google.com/test/rich-results" target="_blank">
					<?php esc_html_e( 'Test Structured Data', 'road_cms' ); ?>
				</a>
			</div>
		</div>
		<?php
	}

	/**
	 * Render structured data section
	 */
	public function render_structured_data_section() {
		echo '<p>' . esc_html__( 'Enable or disable specific structured data types. These help search engines and AI systems understand your content.', 'road_cms' ) . '</p>';
	}

	/**
	 * Render organization section
	 */
	public function render_organization_section() {
		echo '<p>' . esc_html__( 'Enter your organization details for structured data output.', 'road_cms' ) . '</p>';
	}

	/**
	 * Render social section
	 */
	public function render_social_section() {
		echo '<p>' . esc_html__( 'Enter your social media profile URLs. These will be included in the Organization schema.', 'road_cms' ) . '</p>';
	}

	/**
	 * Render llms.txt section
	 */
	public function render_llms_txt_section() {
		echo '<p>' . esc_html__( 'Configure the llms.txt file that helps AI crawlers understand your site structure.', 'road_cms' ) . '</p>';
	}

	/**
	 * Render checkbox field
	 *
	 * @param array $args Field arguments.
	 */
	public function render_checkbox_field( $args ) {
		$options = get_option( self::OPTION_NAME, array() );
		$value   = isset( $options[ $args['field_id'] ] ) ? $options[ $args['field_id'] ] : true;

		printf(
			'<label><input type="checkbox" name="%s[%s]" value="1" %s> %s</label>',
			esc_attr( self::OPTION_NAME ),
			esc_attr( $args['field_id'] ),
			checked( $value, true, false ),
			esc_html__( 'Enable', 'road_cms' )
		);
	}

	/**
	 * Render generic field
	 *
	 * @param array $args Field arguments.
	 */
	public function render_field( $args ) {
		$options = get_option( self::OPTION_NAME, array() );
		$value   = isset( $options[ $args['field_id'] ] ) ? $options[ $args['field_id'] ] : '';
		$type    = isset( $args['type'] ) ? $args['type'] : 'text';

		switch ( $type ) {
			case 'textarea':
				$rows = isset( $args['rows'] ) ? $args['rows'] : 4;
				printf(
					'<textarea name="%s[%s]" rows="%d" class="large-text">%s</textarea>',
					esc_attr( self::OPTION_NAME ),
					esc_attr( $args['field_id'] ),
					intval( $rows ),
					esc_textarea( $value )
				);
				break;

			case 'select':
				printf(
					'<select name="%s[%s]">',
					esc_attr( self::OPTION_NAME ),
					esc_attr( $args['field_id'] )
				);
				foreach ( $args['options'] as $option_value => $option_label ) {
					printf(
						'<option value="%s" %s>%s</option>',
						esc_attr( $option_value ),
						selected( $value, $option_value, false ),
						esc_html( $option_label )
					);
				}
				echo '</select>';
				break;

			default:
				printf(
					'<input type="%s" name="%s[%s]" value="%s" class="regular-text">',
					esc_attr( $type ),
					esc_attr( self::OPTION_NAME ),
					esc_attr( $args['field_id'] ),
					esc_attr( $value )
				);
		}

		if ( ! empty( $args['description'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( $args['description'] ) );
		}
	}
}
