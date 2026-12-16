<?php
/**
 * Nexura Logo Showcase - Elementor Widget
 * Registers a native Elementor widget that wraps the existing shortcode.
 */

if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! class_exists( '\Elementor\Widget_Base' ) ) return;

class Nexura_Logo_Showcase_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'nexura_logo_showcase'; }
    public function get_title()      { return __( 'Logo Showcase', 'nexura-logo-showcase' ); }
    public function get_icon()       { return 'eicon-image-box'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_keywords()   { return [ 'logo', 'showcase', 'nexura', 'slider', 'grid', 'carousel', 'brand' ]; }
    public function get_style_depends() {
        $deps = [ 'nexura-ls-swiper-css', 'nexura-ls-style' ];
        if ( function_exists( 'nexura_ls_is_pro' ) && nexura_ls_is_pro() ) {
            $deps[] = 'nexura-ls-pro-style';
        }
        return $deps;
    }
    public function get_script_depends() {
        $deps = [ 'nexura-ls-swiper-js', 'nexura-ls-script' ];
        if ( function_exists( 'nexura_ls_is_pro' ) && nexura_ls_is_pro() ) {
            $deps[] = 'nexura-ls-pro-script';
        }
        return $deps;
    }

    protected function register_controls() {

        /* ====== SECTION: Content ====== */
        $this->start_controls_section( 'section_content', [
            'label' => __( 'Content', 'nexura-logo-showcase' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $groups_options = [ '' => __( 'All Groups', 'nexura-logo-showcase' ) ];
        $groups = get_terms( [ 'taxonomy' => 'nexura_group', 'hide_empty' => false ] );
        if ( ! is_wp_error( $groups ) && ! empty( $groups ) ) {
            foreach ( $groups as $g ) { $groups_options[ $g->slug ] = $g->name; }
        }

        $this->add_control( 'group', [
            'label'   => __( 'Logo Group', 'nexura-logo-showcase' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '',
            'options' => $groups_options,
        ]);

        $this->add_control( 'limit', [
            'label'       => __( 'Logo Limit', 'nexura-logo-showcase' ),
            'description' => __( 'Limit number of logos to display (-1 for all).', 'nexura-logo-showcase' ),
            'type'        => \Elementor\Controls_Manager::NUMBER,
            'default'     => -1,
            'min'         => -1,
        ]);

        $this->add_control( 'logo_height', [
            'label'       => __( 'Logo Height', 'nexura-logo-showcase' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'auto',
            'placeholder' => __( 'e.g. 80px or auto', 'nexura-logo-showcase' ),
        ]);

        $this->add_control( 'orderby', [
            'label'   => __( 'Order By', 'nexura-logo-showcase' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'menu_order',
            'options' => nexura_get_orderby_options(),
        ]);

        $this->add_control( 'order', [
            'label'   => __( 'Order', 'nexura-logo-showcase' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'ASC',
            'options' => [
                'ASC'  => __( 'Ascending', 'nexura-logo-showcase' ),
                'DESC' => __( 'Descending', 'nexura-logo-showcase' ),
            ],
            'condition' => [ 'orderby!' => 'rand' ],
        ]);

        $this->end_controls_section();

        /* ====== SECTION: Appearance ====== */
        $this->start_controls_section( 'section_appearance', [
            'label' => __( 'Appearance', 'nexura-logo-showcase' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $card_styles = function_exists( 'nexura_get_card_styles' ) ? nexura_get_card_styles() : [
            'style-1' => __( 'Classic Grayscale to Color', 'nexura-logo-showcase' ),
            'style-2' => __( 'Clean Border with Shadow', 'nexura-logo-showcase' ),
            'style-3' => __( 'Modern Glassmorphism', 'nexura-logo-showcase' ),
        ];

        $this->add_control( 'style', [
            'label'   => __( 'Card Style', 'nexura-logo-showcase' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'style-1',
            'options' => $card_styles,
        ]);

        $this->add_control( 'box_shadow', [
            'label'   => __( 'Box Shadow Preset', 'nexura-logo-showcase' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'none',
            'options' => [
                'none'     => __( 'None (Style Default)', 'nexura-logo-showcase' ),
                'shadow-1' => __( 'Soft and Clean', 'nexura-logo-showcase' ),
                'shadow-2' => __( 'Medium Float', 'nexura-logo-showcase' ),
                'shadow-3' => __( 'Large Float', 'nexura-logo-showcase' ),
                'shadow-4' => __( 'Sharp Material', 'nexura-logo-showcase' ),
                'shadow-5' => __( 'Deep', 'nexura-logo-showcase' ),
            ],
        ]);

        $this->end_controls_section();

        /* ====== SECTION: Border ====== */
        $this->start_controls_section( 'section_border', [
            'label' => __( 'Border', 'nexura-logo-showcase' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'border_type', [
            'label'   => __( 'Border Type', 'nexura-logo-showcase' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'none',
            'options' => [
                'none'   => __( 'None', 'nexura-logo-showcase' ),
                'solid'  => __( 'Solid', 'nexura-logo-showcase' ),
                'dashed' => __( 'Dashed', 'nexura-logo-showcase' ),
                'dotted' => __( 'Dotted', 'nexura-logo-showcase' ),
                'double' => __( 'Double', 'nexura-logo-showcase' ),
            ],
        ]);

        $this->add_control( 'border_width', [
            'label'     => __( 'Border Width', 'nexura-logo-showcase' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'default'   => [ 'size' => 1 ],
            'range'     => [ 'px' => [ 'min' => 1, 'max' => 10 ] ],
            'condition' => [ 'border_type!' => 'none' ],
        ]);

        $this->add_control( 'border_color', [
            'label'     => __( 'Border Color', 'nexura-logo-showcase' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#e3e8ee',
            'condition' => [ 'border_type!' => 'none' ],
        ]);

        $this->end_controls_section();

        /* ====== SECTION: Layout and Columns ====== */
        $this->start_controls_section( 'section_layout', [
            'label' => __( 'Layout and Columns', 'nexura-logo-showcase' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'layout', [
            'label'   => __( 'Layout Type', 'nexura-logo-showcase' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'grid',
            'options' => nexura_get_layouts(),
        ]);

        $this->add_control( 'direction', [
            'label'     => __( 'Direction', 'nexura-logo-showcase' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'left',
            'options'   => [
                'left'  => __( 'Left', 'nexura-logo-showcase' ),
                'right' => __( 'Right', 'nexura-logo-showcase' ),
            ],
            'condition' => [ 'layout!' => 'grid' ],
        ]);

        $this->add_responsive_control( 'columns', [
            'label'          => __( 'Columns', 'nexura-logo-showcase' ),
            'type'           => \Elementor\Controls_Manager::SLIDER,
            'default'        => [ 'size' => 4 ],
            'tablet_default' => [ 'size' => 3 ],
            'mobile_default' => [ 'size' => 2 ],
            'range'          => [ 'px' => [ 'min' => 1, 'max' => 10 ] ],
        ]);

        $this->end_controls_section();

        /* ====== SECTION: Slider Settings ====== */
        $this->start_controls_section( 'section_slider', [
            'label'     => __( 'Slider Settings', 'nexura-logo-showcase' ),
            'tab'       => \Elementor\Controls_Manager::TAB_CONTENT,
            'condition' => [ 'layout' => 'slider' ],
        ]);

        $this->add_control( 'arrows', [
            'label'        => __( 'Show Arrows', 'nexura-logo-showcase' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'true',
            'default'      => 'true',
        ]);

        $arrow_positions = function_exists( 'nexura_get_arrow_positions' ) ? nexura_get_arrow_positions() : [
            'outside'       => __( 'Outside', 'nexura-logo-showcase' ),
            'inside'        => __( 'Inside', 'nexura-logo-showcase' ),
            'top-right'     => __( 'Top Right', 'nexura-logo-showcase' ),
            'bottom-center' => __( 'Bottom Center', 'nexura-logo-showcase' ),
        ];

        $this->add_control( 'arrow_position', [
            'label'     => __( 'Arrow Position', 'nexura-logo-showcase' ),
            'type'      => \Elementor\Controls_Manager::SELECT,
            'default'   => 'outside',
            'options'   => $arrow_positions,
            'condition' => [ 'arrows' => 'true' ],
        ]);

        $this->add_control( 'dots', [
            'label'        => __( 'Show Dots', 'nexura-logo-showcase' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'true',
            'default'      => 'true',
        ]);

        $this->add_control( 'autoplay', [
            'label'        => __( 'Autoplay', 'nexura-logo-showcase' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'true',
            'default'      => 'true',
        ]);

        $this->add_control( 'autoplay_speed', [
            'label'     => __( 'Autoplay Speed (ms)', 'nexura-logo-showcase' ),
            'type'      => \Elementor\Controls_Manager::NUMBER,
            'default'   => 3000,
            'min'       => 200,
            'max'       => 20000,
            'step'      => 100,
            'condition' => [ 'autoplay' => 'true' ],
        ]);


        /**
         * Action hook to add extra slider controls to Elementor widget.
         *
         * @param \Elementor\Widget_Base $this
         */
        do_action( 'nexura_elementor_slider_controls', $this );

        $this->end_controls_section();

        $this->register_extra_controls();
    }

    /**
     * Controls for add-on (Pro) options.
     */
    protected function register_extra_controls() {
        $fields = function_exists( 'nexura_get_extra_fields' ) ? nexura_get_extra_fields() : [];
        if ( empty( $fields ) ) {
            return;
        }

        $this->start_controls_section( 'section_pro', [
            'label' => __( 'Pro Features', 'nexura-logo-showcase' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        foreach ( $fields as $key => $field ) {
            $type    = isset( $field['type'] ) ? $field['type'] : 'select';
            $control = [
                'label' => isset( $field['label'] ) ? $field['label'] : $key,
            ];
            if ( ! empty( $field['description'] ) ) {
                $control['description'] = $field['description'];
            }
            if ( ! empty( $field['layouts'] ) ) {
                $control['condition'] = [ 'layout' => array_values( (array) $field['layouts'] ) ];
            }
            if ( 'toggle' === $type ) {
                $control['type']         = \Elementor\Controls_Manager::SWITCHER;
                $control['return_value'] = 'true';
                $control['default']      = ( 'true' === nexura_sanitize_flag( isset( $field['default'] ) ? $field['default'] : '', 'false' ) ) ? 'true' : '';
            } elseif ( 'number' === $type ) {
                $control['type']    = \Elementor\Controls_Manager::NUMBER;
                $control['default'] = isset( $field['default'] ) ? (int) $field['default'] : 0;
                if ( isset( $field['min'] ) ) {
                    $control['min'] = (int) $field['min'];
                }
                if ( isset( $field['max'] ) ) {
                    $control['max'] = (int) $field['max'];
                }
            } else {
                $control['type']    = \Elementor\Controls_Manager::SELECT;
                $control['options'] = isset( $field['options'] ) ? (array) $field['options'] : [];
                $control['default'] = isset( $field['default'] ) ? (string) $field['default'] : '';
            }
            $this->add_control( 'nexura_extra_' . $key, $control );
        }

        $this->end_controls_section();
    }

    protected function render() {
        $s     = $this->get_settings_for_display();
        $cols  = ! empty( $s['columns']['size'] )        ? intval( $s['columns']['size'] )        : 4;
        $tcols = ! empty( $s['columns_tablet']['size'] )  ? intval( $s['columns_tablet']['size'] )  : 3;
        $mcols = ! empty( $s['columns_mobile']['size'] )  ? intval( $s['columns_mobile']['size'] )  : 2;
        $bw    = ! empty( $s['border_width']['size'] )   ? intval( $s['border_width']['size'] )   : 1;
        $bc    = ! empty( $s['border_color'] )           ? sanitize_hex_color( $s['border_color'] ) : '#e3e8ee';

        $atts = [
            'group'          => isset( $s['group'] ) ? sanitize_text_field( $s['group'] ) : '',
            'style'          => isset( $s['style'] ) ? sanitize_text_field( $s['style'] ) : 'style-1',
            'box_shadow'     => isset( $s['box_shadow'] ) ? sanitize_text_field( $s['box_shadow'] ) : 'none',
            'border_type'    => isset( $s['border_type'] ) ? sanitize_text_field( $s['border_type'] ) : 'none',
            'border_width'   => $bw,
            'border_color'   => $bc ? $bc : '#e3e8ee',
            'layout'         => isset( $s['layout'] ) ? sanitize_text_field( $s['layout'] ) : 'grid',
            'columns'        => $cols,
            'tablet_columns' => $tcols,
            'mobile_columns' => $mcols,
            'limit'          => isset( $s['limit'] ) ? intval( $s['limit'] ) : -1,
            'logo_height'    => isset( $s['logo_height'] ) ? sanitize_text_field( $s['logo_height'] ) : 'auto',
            'arrows'         => isset( $s['arrows'] ) ? sanitize_text_field( $s['arrows'] ) : 'true',
            'arrow_position' => isset( $s['arrow_position'] ) ? sanitize_text_field( $s['arrow_position'] ) : 'outside',
            'dots'           => isset( $s['dots'] ) ? sanitize_text_field( $s['dots'] ) : 'true',
            'autoplay'       => isset( $s['autoplay'] ) ? sanitize_text_field( $s['autoplay'] ) : 'true',
            'autoplay_speed' => isset( $s['autoplay_speed'] ) ? intval( $s['autoplay_speed'] ) : 3000,
            'direction'      => isset( $s['direction'] ) ? sanitize_text_field( $s['direction'] ) : 'left',
            'orderby'        => isset( $s['orderby'] ) ? sanitize_text_field( $s['orderby'] ) : 'menu_order',
            'order'          => isset( $s['order'] ) ? sanitize_text_field( $s['order'] ) : 'ASC',
        ];

        // Elementor switchers return '' when off.
        foreach ( [ 'arrows', 'dots', 'autoplay' ] as $flag ) {
            if ( '' === $atts[ $flag ] ) {
                $atts[ $flag ] = 'false';
            }
        }

        $fields = function_exists( 'nexura_get_extra_fields' ) ? nexura_get_extra_fields() : [];
        foreach ( $fields as $key => $field ) {
            $value = isset( $s[ 'nexura_extra_' . $key ] ) ? $s[ 'nexura_extra_' . $key ] : '';
            if ( isset( $field['type'] ) && 'toggle' === $field['type'] ) {
                $value = ( 'true' === $value ) ? 'true' : 'false';
            }
            $atts[ $key ] = is_scalar( $value ) ? sanitize_text_field( (string) $value ) : '';
        }

        echo nexura_render_shortcode( $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the renderer.
    }
}
