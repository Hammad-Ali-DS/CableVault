<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Single-line fields. Add a line here to get a new field.
function cablevault_detail_fields() {
    return array(
        '_cv_sku'         => 'Product Code (SKU)',
        '_cv_conductor'            => 'Conductor',
        '_cv_insulation'           => 'Insulation',
        '_cv_voltage'              => 'Rated Voltage',
        '_cv_temperature'          => 'Max Operating Temperature',
        '_cv_packaging'            => 'Packaging',
        '_cv_sizes'                => 'Conductor Sizes in mm² (comma separated)',
    );
}

add_action( 'add_meta_boxes_cv_product', function () {
    add_meta_box( 'cv_details', 'Product Details', 'cablevault_details_box', 'cv_product', 'normal', 'high' );
    add_meta_box( 'cv_colors', 'Insulation Colors', 'cablevault_colors_box', 'cv_product', 'normal', 'high' );
} );

function cablevault_details_box( $post ) {
    wp_nonce_field( 'cv_save_details', 'cv_details_nonce' );
    foreach ( cablevault_detail_fields() as $key => $label ) {
        printf(
            '<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="text" id="%1$s" name="%1$s" value="%3$s" style="width:100%%"></p>',
            esc_attr( $key ),
            esc_html( $label ),
            esc_attr( get_post_meta( $post->ID, $key, true ) )
        );
    }
}

function cablevault_color_row( $index, $name = '', $hex = '#0000ff' ) {
    printf(
        '<p class="cv-color-row"><input type="text" name="cv_colors[%1$s][name]" value="%2$s" placeholder="Color name"> <input type="color" name="cv_colors[%1$s][hex]" value="%3$s"> <button type="button" class="button-link cv-color-remove">Remove</button></p>',
        esc_attr( $index ),
        esc_attr( $name ),
        esc_attr( $hex )
    );
}

function cablevault_colors_box( $post ) {
    $colors = get_post_meta( $post->ID, '_cv_colors', true );
    $colors = is_array( $colors ) ? array_values( $colors ) : array();

    echo '<div id="cv-color-list">';
    foreach ( $colors as $i => $color ) {
        cablevault_color_row( $i, $color['name'], $color['hex'] );
    }
    echo '</div>';
    echo '<script type="text/template" id="cv-color-template">';
    cablevault_color_row( '__i__' );
    echo '</script>';
    echo '<button type="button" class="button" id="cv-color-add">Add color</button>';
}

add_action( 'save_post_cv_product', function ( $post_id ) {
    if ( ! isset( $_POST['cv_details_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cv_details_nonce'] ), 'cv_save_details' ) ) {
        return;
    }
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    foreach ( array_keys( cablevault_detail_fields() ) as $key ) {
        $value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
        update_post_meta( $post_id, $key, $value );
    }

    $colors = array();
    $rows   = isset( $_POST['cv_colors'] ) && is_array( $_POST['cv_colors'] ) ? wp_unslash( $_POST['cv_colors'] ) : array();
    foreach ( $rows as $row ) {
        $name = isset( $row['name'] ) ? sanitize_text_field( $row['name'] ) : '';
        if ( '' === $name ) {
            continue;
        }
        $hex      = isset( $row['hex'] ) ? sanitize_hex_color( $row['hex'] ) : '';
        $colors[] = array( 'name' => $name, 'hex' => $hex ? $hex : '#000000' );
    }
    update_post_meta( $post_id, '_cv_colors', $colors );
} );
