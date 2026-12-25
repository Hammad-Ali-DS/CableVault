<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
cablevault_header();
?>
<main class="cv-wrap">
    <h1><?php echo esc_html( is_tax() ? single_term_title( '', false ) : 'Products' ); ?></h1>
    <div class="cv-grid">
        <?php while ( have_posts() ) : the_post(); ?>
            <a class="cv-card" href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail( 'medium' ); ?>
                <h2><?php the_title(); ?></h2>
                <p><?php echo esc_html( get_post_field( 'post_excerpt', get_the_ID() ) ); ?></p>
            </a>
        <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
</main>
<?php
cablevault_footer();
