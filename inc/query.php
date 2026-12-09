<?php
/**
 * diana custom query
 *
 * Prevents diana from running on WordPress versions prior to 4.1,
 * since this theme is not meant to be backward compatible beyond that and
 * relies on many newer functions and markup changes introduced in 4.1.
 *
 * @package WordPress
 * @subpackage Diana
 * subpackage Diana 1.0
 */

/**
 * Custom query for bac child categories
 *
 * subpackage Diana 1.0
 */
function diana_bac_custom_query( $query ){
    if(is_category('invitation-to-bid')){
        // $query->set( 'posts_per_page', -1 );
        // $query->set( 'category_name', 'invitation-to-bid' );
        // $query->set( 'post_type', 'post' );
        // $query->set( 'paged', 1 );
    }
}
// add_action('pre_get_posts', 'diana_bac_custom_query');

/**
 * Look up category IDs by slug, skipping any slug that has no category.
 *
 * @param array $slugs Category slugs.
 * @return array Category IDs that were found.
 */
function diana_get_category_ids_by_slugs( $slugs ) {
	$category_ids = array();
	foreach ( $slugs as $slug ) {
		$category = get_category_by_slug( $slug );
		if ( ! $category ) {
			continue;
		}
		$category_ids[] = $category->term_id;
	}
	return $category_ids;
}

/**
 * Hide BAC and career posts from the News page.
 */
function diana_news_query( $query ) {
	if ( is_admin() ) {
		return;
	}
	if ( $query->is_search ) {
		return;
	}
	if ( ! isset( $query->query['pagename'] ) ) {
		return;
	}
	if ( $query->query['pagename'] !== 'news' ) {
		return;
	}

	$excluded_category_ids = diana_get_category_ids_by_slugs( array( 'bac', 'career' ) );
	if ( empty( $excluded_category_ids ) ) {
		return;
	}

	$query->set( 'category__not_in', $excluded_category_ids );
}
add_action( 'pre_get_posts', 'diana_news_query' );
