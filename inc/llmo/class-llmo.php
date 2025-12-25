<?php
/**
 * LLMO Main Class
 *
 * @package Road_CMS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Road_CMS_LLMO
 * Main LLMO functionality loader with lazy loading for memory efficiency
 */
class Road_CMS_LLMO {

	/**
	 * Instance
	 *
	 * @var Road_CMS_LLMO
	 */
	private static $instance = null;

	/**
	 * LLMO directory path
	 *
	 * @var string
	 */
	private $llmo_dir;

	/**
	 * Whether dependencies are loaded
	 *
	 * @var bool
	 */
	private $dependencies_loaded = false;

	/**
	 * Get instance
	 *
	 * @return Road_CMS_LLMO
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor - minimal initialization
	 */
	private function __construct() {
		$this->llmo_dir = dirname( __FILE__ );

		// Defer heavy initialization until WordPress is ready
		add_action( 'init', array( $this, 'deferred_init' ), 20 );
	}

	/**
	 * Deferred initialization - called after init action
	 */
	public function deferred_init() {
		// Skip on AJAX requests unless specifically needed
		if ( wp_doing_ajax() ) {
			return;
		}

		// Skip on REST API requests
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return;
		}

		// Load dependencies lazily
		$this->load_dependencies();
		$this->init();
	}

	/**
	 * Load dependencies only when needed
	 */
	private function load_dependencies() {
		if ( $this->dependencies_loaded ) {
			return;
		}

		// Only load llms.txt handler (lightweight, handles rewrite rules)
		require_once $this->llmo_dir . '/class-llms-txt.php';
		Road_CMS_LLMS_Txt::get_instance();

		// Load admin only in admin context
		if ( is_admin() ) {
			require_once $this->llmo_dir . '/class-llmo-admin.php';
			Road_CMS_LLMO_Admin::get_instance();
		}

		// Load structured data only on frontend singular/front pages
		if ( ! is_admin() ) {
			add_action( 'wp', array( $this, 'maybe_load_structured_data' ), 5 );
		}

		$this->dependencies_loaded = true;
	}

	/**
	 * Conditionally load structured data
	 */
	public function maybe_load_structured_data() {
		// Only load on pages that need structured data
		if ( is_singular() || is_front_page() || is_archive() ) {
			require_once $this->llmo_dir . '/class-structured-data.php';
			Road_CMS_Structured_Data::get_instance();
		}
	}

	/**
	 * Initialize LLMO features
	 */
	private function init() {
		// Only add frontend filters on frontend
		if ( ! is_admin() ) {
			// Add meta tags - only on singular pages
			add_action( 'wp_head', array( $this, 'add_meta_tags' ), 1 );

			// Add semantic enhancements - only on singular pages
			add_filter( 'the_content', array( $this, 'enhance_content_semantics' ), 99 );

			// Add time element to post dates - only on frontend
			add_filter( 'get_the_date', array( $this, 'wrap_date_in_time' ), 10, 3 );
			add_filter( 'get_the_modified_date', array( $this, 'wrap_modified_date_in_time' ), 10, 3 );
		}
	}

	/**
	 * Add meta tags for LLMO
	 */
	public function add_meta_tags() {
		// AI-friendly meta description
		if ( is_singular() ) {
			global $post;
			$description = has_excerpt( $post->ID )
				? get_the_excerpt( $post->ID )
				: wp_trim_words( strip_tags( $post->post_content ), 30, '...' );

			if ( $description ) {
				echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
			}

			// Article specific meta
			if ( is_single() ) {
				// Use mysql2date directly to get clean ISO format without HTML wrapping
				$published_date = mysql2date( 'c', $post->post_date );
				$modified_date  = mysql2date( 'c', $post->post_modified );
				echo '<meta property="article:published_time" content="' . esc_attr( $published_date ) . '">' . "\n";
				echo '<meta property="article:modified_time" content="' . esc_attr( $modified_date ) . '">' . "\n";

				$author = get_the_author();
				if ( $author ) {
					echo '<meta property="article:author" content="' . esc_attr( $author ) . '">' . "\n";
				}

				$categories = get_the_category();
				if ( $categories ) {
					echo '<meta property="article:section" content="' . esc_attr( $categories[0]->name ) . '">' . "\n";
				}

				$tags = get_the_tags();
				if ( $tags ) {
					foreach ( $tags as $tag ) {
						echo '<meta property="article:tag" content="' . esc_attr( $tag->name ) . '">' . "\n";
					}
				}
			}
		} elseif ( is_front_page() ) {
			$description = get_bloginfo( 'description' );
			if ( $description ) {
				echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
			}
		}

		// Canonical URL
		if ( is_singular() ) {
			echo '<link rel="canonical" href="' . esc_url( get_permalink() ) . '">' . "\n";
		}

		// Language
		echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '">' . "\n";
	}

	/**
	 * Enhance content semantics
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	public function enhance_content_semantics( $content ) {
		if ( ! is_singular() || is_admin() ) {
			return $content;
		}

		// Add section wrapper to content with multiple headings
		if ( preg_match_all( '/<h([2-4])[^>]*>/i', $content, $matches ) ) {
			if ( count( $matches[0] ) > 1 ) {
				// Add data attributes for AI parsing
				$content = preg_replace(
					'/<h([2-4])([^>]*)>/i',
					'<h$1$2 data-section="true">',
					$content
				);
			}
		}

		// Enhance definition lists if present
		$content = preg_replace(
			'/<dl([^>]*)>/i',
			'<dl$1 role="list" itemscope itemtype="https://schema.org/DefinedTermSet">',
			$content
		);

		$content = preg_replace(
			'/<dt([^>]*)>/i',
			'<dt$1 itemprop="hasDefinedTerm" itemscope itemtype="https://schema.org/DefinedTerm">',
			$content
		);

		$content = preg_replace(
			'/<dd([^>]*)>/i',
			'<dd$1 itemprop="definition">',
			$content
		);

		return $content;
	}

	/**
	 * Wrap date in time element
	 *
	 * @param string      $the_date Formatted date.
	 * @param string      $format   Date format.
	 * @param int|WP_Post $post     Post object or ID.
	 * @return string
	 */
	public function wrap_date_in_time( $the_date, $format = '', $post = null ) {
		if ( is_admin() || empty( $the_date ) ) {
			return $the_date;
		}

		// Already wrapped check
		if ( strpos( $the_date, '<time' ) !== false ) {
			return $the_date;
		}

		$post = get_post( $post );
		if ( ! $post ) {
			return $the_date;
		}

		// Use mysql2date directly to avoid infinite loop
		$datetime = mysql2date( 'c', $post->post_date );

		return sprintf(
			'<time datetime="%s" itemprop="datePublished">%s</time>',
			esc_attr( $datetime ),
			$the_date
		);
	}

	/**
	 * Wrap modified date in time element
	 *
	 * @param string      $the_date Formatted date.
	 * @param string      $format   Date format.
	 * @param int|WP_Post $post     Post object or ID.
	 * @return string
	 */
	public function wrap_modified_date_in_time( $the_date, $format = '', $post = null ) {
		if ( is_admin() || empty( $the_date ) ) {
			return $the_date;
		}

		// Already wrapped check
		if ( strpos( $the_date, '<time' ) !== false ) {
			return $the_date;
		}

		$post = get_post( $post );
		if ( ! $post ) {
			return $the_date;
		}

		// Use mysql2date directly to avoid infinite loop
		$datetime = mysql2date( 'c', $post->post_modified );

		return sprintf(
			'<time datetime="%s" itemprop="dateModified">%s</time>',
			esc_attr( $datetime ),
			$the_date
		);
	}

	/**
	 * Get LLMO options
	 *
	 * @return array
	 */
	public static function get_options() {
		return get_option( 'road_cms_llmo_options', array() );
	}
}

// Initialize
Road_CMS_LLMO::get_instance();
