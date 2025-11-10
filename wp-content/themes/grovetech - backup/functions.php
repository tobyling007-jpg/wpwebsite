<?php


/**
 * GroveTech functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @subpackage GroveTech
 * @since GroveTech 1.0
 */

 function grovetech_block_assets(){
    // Enqueue theme stylesheet for the front-end.
    wp_enqueue_style( 'grovetech-style', get_stylesheet_directory_uri() . '/style.css', array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_style( 'fontawesome', get_stylesheet_directory_uri() . '/assets/font-awesome/css/all.css', array(), '5.15.3' );
	wp_enqueue_style( 'animatecss', get_stylesheet_directory_uri() . '/assets/css/animate.css');
	wp_enqueue_script('wow-script', get_stylesheet_directory_uri() . '/assets/js/wow.js', array('jquery'));
	wp_enqueue_script('grovetech-main-script', get_stylesheet_directory_uri() . '/assets/js/script.js', array('jquery'), '1.0.0', true);
	wp_enqueue_script('jquery-sticky', get_stylesheet_directory_uri() . '/assets/js/jquery-sticky.js', array('jquery') );    
}

add_action('enqueue_block_assets', 'grovetech_block_assets');

// register own theme pattern


register_nav_menus(array(
    'primary' => __('Primary Menu', 'mytheme'),
    'footer'  => __('Footer Menu', 'mytheme')
));
//注册菜单





function grovetech_register_pattern_category() {

	$patterns = array();

	$block_pattern_categories = array(
		'grovetech' => array( 'label' => __( 'GroveTech', 'grovetech' ) )
	);

	$block_pattern_categories = apply_filters( 'grovetech_block_pattern_categories', $block_pattern_categories );

	foreach ( $block_pattern_categories as $name => $properties ) {
		if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $name ) ) {
			register_block_pattern_category( $name, $properties );
		}
	}
}

add_action( 'init', 'grovetech_register_pattern_category');