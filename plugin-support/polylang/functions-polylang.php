<?php
function road_exclude_term_list_polylang( $exclusion ){
    $exclusion[] = 'language';
    $exclusion[] = 'post_translations';
    return $exclusion;
}
add_filter( 'vk_get_display_taxonomies_exclusion', 'road_exclude_term_list_polylang' );
add_filter( 'vk_breadcrumb_taxonomies_exludion', 'road_exclude_term_list_polylang' );