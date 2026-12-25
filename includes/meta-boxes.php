<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'add_meta_boxes_cv_product', function () {
    // Replace the default "Excerpt" box with a clearly named one.
    remove_meta_box( 'postexcerpt', 'cv_product', 'normal' );
    add_meta_box( 'cv_short', 'Short Description', 'cablevault_short_box', 'cv_product', 'normal', 'high' );
    add_meta_box( 'cv_gallery', 'Secondary Images', 'cablevault_gallery_box', 'cv_product', 'side' );
} );

function cablevault_short_box( $post ) {
    echo '<textarea name="excerpt" rows="3" style="width:100%">' . esc_textarea( $post->post_excerpt ) . '</textarea>';
}

function cablevault_gallery_box( $post ) {
    $ids = array_filter( explode( ',', (string) get_post_meta( $post->ID, '_cv_gallery', true ) ) );
    wp_nonce_field( 'cv_save_gallery', 'cv_gallery_nonce' );
    echo '<div id="cv-gallery-preview">';
    foreach ( $ids as $id ) {
        echo wp_get_attachment_image( (int) $id, array( 60, 60 ) );
    }
    echo '</div>';
    echo '<input type="hidden" id="cv-gallery-ids" name="cv_gallery" value="' . esc_attr( implode( ',', $ids ) ) . '">';
    echo '<p><button type="button" class="button" id="cv-gallery-select">Select images</button> ';
    echo '<button type="button" class="button-link" id="cv-gallery-clear">Remove all</button></p>';
}

add_action( 'save_post_cv_product', function ( $post_id ) {
    if ( ! isset( $_POST['cv_gallery_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cv_gallery_nonce'] ), 'cv_save_gallery' ) ) {
        return;
    }
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    $raw = isset( $_POST['cv_gallery'] ) ? sanitize_text_field( wp_unslash( $_POST['cv_gallery'] ) ) : '';
    $ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
    update_post_meta( $post_id, '_cv_gallery', implode( ',', $ids ) );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'cv_product' !== get_current_screen()->post_type ) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script( 'cv-gallery', CABLEVAULT_URL . 'assets/gallery.js', array( 'jquery' ), filemtime( CABLEVAULT_PATH . 'assets/gallery.js' ), true );
} );
