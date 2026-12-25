<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function cablevault_register_content() {
    register_post_type( 'cv_product', array(
        'labels'      => array(
            'name'          => 'Products',
            'singular_name' => 'Product',
            'add_new_item'  => 'Add New Product',
            'edit_item'     => 'Edit Product',
            'all_items'     => 'All Products',
        ),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-products',
        'rewrite'     => array( 'slug' => 'products' ),
        'supports'    => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
    ) );

    register_taxonomy( 'cv_category', 'cv_product', array(
        'labels'            => array(
            'name'          => 'Product Categories',
            'singular_name' => 'Product Category',
            'add_new_item'  => 'Add New Category',
        ),
        'hierarchical'      => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'product-category' ),
    ) );
}
add_action( 'init', 'cablevault_register_content' );

// Some themes don't enable featured images.
add_action( 'after_setup_theme', function () {
    if ( ! current_theme_supports( 'post-thumbnails' ) ) {
        add_theme_support( 'post-thumbnails' );
    }
}, 99 );
