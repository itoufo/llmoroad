<?php
/**
 * Archive main template
 *
 * @package road_cms G3
 */

// Exclude to in case of filter search.
if ( ! is_search() ) {

	/**
	 * Archive title
	 */
	$archive_header_html = '';
	$post_top_info       = VK_Helpers::get_post_top_info();
	// Use post top page（ Archive title wrap to div ）.
	if ( $post_top_info['use'] || get_post_type() !== 'post' ) {
		if ( is_year() || is_month() || is_day() || is_tag() || is_tax() || is_category() ) {
			$archive_title       = get_the_archive_title();
			$archive_header_html = '<header class="archive-header"><h1 class="archive-header-title">' . $archive_title . '</h1></header>';

			// Warning : 'road_archive-header' is old hook name that this line is old filter name fall back.
			$archive_header_html = apply_filters( 'road_archive-header', $archive_header_html );

			echo wp_kses_post( apply_filters( 'road_archive_header', $archive_header_html ) );
		}
	}

	/**
	 * Archive description
	 */
	$archive_description_html = '';
	if ( is_category() || is_tax() || is_tag() ) {
		$archive_description = term_description();
		$page_number         = get_query_var( 'paged', 0 );
		if ( ! empty( $archive_description ) && 0 === $page_number ) {
			$archive_description_html = '<div class="archive-description">' . $archive_description . '</div>';
			echo wp_kses_post( apply_filters( 'road_archive_description', $archive_description_html ) );
		}
	}
}

$post_type_info = VK_Helpers::get_post_type_info();

do_action( 'road_loop_before' );
?>

<?php if ( have_posts() ) : ?>

	<?php if ( apply_filters( 'road_is_extend_loop', false ) ) { ?>

		<?php do_action( 'road_extend_loop' ); ?>

<?php } else { ?>

	<div class="<?php road_the_class_name( 'post-list' ); ?> vk_posts vk_posts-mainSection">

		<?php
		global $road_loop_item_count;
		$road_loop_item_count = 0;

		while ( have_posts() ) {
			the_post();

			road_get_template_part( 'template-parts/loop-item', $post_type_info['slug'] );

			$road_loop_item_count++;
			do_action( 'road_loop_item_after' );

		}
		?>

	</div><!-- [ /.post-list ] -->

<?php } ?>

	<?php
	$args = array(
		'mid_size'           => 1,
		'prev_text'          => '&laquo;',
		'next_text'          => '&raquo;',
		'type'               => 'list',
		'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'road_cms' ) . ' </span>',
	);
	$args = apply_filters( 'road_pagenation_array', $args );
	the_posts_pagination( $args );
	?>

<?php else : ?>

<div class="main-section-no-posts">
	<p>
		<?php echo wp_kses_post( road_get_no_post_text() ); ?>
	</p>
</div>
<?php endif; ?>

<?php do_action( 'road_loop_after' ); ?>
