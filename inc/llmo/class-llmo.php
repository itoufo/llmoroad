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
 * Main LLMO functionality loader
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
	 * Constructor
	 */
	private function __construct() {
		$this->llmo_dir = dirname( __FILE__ );
		$this->load_dependencies();
		$this->init();
	}

	/**
	 * Load dependencies
	 */
	private function load_dependencies() {
		require_once $this->llmo_dir . '/class-structured-data.php';
		require_once $this->llmo_dir . '/class-llms-txt.php';
		require_once $this->llmo_dir . '/class-llmo-admin.php';
	}

	/**
	 * Initialize LLMO features
	 */
	private function init() {
		// Initialize structured data
		Road_CMS_Structured_Data::get_instance();

		// Initialize llms.txt
		Road_CMS_LLMS_Txt::get_instance();

		// Initialize admin (only in admin)
		if ( is_admin() ) {
			Road_CMS_LLMO_Admin::get_instance();
		}

		// Add meta tags
		add_action( 'wp_head', array( $this, 'add_meta_tags' ), 1 );

		// Add semantic enhancements
		add_filter( 'the_content', array( $this, 'enhance_content_semantics' ), 99 );

		// Add time element to post dates
		add_filter( 'get_the_date', array( $this, 'wrap_date_in_time' ), 10, 3 );
		add_filter( 'get_the_modified_date', array( $this, 'wrap_modified_date_in_time' ), 10, 3 );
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
				echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c' ) ) . '">' . "\n";
				echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c' ) ) . '">' . "\n";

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
