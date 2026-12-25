<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Prints one part of a product. Used by the default template and the Elementor widgets.
function cablevault_part( $part, $id ) {
    $meta   = function ( $key ) use ( $id ) {
        return (string) get_post_meta( $id, $key, true );
    };
    $images = array_filter( array_merge( array( get_post_thumbnail_id() ), array_map( 'absint', explode( ',', $meta( '_cv_gallery' ) ) ) ) );
    $colors = get_post_meta( $id, '_cv_colors', true );
    $sizes  = array_filter( array_map( 'trim', explode( ',', $meta( '_cv_sizes' ) ) ), 'strlen' );
    $terms  = get_the_terms( $id, 'cv_category' );
    $term   = $terms && ! is_wp_error( $terms ) ? $terms[0] : null;
    switch ( $part ) {
        case 'breadcrumbs':
            ?>
<nav class="cv-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
            <a href="<?php echo esc_url( get_post_type_archive_link( 'cv_product' ) ); ?>">Products</a> /
            <?php if ( $term ) : ?>
                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a> /
            <?php endif; ?>
            <span><?php echo esc_html( get_the_title( $id ) ); ?></span>
        </nav>
<?php
            break;
        case 'gallery':
            ?>
<div class="cv-gallery">
<?php if ( $images ) : ?>
                    <div class="cv-main"><?php echo wp_get_attachment_image( reset( $images ), 'large', false, array( 'class' => 'cv-main-image' ) ); ?></div>
                    <div class="cv-thumbs">
                        <?php foreach ( $images as $image_id ) : ?>
                            <button type="button" data-full="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'large' ) ); ?>"><?php echo wp_get_attachment_image( $image_id, 'thumbnail' ); ?></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
</div>
<?php
            break;
        case 'title':
            ?>
<h1><?php echo esc_html( get_the_title( $id ) ); ?></h1>
<?php
            break;
        case 'summary':
            ?>
<p><?php echo esc_html( get_post_field( 'post_excerpt', $id ) ); ?></p>
<?php
            break;
        case 'details':
            ?>
<dl class="cv-specs">
                    <?php foreach ( cablevault_detail_fields() as $key => $label ) :
                        if ( '_cv_sizes' === $key || '' === $meta( $key ) ) {
                            continue;
                        } ?>
                        <div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $meta( $key ) ); ?></dd></div>
                    <?php endforeach; ?>
                </dl>
<?php
            break;
        case 'options':
            ?>
<?php if ( is_array( $colors ) && $colors ) : ?>
                    <div class="cv-group">
                        <strong>Insulation Color: <span data-cv-label></span></strong>
                        <?php foreach ( $colors as $color ) : ?>
                            <button type="button" class="cv-swatch" style="background:<?php echo esc_attr( $color['hex'] ); ?>" data-value="<?php echo esc_attr( $color['name'] ); ?>" aria-label="<?php echo esc_attr( $color['name'] ); ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ( $sizes ) : ?>
                    <div class="cv-group">
                        <strong>Conductor Size: <span data-cv-label></span></strong>
                        <?php foreach ( $sizes as $size ) : ?>
                            <button type="button" class="cv-size" data-value="<?php echo esc_attr( $size ); ?> mm²"><?php echo esc_html( $size ); ?> mm²</button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
<?php
            break;
        case 'quote':
            ?>
<a class="cv-button" href="<?php echo esc_url( add_query_arg( 'product', rawurlencode( get_the_title( $id ) ), home_url( '/contact/' ) ) ); ?>">Request a Quote</a>
<?php
            break;
        case 'overview':
            ?>
<div class="cv-overview"><h2>Overview</h2><?php echo wp_kses_post( wpautop( do_shortcode( get_post_field( 'post_content', $id ) ) ) ); ?></div>
<?php
            break;
    }
}
