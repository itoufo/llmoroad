<?php
/**
 * LLMs.txt Generator for LLMO
 *
 * @package Road_CMS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Road_CMS_LLMS_Txt
 * Generates llms.txt file for AI crawlers
 */
class Road_CMS_LLMS_Txt {

	/**
	 * Instance
	 *
	 * @var Road_CMS_LLMS_Txt
	 */
	private static $instance = null;

	/**
	 * Get instance
	 *
	 * @return Road_CMS_LLMS_Txt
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
		add_action( 'init', array( $this, 'add_rewrite_rules' ) );
		add_action( 'template_redirect', array( $this, 'serve_llms_txt' ) );
		add_filter( 'query_vars', array( $this, 'add_query_vars' ) );

		// Flush rewrite rules on theme activation
		add_action( 'after_switch_theme', array( $this, 'flush_rewrite_rules' ) );
	}

	/**
	 * Add rewrite rules for llms.txt
	 */
	public function add_rewrite_rules() {
		add_rewrite_rule( '^llms\.txt$', 'index.php?road_cms_llms_txt=1', 'top' );
		add_rewrite_rule( '^llms-full\.txt$', 'index.php?road_cms_llms_txt=full', 'top' );
	}

	/**
	 * Add query vars
	 *
	 * @param array $vars Query vars.
	 * @return array
	 */
	public function add_query_vars( $vars ) {
		$vars[] = 'road_cms_llms_txt';
		return $vars;
	}

	/**
	 * Flush rewrite rules
	 */
	public function flush_rewrite_rules() {
		$this->add_rewrite_rules();
		flush_rewrite_rules();
	}

	/**
	 * Serve llms.txt content
	 */
	public function serve_llms_txt() {
		$llms_txt = get_query_var( 'road_cms_llms_txt' );

		if ( ! $llms_txt ) {
			return;
		}

		$options = get_option( 'road_cms_llmo_options', array() );

		// Check if llms.txt is enabled
		if ( isset( $options['enable_llms_txt'] ) && ! $options['enable_llms_txt'] ) {
			return;
		}

		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );

		if ( 'full' === $llms_txt ) {
			echo $this->generate_full_content();
		} else {
			echo $this->generate_content();
		}

		exit;
	}

	/**
	 * Generate llms.txt content
	 *
	 * @return string
	 */
	public function generate_content() {
		$options = get_option( 'road_cms_llmo_options', array() );
		$output  = array();

		// Site title and description
		$output[] = '# ' . get_bloginfo( 'name' );
		$output[] = '';

		$description = ! empty( $options['llms_txt_description'] )
			? $options['llms_txt_description']
			: get_bloginfo( 'description' );

		if ( $description ) {
			$output[] = '> ' . $description;
			$output[] = '';
		}

		// Site information
		$output[] = '## Site Information';
		$output[] = '';
		$output[] = '- URL: ' . home_url( '/' );
		$output[] = '- Language: ' . get_locale();

		if ( ! empty( $options['organization_name'] ) ) {
			$output[] = '- Organization: ' . $options['organization_name'];
		}

		$output[] = '';

		// Main pages
		$output[] = '## Main Pages';
		$output[] = '';

		// Front page
		$output[] = '- [Home](' . home_url( '/' ) . ')';

		// Important pages (customizable)
		$important_pages = $this->get_important_pages( $options );
		foreach ( $important_pages as $page ) {
			$output[] = '- [' . esc_html( $page['title'] ) . '](' . esc_url( $page['url'] ) . ')';
		}

		$output[] = '';

		// Categories
		$categories = get_categories( array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => true,
			'number'     => 10,
		) );

		if ( $categories ) {
			$output[] = '## Categories';
			$output[] = '';
			foreach ( $categories as $cat ) {
				$output[] = '- [' . esc_html( $cat->name ) . '](' . get_category_link( $cat->term_id ) . '): ' . $cat->description;
			}
			$output[] = '';
		}

		// Recent posts
		$recent_posts = get_posts( array(
			'numberposts' => 10,
			'post_status' => 'publish',
		) );

		if ( $recent_posts ) {
			$output[] = '## Recent Content';
			$output[] = '';
			foreach ( $recent_posts as $post ) {
				$excerpt = has_excerpt( $post->ID )
					? get_the_excerpt( $post->ID )
					: wp_trim_words( strip_tags( $post->post_content ), 20, '...' );
				$output[] = '- [' . esc_html( $post->post_title ) . '](' . get_permalink( $post->ID ) . '): ' . $excerpt;
			}
			$output[] = '';
		}

		// Custom sections from options
		if ( ! empty( $options['llms_txt_custom_sections'] ) ) {
			$output[] = $options['llms_txt_custom_sections'];
			$output[] = '';
		}

		// Optional sections
		$output[] = '## Optional';
		$output[] = '';
		$output[] = '- Full content: ' . home_url( '/llms-full.txt' );
		$output[] = '- Sitemap: ' . home_url( '/sitemap.xml' );
		$output[] = '- RSS Feed: ' . get_feed_link();

		return implode( "\n", $output );
	}

	/**
	 * Generate full llms.txt content with memory-efficient streaming
	 *
	 * @return string
	 */
	public function generate_full_content() {
		// Use output buffering for memory efficiency
		ob_start();

		// Include basic content
		echo $this->generate_content();
		echo "\n\n---\n\n";
		echo "# Full Content\n\n";

		// Process pages in small batches
		$this->output_posts_batch( 'page', 20, '## Pages' );

		// Process posts in small batches
		$this->output_posts_batch( 'post', 30, '## Posts' );

		return ob_get_clean();
	}

	/**
	 * Output posts in memory-efficient batches
	 *
	 * @param string $post_type Post type.
	 * @param int    $limit     Maximum posts to output.
	 * @param string $heading   Section heading.
	 */
	private function output_posts_batch( $post_type, $limit, $heading ) {
		global $wpdb;

		// Use direct query for memory efficiency - only get IDs first
		$post_ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts}
				WHERE post_type = %s AND post_status = 'publish'
				ORDER BY post_date DESC
				LIMIT %d",
				$post_type,
				$limit
			)
		);

		if ( empty( $post_ids ) ) {
			return;
		}

		echo "\n{$heading}\n\n";

		foreach ( $post_ids as $post_id ) {
			// Get minimal post data
			$post = get_post( $post_id );
			if ( ! $post ) {
				continue;
			}

			echo '### ' . esc_html( $post->post_title ) . "\n";
			echo 'URL: ' . get_permalink( $post_id ) . "\n";

			if ( 'post' === $post_type ) {
				echo 'Date: ' . mysql2date( 'Y-m-d', $post->post_date ) . "\n";

				// Get categories efficiently
				$terms = wp_get_post_terms( $post_id, 'category', array( 'fields' => 'names' ) );
				if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
					echo 'Categories: ' . implode( ', ', $terms ) . "\n";
				}
			}

			echo "\n";

			// Strip content without heavy apply_filters
			// Only process shortcodes, skip the_content filters for performance
			$content = $post->post_content;
			if ( has_blocks( $content ) ) {
				// For block content, render blocks but skip most filters
				$content = do_blocks( $content );
			} else {
				// For classic content, just do shortcodes
				$content = do_shortcode( $content );
			}
			echo wp_strip_all_tags( $content ) . "\n";

			echo "\n---\n\n";

			// Free memory
			wp_cache_delete( $post_id, 'posts' );
			wp_cache_delete( $post_id, 'post_meta' );
			clean_post_cache( $post_id );
		}
	}

	/**
	 * Get important pages
	 *
	 * @param array $options Options.
	 * @return array
	 */
	private function get_important_pages( $options ) {
		$pages = array();

		// Get from options if set
		if ( ! empty( $options['llms_txt_important_pages'] ) ) {
			$page_ids = array_map( 'intval', explode( ',', $options['llms_txt_important_pages'] ) );
			foreach ( $page_ids as $page_id ) {
				$page = get_post( $page_id );
				if ( $page && 'publish' === $page->post_status ) {
					$pages[] = array(
						'title' => $page->post_title,
						'url'   => get_permalink( $page->ID ),
					);
				}
			}
			return $pages;
		}

		// Auto-detect important pages
		$important_slugs = array(
			'about', 'about-us', 'company', 'service', 'services',
			'contact', 'privacy', 'privacy-policy', 'terms',
		);

		foreach ( $important_slugs as $slug ) {
			$page = get_page_by_path( $slug );
			if ( $page && 'publish' === $page->post_status ) {
				$pages[] = array(
					'title' => $page->post_title,
					'url'   => get_permalink( $page->ID ),
				);
			}
		}

		// Include pages from menu
		$menu_locations = get_nav_menu_locations();
		if ( ! empty( $menu_locations['header'] ) ) {
			$menu_items = wp_get_nav_menu_items( $menu_locations['header'] );
			if ( $menu_items ) {
				foreach ( $menu_items as $item ) {
					if ( 'page' === $item->object && ! $this->is_page_in_array( $item->object_id, $pages ) ) {
						$pages[] = array(
							'title' => $item->title,
							'url'   => $item->url,
						);
					}
				}
			}
		}

		return array_slice( $pages, 0, 15 ); // Limit to 15 pages
	}

	/**
	 * Check if page is already in array
	 *
	 * @param int   $page_id Page ID.
	 * @param array $pages Pages array.
	 * @return bool
	 */
	private function is_page_in_array( $page_id, $pages ) {
		$page_url = get_permalink( $page_id );
		foreach ( $pages as $page ) {
			if ( $page['url'] === $page_url ) {
				return true;
			}
		}
		return false;
	}
}
