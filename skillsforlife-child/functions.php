<?php
/**
 * Skills for Life child theme - functions.php
 *
 * 1. Loads the parent theme's stylesheet (required for a child theme).
 * 2. Points WPSL's custom marker system (both the admin picker and the
 *    front-end marker images) at the parent theme's /wpsl-markers/ folder,
 *    since the actual marker files live there rather than in this child theme.
 * 3. Natural alphanumeric sort ("1st, 2nd ... 10th, 11th") for all SFL
 *    Scout Group shortcodes (group_list, sectionlist, groupsections, etc.).
 * 4. A [scout_group_count] shortcode - outputs just a number, the count
 *    of Scout Group entries, for dropping into a sentence.
 */


/* -------------------------------------------------------------------
 * 1. Load the parent theme's CSS.
 * ------------------------------------------------------------------- */

add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
});


/* -------------------------------------------------------------------
 * 2. Marker files live in the PARENT theme's /wpsl-markers/ folder, not
 *    this child theme. get_template_directory(_uri)() always resolves to
 *    the parent regardless of which child theme is active.
 * ------------------------------------------------------------------- */

if ( ! defined( 'WPSL_MARKER_URI' ) ) {
    define( 'WPSL_MARKER_URI', get_template_directory_uri() . '/wpsl-markers/' );
}

add_filter( 'wpsl_admin_marker_dir', function( $dir ) {
    return get_template_directory() . '/wpsl-markers/';
}, 20 );


/* -------------------------------------------------------------------
 * 3. Natural sort for Scout Group entries across all SFL shortcodes.
 *    Every SFL shortcode runs new WP_Query(['post_type' => 'wpsl_stores'])
 *    with no explicit ordering, so this covers them all in one place.
 * ------------------------------------------------------------------- */

add_action( 'pre_get_posts', function( $query ) {
    if ( ! is_admin() && $query->get( 'post_type' ) === 'wpsl_stores' ) {
        $query->set( 'orderby', 'title' );
        $query->set( 'order', 'ASC' );
    }
});

add_filter( 'the_posts', function( $posts, $query ) {
    if ( ! is_admin() && $query->get( 'post_type' ) === 'wpsl_stores' && ! empty( $posts ) ) {
        usort( $posts, function( $a, $b ) {
            return strnatcasecmp( $a->post_title, $b->post_title );
        });
    }
    return $posts;
}, 10, 2 );


/**
 * [scout_group_count] shortcode
 *
 * Outputs just a plain number - the count of Scout Group entries - for
 * dropping into a sentence, e.g. "We have [scout_group_count] groups
 * across the district."
 *
 * Usage:
 *   [scout_group_count]                          - every wpsl_stores entry
 *   [scout_group_count section="explorers"]       - only groups running that section
 *   [scout_group_count category="beavers"]        - filtered to a WPSL category (slug, if you use those)
 *   [scout_group_count exclude_district="true"]   - drop district-level entries
 *   [scout_group_count exclude_county="true"]     - drop county-level entries
 *
 * "section" queries SFL's own derived meta field (_sfl_wpsl_section), which
 * the plugin maintains automatically on every save specifically so section
 * membership can be queried cleanly - values are lowercase slugs (beavers,
 * cubs, scouts, explorers, etc.), one row per section a group runs.
 *
 * exclude_district/exclude_county match the same "group type" field SFL's
 * own shortcodes use (wpsl_group_type meta: 0 = group, 1 = district, 2 = county).
 */

add_shortcode( 'scout_group_count', function( $atts ) {

    $atts = shortcode_atts( array(
        'category'         => '',
        'section'          => '',
        'exclude_district' => '',
        'exclude_county'   => '',
    ), $atts, 'scout_group_count' );

    $query_args = array(
        'post_type'      => 'wpsl_stores',
        'posts_per_page' => -1,
        'fields'         => 'ids', // Just need the count, not full post objects.
    );

    if ( $atts['category'] ) {
        $query_args['tax_query'] = array(
            array(
                'taxonomy' => 'wpsl_store_category',
                'field'    => 'slug',
                'terms'    => array_map( 'trim', explode( ',', $atts['category'] ) ),
            ),
        );
    }

    $meta_query = array();

    if ( $atts['section'] ) {
        $meta_query[] = array(
            'key'     => '_sfl_wpsl_section',
            'value'   => sanitize_key( $atts['section'] ),
            'compare' => '=',
        );
    }

    if ( $atts['exclude_district'] ) {
        $meta_query[] = array(
            'key'     => 'wpsl_group_type',
            'value'   => 1, // 1 = district, per SFL_WPSL_GTYPES.
            'compare' => '!=',
        );
    }

    if ( $atts['exclude_county'] ) {
        $meta_query[] = array(
            'key'     => 'wpsl_group_type',
            'value'   => 2, // 2 = county, per SFL_WPSL_GTYPES.
            'compare' => '!=',
        );
    }

    if ( $meta_query ) {
        $query_args['meta_query'] = $meta_query;
    }

    $groups = new WP_Query( $query_args );

    return (string) $groups->found_posts;
});
