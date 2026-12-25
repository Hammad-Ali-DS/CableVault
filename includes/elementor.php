<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// The saved Elementor template chosen for product pages, or 0.
function cablevault_elementor_template() {
    $id = (int) get_option( 'cv_elementor_template' );
    return $id && did_action( 'elementor/loaded' ) && 'publish' === get_post_status( $id ) ? $id : 0;
}

add_action( 'elementor/elements/categories_registered', function ( $manager ) {
    $manager->add_category( 'cablevault', array( 'title' => 'CableVault' ) );
} );

add_action( 'elementor/widgets/register', function ( $manager ) {
    require_once CABLEVAULT_PATH . 'includes/widget.php';
    $widgets = array(
        'breadcrumbs' => array( 'Breadcrumbs', 'eicon-product-breadcrumbs' ),
        'gallery'     => array( 'Image Gallery', 'eicon-product-images' ),
        'title'       => array( 'Product Title', 'eicon-product-title' ),
        'summary'     => array( 'Short Description', 'eicon-product-description' ),
        'details'     => array( 'Product Details', 'eicon-product-info' ),
        'options'     => array( 'Color and Size', 'eicon-product-meta' ),
        'quote'       => array( 'Quote Button', 'eicon-button' ),
        'overview'    => array( 'Long Description', 'eicon-post-content' ),
    );
    foreach ( $widgets as $part => $info ) {
        $manager->register( new CableVault_Widget( array(), array( 'part' => $part, 'title' => $info[0], 'icon' => $info[1] ) ) );
    }
} );

// Products -> Design: pick the template.
add_action( 'admin_init', function () {
    register_setting( 'cv_design', 'cv_elementor_template', array( 'sanitize_callback' => 'absint' ) );
} );

add_action( 'admin_menu', function () {
    add_submenu_page( 'edit.php?post_type=cv_product', 'Product Page Design', 'Design', 'manage_options', 'cv-design', function () {
        $templates = get_posts( array( 'post_type' => 'elementor_library', 'numberposts' => -1, 'post_status' => 'publish' ) );
        echo '<div class="wrap"><h1>Product Page Design</h1><form method="post" action="options.php">';
        settings_fields( 'cv_design' );
        echo '<p><label>Elementor template: <select name="cv_elementor_template"><option value="0">CableVault default</option>';
        foreach ( $templates as $template ) {
            printf( '<option value="%d" %s>%s</option>', (int) $template->ID, selected( get_option( 'cv_elementor_template' ), $template->ID, false ), esc_html( $template->post_title ) );
        }
        echo '</select></label></p>';
        submit_button();
        echo '</form></div>';
    } );
} );
