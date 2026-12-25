<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
cablevault_header();

while ( have_posts() ) :
    the_post();
    $id     = get_the_ID();
    $meta   = function ( $key ) use ( $id ) {
        return (string) get_post_meta( $id, $key, true );
    };
    $images = array_filter( array_merge( array( get_post_thumbnail_id() ), array_map( 'absint', explode( ',', $meta( '_cv_gallery' ) ) ) ) );
    $colors = get_post_meta( $id, '_cv_colors', true );
    $sizes  = array_filter( array_map( 'trim', explode( ',', $meta( '_cv_sizes' ) ) ), 'strlen' );
    $terms  = get_the_terms( $id, 'cv_category' );
    $term   = $terms && ! is_wp_error( $terms ) ? $terms[0] : null;
    ?>
    <main class="cv-wrap">
        <nav class="cv-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
            <a href="<?php echo esc_url( get_post_type_archive_link( 'cv_product' ) ); ?>">Products</a> /
            <?php if ( $term ) : ?>
                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a> /
            <?php endif; ?>
            <span><?php the_title(); ?></span>
        </nav>

        <div class="cv-hero">
            <div>
                <?php if ( $images ) : ?>
                    <div class="cv-main"><?php echo wp_get_attachment_image( reset( $images ), 'large', false, array( 'id' => 'cv-main-image' ) ); ?></div>
                    <div class="cv-thumbs">
                        <?php foreach ( $images as $image_id ) : ?>
                            <button type="button" data-full="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'large' ) ); ?>"><?php echo wp_get_attachment_image( $image_id, 'thumbnail' ); ?></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <h1><?php the_title(); ?></h1>
                <p><?php echo esc_html( get_post_field( 'post_excerpt', $id ) ); ?></p>

                <dl class="cv-specs">
                    <?php foreach ( cablevault_detail_fields() as $key => $label ) :
                        if ( '_cv_sizes' === $key || '' === $meta( $key ) ) {
                            continue;
                        } ?>
                        <div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $meta( $key ) ); ?></dd></div>
                    <?php endforeach; ?>
                </dl>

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

                <a class="cv-button" href="<?php echo esc_url( add_query_arg( 'product', rawurlencode( get_the_title() ), home_url( '/contact/' ) ) ); ?>">Request a Quote</a>
            </div>
        </div>

        <section class="cv-overview">
            <h2>Overview</h2>
            <?php the_content(); ?>
        </section>
    </main>
    <?php
endwhile;

cablevault_footer();
