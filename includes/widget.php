<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// One class, registered once per product part.
class CableVault_Widget extends \Elementor\Widget_Base {
    private $info;

    public function __construct( $data = array(), $args = null ) {
        // Elementor creates later instances from this same $args array.
        $this->info = $args;
        parent::__construct( $data, $args );
    }

    public function get_name() {
        return 'cablevault_' . $this->info['part'];
    }
    public function get_title() {
        return $this->info['title'];
    }
    public function get_icon() {
        return $this->info['icon'];
    }
    public function get_categories() {
        return array( 'cablevault' );
    }
    public function get_style_depends() {
        return array( 'cv-fonts', 'cv-front' );
    }
    public function get_script_depends() {
        return array( 'cv-front' );
    }

    protected function register_controls() {
        $target = 'quote' === $this->info['part'] ? '{{WRAPPER}} .cv-button' : '{{WRAPPER}} .cv-part, {{WRAPPER}} .cv-part :is(h1,h2,p,a,dt,dd,strong,span)';

        $this->start_controls_section( 'cv_style', array( 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
        $this->add_control( 'cv_color', array(
            'label'     => 'Text Color',
            'type'      => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( $target => 'color: {{VALUE}};' ),
        ) );
        if ( 'quote' === $this->info['part'] ) {
            $this->add_control( 'cv_background', array(
                'label'     => 'Background Color',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array( $target => 'background-color: {{VALUE}};' ),
            ) );
        }
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array( 'name' => 'cv_typography', 'selector' => $target ) );
        $this->end_controls_section();
    }

    protected function render() {
        $id = get_the_ID();
        // In the editor there is no current product, so preview the newest one.
        if ( 'cv_product' !== get_post_type( $id ) ) {
            $latest = get_posts( array( 'post_type' => 'cv_product', 'numberposts' => 1, 'fields' => 'ids' ) );
            $id     = $latest ? $latest[0] : 0;
        }
        if ( ! $id ) {
            echo 'Publish a product to see a preview.';
            return;
        }
        echo '<div class="cv-part">';
        cablevault_part( $this->info['part'], $id );
        echo '</div>';
    }
}
