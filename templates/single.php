<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
cablevault_header();

while ( have_posts() ) :
    the_post();
    $id       = get_the_ID();
    $template = cablevault_elementor_template();

    if ( $template ) {
        echo '<main class="cv-elementor">' . \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $template ) . '</main>';
        continue;
    }
    ?>
    <main class="cv-wrap">
        <?php cablevault_part( 'breadcrumbs', $id ); ?>
        <div class="cv-hero">
            <div><?php cablevault_part( 'gallery', $id ); ?></div>
            <div>
                <?php
                foreach ( array( 'title', 'summary', 'details', 'options', 'quote' ) as $part ) {
                    cablevault_part( $part, $id );
                }
                ?>
            </div>
        </div>
        <?php cablevault_part( 'overview', $id ); ?>
    </main>
    <?php
endwhile;

cablevault_footer();
