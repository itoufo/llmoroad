<?php
/**
 * Singular main template
 *
 * @package road_cms G3
 */

if ( apply_filters( 'road_is_extend_single', false ) ) :
	do_action( 'road_extend_single' );
else :
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			$template = 'template-parts/entry-' . esc_attr( $post->post_name ) . '.php';
			$return   = locate_template( $template );
			if ( $return && get_post_type() !== $post->post_name ) {
				locate_template( $template, true );
			} else {
				road_get_template_part( 'template-parts/entry', get_post_type() );
			}

			do_action( 'road_comment_before' );
			comments_template( '', true );
			do_action( 'road_comment_after' );

			if ( apply_filters( 'road_is_next_prev', is_single(), 'next_prev' ) ) {
				road_get_template_part( 'template-parts/next-prev', get_post_type() );
			}
		endwhile;
	endif;
endif;
