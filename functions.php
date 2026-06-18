<?php
/**
 * Divi Child functions
 */

/**
 * Load parent + child stylesheets
 */
add_action( 'wp_enqueue_scripts', function() {
    // Parent theme stylesheet (Divi)
    wp_enqueue_style(
        'divi-parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( 'Divi' )->get( 'Version' )
    );

    // Child theme stylesheet
    wp_enqueue_style(
        'divi-child-style',
        get_stylesheet_uri(),
        array( 'divi-parent-style' ),
        wp_get_theme()->get( 'Version' )
    );
}, 20 );

/**
 * Allow up to 5x zoom: replace Divi viewport meta with your own
 */
add_action( 'wp_head', function() {
    remove_action( 'wp_head', 'et_add_viewport_meta' );
}, 0 );

add_action( 'wp_head', function() {
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=1" />' . "\n";
}, 1 );
