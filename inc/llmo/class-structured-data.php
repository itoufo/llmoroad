<?php
/**
 * Structured Data (JSON-LD) Manager for LLMO
 *
 * @package Road_CMS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Road_CMS_Structured_Data
 * Manages JSON-LD structured data output for better AI discoverability
 */
class Road_CMS_Structured_Data {

	/**
	 * Instance
	 *
	 * @var Road_CMS_Structured_Data
	 */
	private static $instance = null;

	/**
	 * Stored schemas
	 *
	 * @var array
	 */
	private $schemas = array();

	/**
	 * Get instance
	 *
	 * @return Road_CMS_Structured_Data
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
		// Generate and output schemas at wp_head for efficiency
		// This runs later, after 'wp' action, so all conditionals work
		add_action( 'wp_head', array( $this, 'output_structured_data' ), 2 );
	}

	/**
	 * Generate schemas based on current page
	 */
	public function generate_schemas() {
		$options = get_option( 'road_cms_llmo_options', array() );

		// WebSite Schema (always output on front page)
		if ( is_front_page() && $this->is_schema_enabled( 'website', $options ) ) {
			$this->add_website_schema();
		}

		// Organization Schema
		if ( $this->is_schema_enabled( 'organization', $options ) ) {
			$this->add_organization_schema();
		}

		// Article Schema for single posts/pages
		if ( is_singular() && $this->is_schema_enabled( 'article', $options ) ) {
			$this->add_article_schema();
		}

		// BreadcrumbList Schema
		if ( ! is_front_page() && $this->is_schema_enabled( 'breadcrumb', $options ) ) {
			$this->add_breadcrumb_schema();
		}

		// FAQ Schema (if FAQ block exists)
		if ( is_singular() && $this->is_schema_enabled( 'faq', $options ) ) {
			$this->add_faq_schema();
		}
	}

	/**
	 * Check if schema type is enabled
	 *
	 * @param string $type Schema type.
	 * @param array  $options Options array.
	 * @return bool
	 */
	private function is_schema_enabled( $type, $options ) {
		$key = 'enable_' . $type . '_schema';
		return ! isset( $options[ $key ] ) || $options[ $key ];
	}

	/**
	 * Add WebSite schema
	 */
	private function add_website_schema() {
		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'WebSite',
			'@id'             => home_url( '/#website' ),
			'url'             => home_url( '/' ),
			'name'            => get_bloginfo( 'name' ),
			'description'     => get_bloginfo( 'description' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => home_url( '/?s={search_term_string}' ),
				),
				'query-input' => 'required name=search_term_string',
			),
		);

		// Add language
		$schema['inLanguage'] = get_locale();

		$this->schemas[] = $schema;
	}

	/**
	 * Add Organization schema
	 */
	private function add_organization_schema() {
		$options = get_option( 'road_cms_llmo_options', array() );

		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => ! empty( $options['organization_type'] ) ? $options['organization_type'] : 'Organization',
			'@id'      => home_url( '/#organization' ),
			'name'     => ! empty( $options['organization_name'] ) ? $options['organization_name'] : get_bloginfo( 'name' ),
			'url'      => home_url( '/' ),
		);

		// Logo
		$custom_logo_id = get_theme_mod( 'custom_logo' );
		if ( $custom_logo_id ) {
			$logo_url        = wp_get_attachment_image_url( $custom_logo_id, 'full' );
			$schema['logo']  = array(
				'@type' => 'ImageObject',
				'@id'   => home_url( '/#logo' ),
				'url'   => $logo_url,
			);
			$schema['image'] = $schema['logo'];
		}

		// Contact info
		if ( ! empty( $options['organization_email'] ) ) {
			$schema['email'] = $options['organization_email'];
		}
		if ( ! empty( $options['organization_phone'] ) ) {
			$schema['telephone'] = $options['organization_phone'];
		}
		if ( ! empty( $options['organization_address'] ) ) {
			$schema['address'] = array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $options['organization_address'],
			);
		}

		// Social profiles
		$social_urls = array();
		$social_keys = array( 'facebook', 'twitter', 'instagram', 'youtube', 'linkedin' );
		foreach ( $social_keys as $key ) {
			if ( ! empty( $options[ 'social_' . $key ] ) ) {
				$social_urls[] = $options[ 'social_' . $key ];
			}
		}
		if ( ! empty( $social_urls ) ) {
			$schema['sameAs'] = $social_urls;
		}

		$this->schemas[] = $schema;
	}

	/**
	 * Add Article schema
	 */
	private function add_article_schema() {
		global $post;

		if ( ! $post ) {
			return;
		}

		$post_type = is_page() ? 'WebPage' : 'Article';

		// Use mysql2date directly to get clean ISO format without HTML wrapping
		$published_date = mysql2date( 'c', $post->post_date );
		$modified_date  = mysql2date( 'c', $post->post_modified );

		$schema = array(
			'@context'      => 'https://schema.org',
			'@type'         => $post_type,
			'@id'           => get_permalink( $post->ID ) . '#article',
			'headline'      => get_the_title( $post->ID ),
			'url'           => get_permalink( $post->ID ),
			'datePublished' => $published_date,
			'dateModified'  => $modified_date,
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => get_permalink( $post->ID ),
			),
		);

		// Description
		$excerpt = has_excerpt( $post->ID ) ? get_the_excerpt( $post->ID ) : wp_trim_words( strip_tags( $post->post_content ), 55 );
		if ( $excerpt ) {
			$schema['description'] = $excerpt;
		}

		// Featured image
		if ( has_post_thumbnail( $post->ID ) ) {
			$image_id   = get_post_thumbnail_id( $post->ID );
			$image_data = wp_get_attachment_image_src( $image_id, 'full' );
			if ( $image_data ) {
				$schema['image'] = array(
					'@type'  => 'ImageObject',
					'url'    => $image_data[0],
					'width'  => $image_data[1],
					'height' => $image_data[2],
				);
			}
		}

		// Author
		$author_id = $post->post_author;
		$schema['author'] = array(
			'@type' => 'Person',
			'@id'   => get_author_posts_url( $author_id ) . '#author',
			'name'  => get_the_author_meta( 'display_name', $author_id ),
			'url'   => get_author_posts_url( $author_id ),
		);

		// Publisher (organization)
		$schema['publisher'] = array(
			'@type' => 'Organization',
			'@id'   => home_url( '/#organization' ),
			'name'  => get_bloginfo( 'name' ),
		);

		$custom_logo_id = get_theme_mod( 'custom_logo' );
		if ( $custom_logo_id ) {
			$logo_url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
			$schema['publisher']['logo'] = array(
				'@type' => 'ImageObject',
				'url'   => $logo_url,
			);
		}

		// Word count
		$word_count = str_word_count( strip_tags( $post->post_content ) );
		if ( $word_count > 0 ) {
			$schema['wordCount'] = $word_count;
		}

		// Categories/Keywords for posts
		if ( 'post' === $post->post_type ) {
			$categories = get_the_category( $post->ID );
			if ( $categories ) {
				$keywords = array();
				foreach ( $categories as $cat ) {
					$keywords[] = $cat->name;
				}
				$tags = get_the_tags( $post->ID );
				if ( $tags ) {
					foreach ( $tags as $tag ) {
						$keywords[] = $tag->name;
					}
				}
				$schema['keywords'] = implode( ', ', $keywords );

				// Article section (first category)
				$schema['articleSection'] = $categories[0]->name;
			}
		}

		// Language
		$schema['inLanguage'] = get_locale();

		$this->schemas[] = $schema;
	}

	/**
	 * Add BreadcrumbList schema
	 */
	private function add_breadcrumb_schema() {
		$items = array();
		$position = 1;

		// Home
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $position++,
			'name'     => __( 'Home', 'road_cms' ),
			'item'     => home_url( '/' ),
		);

		if ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $position++,
					'name'     => $term->name,
					'item'     => get_term_link( $term ),
				);
			}
		} elseif ( is_singular( 'post' ) ) {
			// Category
			$categories = get_the_category();
			if ( $categories ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $position++,
					'name'     => $categories[0]->name,
					'item'     => get_category_link( $categories[0]->term_id ),
				);
			}
			// Current post
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $position++,
				'name'     => get_the_title(),
				'item'     => get_permalink(),
			);
		} elseif ( is_page() ) {
			global $post;
			$ancestors = get_post_ancestors( $post );
			$ancestors = array_reverse( $ancestors );

			foreach ( $ancestors as $ancestor_id ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $position++,
					'name'     => get_the_title( $ancestor_id ),
					'item'     => get_permalink( $ancestor_id ),
				);
			}

			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $position++,
				'name'     => get_the_title(),
				'item'     => get_permalink(),
			);
		} elseif ( is_archive() ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $position++,
				'name'     => get_the_archive_title(),
				'item'     => get_post_type_archive_link( get_post_type() ),
			);
		}

		if ( count( $items ) > 1 ) {
			$schema = array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $items,
			);

			$this->schemas[] = $schema;
		}
	}

	/**
	 * Add FAQ schema from content
	 */
	private function add_faq_schema() {
		global $post;

		if ( ! $post ) {
			return;
		}

		$content = $post->post_content;

		// Look for FAQ patterns in content
		// Pattern 1: H3 as question followed by paragraph as answer
		// Pattern 2: Definition list
		// Pattern 3: FAQ blocks

		$faq_items = array();

		// Check for Gutenberg FAQ blocks
		if ( has_blocks( $content ) ) {
			$blocks = parse_blocks( $content );
			$faq_items = $this->extract_faq_from_blocks( $blocks );
		}

		// Check for custom FAQ pattern (Q: and A:)
		if ( empty( $faq_items ) ) {
			$faq_items = $this->extract_faq_from_qa_pattern( $content );
		}

		if ( ! empty( $faq_items ) ) {
			$schema = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => array(),
			);

			foreach ( $faq_items as $item ) {
				$schema['mainEntity'][] = array(
					'@type'          => 'Question',
					'name'           => $item['question'],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $item['answer'],
					),
				);
			}

			$this->schemas[] = $schema;
		}
	}

	/**
	 * Extract FAQ from Gutenberg blocks
	 *
	 * @param array $blocks Parsed blocks.
	 * @return array FAQ items.
	 */
	private function extract_faq_from_blocks( $blocks ) {
		$faq_items = array();

		foreach ( $blocks as $block ) {
			// Check for VK FAQ block or similar
			if ( 'vk-blocks/faq' === $block['blockName'] || 'core/details' === $block['blockName'] ) {
				if ( ! empty( $block['attrs']['question'] ) && ! empty( $block['attrs']['answer'] ) ) {
					$faq_items[] = array(
						'question' => strip_tags( $block['attrs']['question'] ),
						'answer'   => strip_tags( $block['attrs']['answer'] ),
					);
				}
			}

			// Recursively check inner blocks
			if ( ! empty( $block['innerBlocks'] ) ) {
				$faq_items = array_merge( $faq_items, $this->extract_faq_from_blocks( $block['innerBlocks'] ) );
			}
		}

		return $faq_items;
	}

	/**
	 * Extract FAQ from Q: A: pattern in content
	 *
	 * @param string $content Post content.
	 * @return array FAQ items.
	 */
	private function extract_faq_from_qa_pattern( $content ) {
		$faq_items = array();

		// Match Q: ... A: ... pattern
		if ( preg_match_all( '/(?:Q:|質問[:：]|【Q】)\s*(.+?)(?:\n|\r\n)(?:A:|回答[:：]|【A】)\s*(.+?)(?=(?:Q:|質問[:：]|【Q】)|\z)/is', $content, $matches, PREG_SET_ORDER ) ) {
			foreach ( $matches as $match ) {
				$faq_items[] = array(
					'question' => trim( strip_tags( $match[1] ) ),
					'answer'   => trim( strip_tags( $match[2] ) ),
				);
			}
		}

		return $faq_items;
	}

	/**
	 * Output structured data
	 */
	public function output_structured_data() {
		if ( empty( $this->schemas ) ) {
			return;
		}

		foreach ( $this->schemas as $schema ) {
			echo "\n<!-- Road CMS LLMO: Structured Data -->\n";
			echo '<script type="application/ld+json">' . "\n";
			echo wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
			echo "\n</script>\n";
		}
	}

	/**
	 * Add custom schema
	 *
	 * @param array $schema Schema array.
	 */
	public function add_schema( $schema ) {
		$this->schemas[] = $schema;
	}
}
