<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Use the plugin's templates. A theme can override them in /cablevault/.
add_filter( 'template_include', function ( $template ) {
    $file = '';
    if ( is_singular( 'cv_product' ) ) {
        $file = 'single.php';
    } elseif ( is_post_type_archive( 'cv_product' ) || is_tax( 'cv_category' ) ) {
        $file = 'archive.php';
    }
    if ( ! $file ) {
        return $template;
    }
    $override = locate_template( 'cablevault/' . $file );
    return $override ? $override : CABLEVAULT_PATH . 'templates/' . $file;
} );

add_action( 'wp_enqueue_scripts', function () {
    wp_register_style( 'cv-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700&display=swap', array(), null );
    wp_register_style( 'cv-front', CABLEVAULT_URL . 'assets/front.css', array(), filemtime( CABLEVAULT_PATH . 'assets/front.css' ) );
    wp_register_script( 'cv-front', CABLEVAULT_URL . 'assets/front.js', array(), filemtime( CABLEVAULT_PATH . 'assets/front.js' ), true );
    if ( is_singular( 'cv_product' ) || is_post_type_archive( 'cv_product' ) || is_tax( 'cv_category' ) ) {
        wp_enqueue_style( 'cv-fonts' );
        wp_enqueue_style( 'cv-front' );
        wp_enqueue_script( 'cv-front' );
    }
}, 5 );

// Header and footer that work with both classic and block themes.
function cablevault_header() {
    if ( ! wp_is_block_theme() ) {
        get_header();
        return;
    }
    echo '<!DOCTYPE html><html ';
    language_attributes();
    echo '><head><meta charset="' . esc_attr( get_bloginfo( 'charset' ) ) . '"><meta name="viewport" content="width=device-width, initial-scale=1">';
    wp_head();
    echo '</head><body ';
    body_class();
    echo '>';
    wp_body_open();
    block_template_part( 'header' );
}

function cablevault_footer() {
    if ( ! wp_is_block_theme() ) {
        get_footer();
        return;
    }
    block_template_part( 'footer' );
    wp_footer();
    echo '</body></html>';
}

/* SEO: description, social tags and product schema. */
add_action( 'wp_head', function () {
    // Leave meta tags to a dedicated SEO plugin if one is active.
    if ( ! is_singular( 'cv_product' ) || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
        return;
    }
    $post        = get_queried_object();
    $title       = get_the_title( $post );
    $description = wp_html_excerpt( wp_strip_all_tags( $post->post_excerpt ? $post->post_excerpt : strip_shortcodes( $post->post_content ) ), 155, '…' );
    $image       = get_the_post_thumbnail_url( $post, 'large' );
    $url         = get_permalink( $post );

    echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta property="og:type" content="product">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
    if ( $image ) {
        echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
    }

    $schema = array_filter( array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        'name'        => $title,
        'description' => $description,
        'image'       => $image,
        'url'         => $url,
        'sku'         => get_post_meta( $post->ID, '_cv_sku', true ),
    ) );
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG ) . '</script>' . "\n";
}, 5 );
