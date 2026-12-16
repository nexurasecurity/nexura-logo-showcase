<?php

/**
 * Plugin Name: Nexura Logo Showcase
 * Plugin URI: https://wordpress.org/plugins/nexura-logo-showcase/
 * Description: Show client, partner, and sponsor logos in a responsive grid or carousel. Includes a Gutenberg block, an Elementor widget, and a shortcode generator with live preview.
 * Version: 1.1.0
 * Author: Nexura Security
 * Author URI: https://profiles.wordpress.org/nexurasecurity/
 * Text Domain: nexura-logo-showcase
 * Domain Path: /languages
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
    // Exit if accessed directly.
}
if ( function_exists( 'nexura_fs' ) ) {
    // The free and Pro copies are both installed: Freemius switches to the right one.
    nexura_fs()->set_basename( false, __FILE__ );
} else {
    // Constants live here so a second copy (free + Pro) never redefines them.
    define( 'NEXURA_LS_PLUGIN_FILE', __FILE__ );
    define( 'NEXURA_LS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
    define( 'NEXURA_LS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
    define( 'NEXURA_LS_VERSION', '1.1.0' );
    define( 'NEXURA_LS_SWIPER_VERSION', '14.3.0' );
    if ( !function_exists( 'nexura_fs' ) ) {
        /**
         * Freemius SDK accessor.
         *
         * @return Freemius
         */
        function nexura_fs() {
            global $nexura_fs;
            if ( !isset( $nexura_fs ) ) {
                require_once dirname( __FILE__ ) . '/vendor/freemius/start.php';
                $nexura_fs = fs_dynamic_init( array(
                    'id'               => '40438',
                    'slug'             => 'nexura-logo-showcase',
                    'type'             => 'plugin',
                    'public_key'       => 'pk_536bf4ced7a2a32c3d59d13f944ce',
                    'is_premium'       => false,
                    'premium_suffix'   => 'Pro',
                    'has_addons'       => false,
                    'has_paid_plans'   => true,
                    'is_org_compliant' => true,
                    'menu'             => array(
                        'slug'       => 'nexura-settings',
                        'first-path' => 'edit.php?post_type=nexura_logo&page=nexura-settings',
                        'support'    => false,
                        'parent'     => array(
                            'slug' => 'edit.php?post_type=nexura_logo',
                        ),
                    ),
                    'is_live'          => true,
                ) );
            }
            return $nexura_fs;
        }

        nexura_fs();
        do_action( 'nexura_fs_loaded' );
        nexura_fs()->add_action( 'after_uninstall', 'nexura_uninstall_cleanup' );
        /* <fs_premium_only> */
        if ( nexura_fs()->can_use_premium_code__premium_only() || defined( 'NEXURA_LS_ENABLE_PRO_DEV' ) && NEXURA_LS_ENABLE_PRO_DEV ) {
            require_once NEXURA_LS_PLUGIN_DIR . 'includes/nexura-pro__premium_only.php';
        }
        /* </fs_premium_only> */
    }
    /**
     * Whether the Pro module is loaded on this site.
     *
     * @return bool
     */
    function nexura_ls_is_pro() {
        return defined( 'NEXURA_LS_PRO_LOADED' ) && NEXURA_LS_PRO_LOADED;
    }

    /**
     * Remove logos, groups, and plugin options after uninstall.
     */
    function nexura_uninstall_cleanup() {
        $cleanup_site = function () {
            $logo_ids = get_posts( array(
                'post_type'      => 'nexura_logo',
                'post_status'    => 'any',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'no_found_rows'  => true,
            ) );
            if ( !empty( $logo_ids ) ) {
                foreach ( $logo_ids as $logo_id ) {
                    wp_delete_post( (int) $logo_id, true );
                }
            }
            $terms = get_terms( array(
                'taxonomy'   => 'nexura_group',
                'hide_empty' => false,
                'fields'     => 'ids',
            ) );
            if ( !is_wp_error( $terms ) && !empty( $terms ) ) {
                foreach ( $terms as $term_id ) {
                    wp_delete_term( (int) $term_id, 'nexura_group' );
                }
            }
            delete_option( 'nexura_ls_version' );
        };
        if ( is_multisite() ) {
            $site_ids = get_sites( array(
                'fields' => 'ids',
                'number' => 0,
            ) );
            foreach ( $site_ids as $site_id ) {
                switch_to_blog( (int) $site_id );
                $cleanup_site();
                restore_current_blog();
            }
            return;
        }
        $cleanup_site();
    }

    /**
     * Logo groups for admin selectors.
     *
     * @return WP_Term[]
     */
    function nexura_get_logo_groups() {
        $groups = get_terms( array(
            'taxonomy'   => 'nexura_group',
            'hide_empty' => false,
        ) );
        if ( is_wp_error( $groups ) || !is_array( $groups ) ) {
            return array();
        }
        return $groups;
    }

    /**
     * Card presentation styles available in this installation.
     * The free edition bundles 3 styles. Pro adds more through the filter.
     *
     * @return array
     */
    function nexura_get_card_styles() {
        $styles = array(
            'style-1' => __( '① Classic Grayscale → Color', 'nexura-logo-showcase' ),
            'style-2' => __( '② Clean Border with Shadow', 'nexura-logo-showcase' ),
            'style-3' => __( '③ Modern Glassmorphism', 'nexura-logo-showcase' ),
        );
        return apply_filters( 'nexura_card_styles', $styles );
    }

    /**
     * Slider arrow positions. All four are part of the free edition.
     *
     * @return array
     */
    function nexura_get_arrow_positions() {
        $positions = array(
            'outside'       => __( 'Outside', 'nexura-logo-showcase' ),
            'inside'        => __( 'Inside', 'nexura-logo-showcase' ),
            'top-right'     => __( 'Top Right', 'nexura-logo-showcase' ),
            'bottom-center' => __( 'Bottom Center', 'nexura-logo-showcase' ),
        );
        return apply_filters( 'nexura_arrow_positions', $positions );
    }

    /**
     * Layout types available in this installation.
     *
     * @return array
     */
    function nexura_get_layouts() {
        $layouts = array(
            'grid'   => __( 'Grid (Static)', 'nexura-logo-showcase' ),
            'slider' => __( 'Slider (Carousel)', 'nexura-logo-showcase' ),
        );
        return apply_filters( 'nexura_layouts', $layouts );
    }

    /**
     * Logo sort options.
     *
     * @return array
     */
    function nexura_get_orderby_options() {
        return array(
            'menu_order' => __( 'Custom order (Order field)', 'nexura-logo-showcase' ),
            'date'       => __( 'Date added', 'nexura-logo-showcase' ),
            'title'      => __( 'Title', 'nexura-logo-showcase' ),
            'rand'       => __( 'Random', 'nexura-logo-showcase' ),
        );
    }

    /**
     * Extra showcase options registered by add-ons such as Pro.
     *
     * Each field: key => array(
     *     'label'       => string,
     *     'type'        => 'toggle' | 'number' | 'select',
     *     'default'     => mixed,
     *     'min', 'max'  => int (number only),
     *     'options'     => array (select only),
     *     'layouts'     => array of layout keys the field applies to, or empty for all,
     *     'description' => string,
     * )
     *
     * @return array
     */
    function nexura_get_extra_fields() {
        $fields = apply_filters( 'nexura_extra_fields', array() );
        return ( is_array( $fields ) ? $fields : array() );
    }

    /**
     * Register Elementor Widget.
     *
     * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
     */
    function nexura_register_elementor_widget(  $widgets_manager  ) {
        if ( !class_exists( '\\Elementor\\Widget_Base' ) ) {
            return;
        }
        require_once NEXURA_LS_PLUGIN_DIR . 'includes/class-nexura-elementor-widget.php';
        $widgets_manager->register( new Nexura_Logo_Showcase_Widget() );
    }

    add_action( 'elementor/widgets/register', 'nexura_register_elementor_widget' );
    /**
     * Register Custom Post Type for Logos.
     */
    function nexura_register_post_type() {
        $labels = array(
            'name'                  => _x( 'Logos', 'Post Type General Name', 'nexura-logo-showcase' ),
            'singular_name'         => _x( 'Logo', 'Post Type Singular Name', 'nexura-logo-showcase' ),
            'menu_name'             => __( 'Logo Showcase', 'nexura-logo-showcase' ),
            'name_admin_bar'        => __( 'Logo', 'nexura-logo-showcase' ),
            'all_items'             => __( 'All Logos', 'nexura-logo-showcase' ),
            'add_new_item'          => __( 'Add New Logo', 'nexura-logo-showcase' ),
            'add_new'               => __( 'Add New', 'nexura-logo-showcase' ),
            'new_item'              => __( 'New Logo', 'nexura-logo-showcase' ),
            'edit_item'             => __( 'Edit Logo', 'nexura-logo-showcase' ),
            'update_item'           => __( 'Update Logo', 'nexura-logo-showcase' ),
            'view_item'             => __( 'View Logo', 'nexura-logo-showcase' ),
            'search_items'          => __( 'Search Logos', 'nexura-logo-showcase' ),
            'not_found'             => __( 'No logos found.', 'nexura-logo-showcase' ),
            'not_found_in_trash'    => __( 'No logos found in Trash.', 'nexura-logo-showcase' ),
            'featured_image'        => __( 'Logo Image', 'nexura-logo-showcase' ),
            'set_featured_image'    => __( 'Set logo image', 'nexura-logo-showcase' ),
            'remove_featured_image' => __( 'Remove logo image', 'nexura-logo-showcase' ),
            'use_featured_image'    => __( 'Use as logo image', 'nexura-logo-showcase' ),
        );
        $args = array(
            'label'               => __( 'Logo', 'nexura-logo-showcase' ),
            'labels'              => $labels,
            'supports'            => array('title', 'thumbnail', 'page-attributes'),
            'hierarchical'        => false,
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => false,
            'menu_position'       => 20,
            'menu_icon'           => 'dashicons-grid-view',
            'has_archive'         => false,
            'exclude_from_search' => true,
            'publicly_queryable'  => false,
            'rewrite'             => false,
        );
        register_post_type( 'nexura_logo', $args );
    }

    add_action( 'init', 'nexura_register_post_type', 0 );
    /**
     * Register Taxonomy (Groups/Categories) for Logos.
     */
    function nexura_register_taxonomy() {
        $labels = array(
            'name'              => _x( 'Logo Groups', 'taxonomy general name', 'nexura-logo-showcase' ),
            'singular_name'     => _x( 'Logo Group', 'taxonomy singular name', 'nexura-logo-showcase' ),
            'search_items'      => __( 'Search Groups', 'nexura-logo-showcase' ),
            'all_items'         => __( 'All Groups', 'nexura-logo-showcase' ),
            'parent_item'       => __( 'Parent Group', 'nexura-logo-showcase' ),
            'parent_item_colon' => __( 'Parent Group:', 'nexura-logo-showcase' ),
            'edit_item'         => __( 'Edit Group', 'nexura-logo-showcase' ),
            'update_item'       => __( 'Update Group', 'nexura-logo-showcase' ),
            'add_new_item'      => __( 'Add New Group', 'nexura-logo-showcase' ),
            'new_item_name'     => __( 'New Group Name', 'nexura-logo-showcase' ),
            'menu_name'         => __( 'Groups', 'nexura-logo-showcase' ),
        );
        $args = array(
            'hierarchical'       => true,
            'labels'             => $labels,
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_admin_column'  => true,
            'show_in_rest'       => false,
            'query_var'          => false,
            'rewrite'            => false,
        );
        register_taxonomy( 'nexura_group', array('nexura_logo'), $args );
    }

    add_action( 'init', 'nexura_register_taxonomy', 0 );
    /**
     * Add Meta Box for Logo URL.
     */
    function nexura_add_meta_box() {
        add_meta_box(
            'nexura_logo_url_meta',
            __( 'Logo URL', 'nexura-logo-showcase' ),
            'nexura_logo_url_meta_callback',
            'nexura_logo',
            'normal',
            'default'
        );
    }

    add_action( 'add_meta_boxes', 'nexura_add_meta_box' );
    /**
     * Render the Logo URL meta box.
     *
     * @param WP_Post $post Current logo.
     */
    function nexura_logo_url_meta_callback(  $post  ) {
        wp_nonce_field( 'nexura_save_logo_url', 'nexura_logo_url_nonce' );
        $value = get_post_meta( $post->ID, '_nexura_logo_url', true );
        echo '<label for="nexura_logo_url_field">' . esc_html__( 'Target URL (optional): ', 'nexura-logo-showcase' ) . '</label>';
        echo '<input type="url" id="nexura_logo_url_field" name="nexura_logo_url_field" value="' . esc_attr( $value ) . '" size="25" style="width:100%" placeholder="https://" />';
        echo '<p class="description">' . esc_html__( 'Leave empty if the logo should not be clickable. Set the logo image in the "Logo Image" box and the display order in "Page Attributes > Order".', 'nexura-logo-showcase' ) . '</p>';
    }

    /**
     * Save the Logo URL meta box.
     *
     * @param int $post_id Logo ID.
     */
    function nexura_save_meta_box_data(  $post_id  ) {
        if ( !isset( $_POST['nexura_logo_url_nonce'] ) || !wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nexura_logo_url_nonce'] ) ), 'nexura_save_logo_url' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( wp_is_post_revision( $post_id ) ) {
            return;
        }
        if ( !current_user_can( 'edit_post', $post_id ) ) {
            return;
        }
        if ( isset( $_POST['nexura_logo_url_field'] ) ) {
            $url = esc_url_raw( trim( wp_unslash( $_POST['nexura_logo_url_field'] ) ), array('http', 'https') );
            if ( '' === $url ) {
                delete_post_meta( $post_id, '_nexura_logo_url' );
            } else {
                update_post_meta( $post_id, '_nexura_logo_url', $url );
            }
        }
    }

    add_action( 'save_post_nexura_logo', 'nexura_save_meta_box_data' );
    /**
     * Add a logo thumbnail column to the logo list.
     *
     * @param array $columns List table columns.
     * @return array
     */
    function nexura_logo_columns(  $columns  ) {
        $new = array();
        foreach ( $columns as $key => $label ) {
            if ( 'title' === $key ) {
                $new['nexura_thumb'] = __( 'Logo', 'nexura-logo-showcase' );
            }
            $new[$key] = $label;
        }
        $new['menu_order'] = __( 'Order', 'nexura-logo-showcase' );
        return $new;
    }

    add_filter( 'manage_nexura_logo_posts_columns', 'nexura_logo_columns' );
    /**
     * Render custom logo list columns.
     *
     * @param string $column  Column key.
     * @param int    $post_id Logo ID.
     */
    function nexura_logo_column_content(  $column, $post_id  ) {
        if ( 'nexura_thumb' === $column ) {
            if ( has_post_thumbnail( $post_id ) ) {
                echo get_the_post_thumbnail( $post_id, 'medium', array(
                    'style' => 'max-width:60px;max-height:40px;width:auto;height:auto;object-fit:contain;',
                ) );
            } else {
                echo '<span aria-hidden="true">&mdash;</span>';
            }
        } elseif ( 'menu_order' === $column ) {
            echo esc_html( (string) get_post_field( 'menu_order', $post_id ) );
        }
    }

    add_action(
        'manage_nexura_logo_posts_custom_column',
        'nexura_logo_column_content',
        10,
        2
    );
    /**
     * Make the Order column sortable.
     *
     * @param array $columns Sortable columns.
     * @return array
     */
    function nexura_logo_sortable_columns(  $columns  ) {
        $columns['menu_order'] = 'menu_order';
        return $columns;
    }

    add_filter( 'manage_edit-nexura_logo_sortable_columns', 'nexura_logo_sortable_columns' );
    /**
     * Add a "Shortcode Generator" link on the Plugins screen.
     *
     * @param array $links Plugin action links.
     * @return array
     */
    function nexura_plugin_action_links(  $links  ) {
        $url = admin_url( 'edit.php?post_type=nexura_logo&page=nexura-settings' );
        array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Shortcode Generator', 'nexura-logo-showcase' ) . '</a>' );
        return $links;
    }

    add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'nexura_plugin_action_links' );
    /**
     * Admin Settings Menu & Pages.
     */
    function nexura_add_admin_menu() {
        add_submenu_page(
            'edit.php?post_type=nexura_logo',
            __( 'Shortcode Generator', 'nexura-logo-showcase' ),
            __( 'Shortcode Generator', 'nexura-logo-showcase' ),
            'manage_options',
            'nexura-settings',
            'nexura_settings_page_html'
        );
        /**
         * Action hook to add extra admin submenus (e.g. Pro: Bulk Add Logos).
         */
        do_action( 'nexura_admin_menu' );
    }

    add_action( 'admin_menu', 'nexura_add_admin_menu' );
    /**
     * Register shared front-end assets and the block.
     */
    function nexura_register_assets_and_block() {
        wp_register_style(
            'nexura-ls-swiper-css',
            NEXURA_LS_PLUGIN_URL . 'assets/css/swiper-bundle.min.css',
            array(),
            NEXURA_LS_SWIPER_VERSION
        );
        wp_register_script(
            'nexura-ls-swiper-js',
            NEXURA_LS_PLUGIN_URL . 'assets/js/swiper-bundle.min.js',
            array(),
            NEXURA_LS_SWIPER_VERSION,
            true
        );
        wp_register_style(
            'nexura-ls-style',
            NEXURA_LS_PLUGIN_URL . 'assets/css/nexura-style.css',
            array(),
            NEXURA_LS_VERSION
        );
        wp_register_script(
            'nexura-ls-script',
            NEXURA_LS_PLUGIN_URL . 'assets/js/nexura-script.js',
            array('jquery', 'nexura-ls-swiper-js'),
            NEXURA_LS_VERSION,
            true
        );
        /**
         * Let add-ons register their own assets at the same time.
         */
        do_action( 'nexura_register_assets' );
        wp_register_script(
            'nexura-ls-block-editor',
            NEXURA_LS_PLUGIN_URL . 'blocks/logo-showcase/index.js',
            array(
                'wp-blocks',
                'wp-element',
                'wp-block-editor',
                'wp-components',
                'wp-server-side-render',
                'wp-i18n'
            ),
            NEXURA_LS_VERSION,
            true
        );
        wp_set_script_translations( 'nexura-ls-block-editor', 'nexura-logo-showcase' );
        register_block_type( NEXURA_LS_PLUGIN_DIR . 'blocks/logo-showcase', array(
            'render_callback' => 'nexura_render_block',
        ) );
    }

    add_action( 'init', 'nexura_register_assets_and_block' );
    /**
     * Add Pro attributes to the block so they survive saving.
     *
     * @param array  $args       Block type arguments.
     * @param string $block_type Block name.
     * @return array
     */
    function nexura_block_type_args(  $args, $block_type  ) {
        if ( 'nexura/logo-showcase' !== $block_type ) {
            return $args;
        }
        if ( !isset( $args['attributes'] ) || !is_array( $args['attributes'] ) ) {
            $args['attributes'] = array();
        }
        foreach ( nexura_get_extra_fields() as $key => $field ) {
            $type = ( isset( $field['type'] ) ? $field['type'] : 'select' );
            if ( 'toggle' === $type ) {
                $args['attributes'][$key] = array(
                    'type'    => 'boolean',
                    'default' => !empty( $field['default'] ) && 'false' !== $field['default'],
                );
            } elseif ( 'number' === $type ) {
                $args['attributes'][$key] = array(
                    'type'    => 'number',
                    'default' => ( isset( $field['default'] ) ? (int) $field['default'] : 0 ),
                );
            } else {
                $args['attributes'][$key] = array(
                    'type'    => 'string',
                    'default' => ( isset( $field['default'] ) ? (string) $field['default'] : '' ),
                );
            }
        }
        return $args;
    }

    add_filter(
        'register_block_type_args',
        'nexura_block_type_args',
        10,
        2
    );
    /**
     * Pass options to the block editor script.
     */
    function nexura_block_editor_data() {
        $groups = array();
        foreach ( nexura_get_logo_groups() as $g ) {
            $groups[] = array(
                'value' => $g->slug,
                'label' => $g->name,
            );
        }
        $to_options = function ( $list ) {
            $out = array();
            foreach ( $list as $value => $label ) {
                $out[] = array(
                    'value' => (string) $value,
                    'label' => wp_strip_all_tags( $label ),
                );
            }
            return $out;
        };
        $extra = array();
        foreach ( nexura_get_extra_fields() as $key => $field ) {
            $extra[] = array(
                'name'        => $key,
                'label'       => ( isset( $field['label'] ) ? wp_strip_all_tags( $field['label'] ) : $key ),
                'type'        => ( isset( $field['type'] ) ? $field['type'] : 'select' ),
                'min'         => ( isset( $field['min'] ) ? (int) $field['min'] : null ),
                'max'         => ( isset( $field['max'] ) ? (int) $field['max'] : null ),
                'options'     => ( isset( $field['options'] ) ? $to_options( $field['options'] ) : array() ),
                'layouts'     => ( isset( $field['layouts'] ) ? array_values( (array) $field['layouts'] ) : array() ),
                'description' => ( isset( $field['description'] ) ? wp_strip_all_tags( $field['description'] ) : '' ),
            );
        }
        $data = array(
            'groups'         => $groups,
            'styles'         => $to_options( nexura_get_card_styles() ),
            'layouts'        => $to_options( nexura_get_layouts() ),
            'arrowPositions' => $to_options( nexura_get_arrow_positions() ),
            'orderby'        => $to_options( nexura_get_orderby_options() ),
            'extraFields'    => $extra,
            'isPro'          => nexura_ls_is_pro(),
            'upgradeUrl'     => ( nexura_ls_is_pro() ? '' : nexura_fs()->get_upgrade_url() ),
            'addLogoUrl'     => admin_url( 'post-new.php?post_type=nexura_logo' ),
        );
        wp_add_inline_script( 'nexura-ls-block-editor', 'window.nexuraBlockData = ' . wp_json_encode( $data ) . ';', 'before' );
    }

    add_action( 'enqueue_block_editor_assets', 'nexura_block_editor_data' );
    /**
     * Render callback for the Gutenberg block.
     *
     * @param array $attributes Block attributes.
     * @return string
     */
    function nexura_render_block(  $attributes  ) {
        $atts = array();
        foreach ( (array) $attributes as $key => $value ) {
            // "style" is reserved for block supports, so the card style uses "card_style".
            if ( 'style' === $key || 'className' === $key || 'align' === $key ) {
                continue;
            }
            if ( 'card_style' === $key ) {
                $key = 'style';
            }
            if ( !is_scalar( $value ) ) {
                continue;
            }
            if ( is_bool( $value ) ) {
                $value = ( $value ? 'true' : 'false' );
            }
            $atts[$key] = $value;
        }
        $html = nexura_render_shortcode( $atts );
        if ( '' === $html ) {
            return '';
        }
        $wrapper = ( function_exists( 'get_block_wrapper_attributes' ) ? get_block_wrapper_attributes() : '' );
        return '<div ' . $wrapper . '>' . $html . '</div>';
    }

    /**
     * Enqueue the generator page assets.
     *
     * @param string $hook Current admin page.
     */
    function nexura_admin_enqueue_scripts(  $hook  ) {
        if ( 'nexura_logo_page_nexura-settings' !== $hook ) {
            return;
        }
        wp_enqueue_style( 'nexura-ls-swiper-css' );
        wp_enqueue_style( 'nexura-ls-style' );
        wp_enqueue_script( 'nexura-ls-script' );
        /**
         * Let add-ons load their front-end assets in the live preview.
         */
        do_action( 'nexura_enqueue_preview_assets' );
        wp_enqueue_style(
            'nexura-ls-admin-style',
            NEXURA_LS_PLUGIN_URL . 'assets/admin/nexura-admin.css',
            array(),
            NEXURA_LS_VERSION
        );
        wp_enqueue_script(
            'nexura-ls-admin-script',
            NEXURA_LS_PLUGIN_URL . 'assets/admin/nexura-admin.js',
            array('jquery', 'nexura-ls-swiper-js', 'nexura-ls-script'),
            NEXURA_LS_VERSION,
            true
        );
        $ajax_data = array(
            'ajax_url'    => admin_url( 'admin-ajax.php' ),
            'nonce'       => wp_create_nonce( 'nexura_live_preview_nonce' ),
            'copied'      => __( 'Copied!', 'nexura-logo-showcase' ),
            'copy_failed' => __( 'Could not copy the shortcode. Please copy it manually.', 'nexura-logo-showcase' ),
            'focus_mode'  => __( 'Focus Mode', 'nexura-logo-showcase' ),
            'exit_focus'  => __( 'Exit Focus', 'nexura-logo-showcase' ),
            'preview_err' => __( 'The preview could not be loaded. Please refresh the page and try again.', 'nexura-logo-showcase' ),
        );
        wp_localize_script( 'nexura-ls-admin-script', 'nexura_ls_ajax', $ajax_data );
    }

    add_action( 'admin_enqueue_scripts', 'nexura_admin_enqueue_scripts' );
    /**
     * Render one extra (add-on) field for the shortcode generator.
     *
     * @param string $key   Attribute name.
     * @param array  $field Field definition.
     */
    function nexura_render_generator_field(  $key, $field  ) {
        $type = ( isset( $field['type'] ) ? $field['type'] : 'select' );
        $id = 'nexura_gen_' . sanitize_key( $key );
        $layouts = ( isset( $field['layouts'] ) ? implode( ' ', array_map( 'sanitize_key', (array) $field['layouts'] ) ) : '' );
        $default = ( isset( $field['default'] ) ? $field['default'] : '' );
        if ( 'toggle' === $type ) {
            $default = nexura_sanitize_flag( $default, 'false' );
        }
        ?>
        <div class="nexura-field-row nexura-extra-field" data-layouts="<?php 
        echo esc_attr( $layouts );
        ?>">
            <label for="<?php 
        echo esc_attr( $id );
        ?>"><?php 
        echo esc_html( ( isset( $field['label'] ) ? $field['label'] : $key ) );
        ?></label>
            <?php 
        if ( 'toggle' === $type ) {
            ?>
                <select id="<?php 
            echo esc_attr( $id );
            ?>" class="nexura-gen-input" data-nexura-attr="<?php 
            echo esc_attr( $key );
            ?>" data-default="<?php 
            echo esc_attr( $default );
            ?>">
                    <option value="true" <?php 
            selected( $default, 'true' );
            ?>><?php 
            echo esc_html__( 'Yes', 'nexura-logo-showcase' );
            ?></option>
                    <option value="false" <?php 
            selected( $default, 'false' );
            ?>><?php 
            echo esc_html__( 'No', 'nexura-logo-showcase' );
            ?></option>
                </select>
            <?php 
        } elseif ( 'number' === $type ) {
            ?>
                <input type="number" id="<?php 
            echo esc_attr( $id );
            ?>" class="nexura-gen-input" data-nexura-attr="<?php 
            echo esc_attr( $key );
            ?>" data-default="<?php 
            echo esc_attr( $default );
            ?>" value="<?php 
            echo esc_attr( $default );
            ?>"
                    <?php 
            echo ( isset( $field['min'] ) ? 'min="' . esc_attr( $field['min'] ) . '"' : '' );
            ?>
                    <?php 
            echo ( isset( $field['max'] ) ? 'max="' . esc_attr( $field['max'] ) . '"' : '' );
            ?>
                    style="width:80px; flex:none;">
            <?php 
        } else {
            ?>
                <select id="<?php 
            echo esc_attr( $id );
            ?>" class="nexura-gen-input" data-nexura-attr="<?php 
            echo esc_attr( $key );
            ?>" data-default="<?php 
            echo esc_attr( $default );
            ?>">
                    <?php 
            foreach ( (array) (( isset( $field['options'] ) ? $field['options'] : array() )) as $ov => $ol ) {
                ?>
                        <option value="<?php 
                echo esc_attr( $ov );
                ?>" <?php 
                selected( (string) $default, (string) $ov );
                ?>><?php 
                echo esc_html( $ol );
                ?></option>
                    <?php 
            }
            ?>
                </select>
            <?php 
        }
        ?>
            <?php 
        if ( !empty( $field['description'] ) ) {
            ?>
                <small style="color:#888;"><?php 
            echo esc_html( $field['description'] );
            ?></small>
            <?php 
        }
        ?>
        </div>
        <?php 
    }

    /**
     * Settings Page HTML.
     */
    function nexura_settings_page_html() {
        if ( !current_user_can( 'manage_options' ) ) {
            return;
        }
        $groups = nexura_get_logo_groups();
        $extra_fields = nexura_get_extra_fields();
        $logo_count = wp_count_posts( 'nexura_logo' );
        $has_logos = $logo_count && !empty( $logo_count->publish );
        ?>
    <div class="wrap">
        <h1>
            <?php 
        echo esc_html__( 'Nexura Logo Showcase - Shortcode Generator & Live Preview', 'nexura-logo-showcase' );
        ?>
        </h1>
        <p><?php 
        echo esc_html__( 'Use the generator below to configure your logo showcase. The live preview matches the front end. Copy the shortcode into Elementor, WPBakery, or any page, or use the "Logo Showcase" block in the block editor.', 'nexura-logo-showcase' );
        ?></p>

        <?php 
        if ( !$has_logos ) {
            ?>
            <div class="notice notice-info inline">
                <p>
                    <?php 
            echo esc_html__( 'You have not published any logos yet.', 'nexura-logo-showcase' );
            ?>
                    <a href="<?php 
            echo esc_url( admin_url( 'post-new.php?post_type=nexura_logo' ) );
            ?>" class="button button-small"><?php 
            echo esc_html__( 'Add your first logo', 'nexura-logo-showcase' );
            ?></a>
                </p>
            </div>
        <?php 
        }
        ?>

        <div style="display: flex; gap: 20px; margin-top: 20px; flex-wrap: wrap;">
            <!-- Left Column: Generator Form -->
            <div
                style="flex: 1; min-width: 350px; background: #fff; padding: 20px; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                <h2 style="margin-top:0;">⚙️ <?php 
        echo esc_html__( 'Generator Options', 'nexura-logo-showcase' );
        ?></h2>

                <!-- SECTION 1: Content -->
                <div class="nexura-accordion">
                    <div class="nexura-accordion-header open" data-target="nexura-acc-content" role="button" tabindex="0" aria-expanded="true">
                        <span>🖼️ <?php 
        echo esc_html__( 'Content', 'nexura-logo-showcase' );
        ?> <span class="nexura-acc-tag"><?php 
        echo esc_html__( 'Basic', 'nexura-logo-showcase' );
        ?></span></span>
                        <span class="nexura-acc-icon">▾</span>
                    </div>
                    <div class="nexura-accordion-body open" id="nexura-acc-content">
                        <div class="nexura-field-row">
                            <label for="nexura_gen_group"><?php 
        echo esc_html__( 'Select Group', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_group" class="nexura-gen-input">
                                <option value=""><?php 
        echo esc_html__( 'All Groups', 'nexura-logo-showcase' );
        ?></option>
                                <?php 
        foreach ( $groups as $g ) {
            ?>
                                <option value="<?php 
            echo esc_attr( $g->slug );
            ?>"><?php 
            echo esc_html( $g->name );
            ?></option>
                                <?php 
        }
        ?>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_limit"><?php 
        echo esc_html__( 'Limit Logos', 'nexura-logo-showcase' );
        ?></label>
                            <input type="number" id="nexura_gen_limit" class="nexura-gen-input" value="-1" min="-1"
                                style="width:80px; flex:none;">
                            <small style="color:#888;"><?php 
        echo esc_html__( '-1 = show all.', 'nexura-logo-showcase' );
        ?></small>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_orderby"><?php 
        echo esc_html__( 'Order By', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_orderby" class="nexura-gen-input">
                                <?php 
        foreach ( nexura_get_orderby_options() as $ov => $ol ) {
            ?>
                                <option value="<?php 
            echo esc_attr( $ov );
            ?>"><?php 
            echo esc_html( $ol );
            ?></option>
                                <?php 
        }
        ?>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_order"><?php 
        echo esc_html__( 'Order', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_order" class="nexura-gen-input">
                                <option value="ASC"><?php 
        echo esc_html__( 'Ascending', 'nexura-logo-showcase' );
        ?></option>
                                <option value="DESC"><?php 
        echo esc_html__( 'Descending', 'nexura-logo-showcase' );
        ?></option>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_logo_height"><?php 
        echo esc_html__( 'Logo Height', 'nexura-logo-showcase' );
        ?></label>
                            <input type="text" id="nexura_gen_logo_height" class="nexura-gen-input" value="auto"
                                style="width:80px; flex:none;">
                            <small style="color:#888;"><?php 
        echo esc_html__( '(e.g. 80px or auto)', 'nexura-logo-showcase' );
        ?></small>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: Appearance -->
                <div class="nexura-accordion">
                    <div class="nexura-accordion-header open" data-target="nexura-acc-appearance" role="button" tabindex="0" aria-expanded="true">
                        <span>🎨 <?php 
        echo esc_html__( 'Appearance', 'nexura-logo-showcase' );
        ?> <span class="nexura-acc-tag orange"><?php 
        echo esc_html__( 'Style', 'nexura-logo-showcase' );
        ?></span></span>
                        <span class="nexura-acc-icon">▾</span>
                    </div>
                    <div class="nexura-accordion-body open" id="nexura-acc-appearance">
                        <div class="nexura-field-row">
                            <label for="nexura_gen_style"><?php 
        echo esc_html__( 'Card Style', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_style" class="nexura-gen-input">
                                <?php 
        foreach ( nexura_get_card_styles() as $val => $label ) {
            ?>
                                <option value="<?php 
            echo esc_attr( $val );
            ?>"><?php 
            echo esc_html( $label );
            ?></option>
                                <?php 
        }
        ?>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_box_shadow"><?php 
        echo esc_html__( 'Box Shadow', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_box_shadow" class="nexura-gen-input">
                                <option value="none"><?php 
        echo esc_html__( '— None / Style Default', 'nexura-logo-showcase' );
        ?></option>
                                <option value="shadow-1"><?php 
        echo esc_html__( '① Soft & Clean', 'nexura-logo-showcase' );
        ?></option>
                                <option value="shadow-2"><?php 
        echo esc_html__( '② Medium Float', 'nexura-logo-showcase' );
        ?></option>
                                <option value="shadow-3"><?php 
        echo esc_html__( '③ Large Float', 'nexura-logo-showcase' );
        ?></option>
                                <option value="shadow-4"><?php 
        echo esc_html__( '④ Sharp Material', 'nexura-logo-showcase' );
        ?></option>
                                <option value="shadow-5"><?php 
        echo esc_html__( '⑤ Deep', 'nexura-logo-showcase' );
        ?></option>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_border_type"><?php 
        echo esc_html__( 'Border', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_border_type" class="nexura-gen-input" style="flex:0.5;">
                                <option value="none"><?php 
        echo esc_html__( 'None', 'nexura-logo-showcase' );
        ?></option>
                                <option value="solid"><?php 
        echo esc_html__( 'Solid', 'nexura-logo-showcase' );
        ?></option>
                                <option value="dashed"><?php 
        echo esc_html__( 'Dashed', 'nexura-logo-showcase' );
        ?></option>
                                <option value="dotted"><?php 
        echo esc_html__( 'Dotted', 'nexura-logo-showcase' );
        ?></option>
                                <option value="double"><?php 
        echo esc_html__( 'Double', 'nexura-logo-showcase' );
        ?></option>
                            </select>
                            <input type="color" id="nexura_gen_border_color" class="nexura-gen-input nexura-border-setting"
                                value="#e3e8ee" title="<?php 
        echo esc_attr__( 'Border Color', 'nexura-logo-showcase' );
        ?>" aria-label="<?php 
        echo esc_attr__( 'Border Color', 'nexura-logo-showcase' );
        ?>" style="display:none;">
                        </div>
                        <div class="nexura-field-row nexura-border-setting" style="display:none;">
                            <label for="nexura_gen_border_width"><?php 
        echo esc_html__( 'Border Width', 'nexura-logo-showcase' );
        ?></label>
                            <input type="range" id="nexura_gen_border_width" class="nexura-gen-input" min="1" max="10" value="1">
                            <span id="val_nexura_gen_border_width" class="nexura-range-val">1</span><small
                                style="color:#888;">px</small>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: Layout & Columns -->
                <div class="nexura-accordion">
                    <div class="nexura-accordion-header open" data-target="nexura-acc-layout" role="button" tabindex="0" aria-expanded="true">
                        <span>📐 <?php 
        echo esc_html__( 'Layout & Columns', 'nexura-logo-showcase' );
        ?> <span class="nexura-acc-tag green"><?php 
        echo esc_html__( 'Responsive', 'nexura-logo-showcase' );
        ?></span></span>
                        <span class="nexura-acc-icon">▾</span>
                    </div>
                    <div class="nexura-accordion-body open" id="nexura-acc-layout">
                        <div class="nexura-field-row">
                            <label for="nexura_gen_layout"><?php 
        echo esc_html__( 'Layout Type', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_layout" class="nexura-gen-input">
                                <?php 
        foreach ( nexura_get_layouts() as $lv => $ll ) {
            ?>
                                <option value="<?php 
            echo esc_attr( $lv );
            ?>"><?php 
            echo esc_html( $ll );
            ?></option>
                                <?php 
        }
        ?>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_columns"><?php 
        echo esc_html__( '🖥️ Desktop', 'nexura-logo-showcase' );
        ?></label>
                            <input type="range" id="nexura_gen_columns" class="nexura-gen-input" min="1" max="10" value="4">
                            <span id="val_nexura_gen_columns" class="nexura-range-val">4</span><small
                                style="color:#888;"><?php 
        echo esc_html__( 'cols', 'nexura-logo-showcase' );
        ?></small>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_tablet_columns"><?php 
        echo esc_html__( '📱 Tablet', 'nexura-logo-showcase' );
        ?></label>
                            <input type="range" id="nexura_gen_tablet_columns" class="nexura-gen-input" min="1" max="8" value="3">
                            <span id="val_nexura_gen_tablet_columns" class="nexura-range-val">3</span><small
                                style="color:#888;"><?php 
        echo esc_html__( 'cols', 'nexura-logo-showcase' );
        ?></small>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_mobile_columns"><?php 
        echo esc_html__( '📲 Mobile', 'nexura-logo-showcase' );
        ?></label>
                            <input type="range" id="nexura_gen_mobile_columns" class="nexura-gen-input" min="1" max="6" value="2">
                            <span id="val_nexura_gen_mobile_columns" class="nexura-range-val">2</span><small
                                style="color:#888;"><?php 
        echo esc_html__( 'cols', 'nexura-logo-showcase' );
        ?></small>
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: Slider Settings -->
                <div class="nexura-accordion nexura-slider-setting" style="display:none;">
                    <div class="nexura-accordion-header open" data-target="nexura-acc-slider" role="button" tabindex="0" aria-expanded="true">
                        <span>🎠 <?php 
        echo esc_html__( 'Slider Settings', 'nexura-logo-showcase' );
        ?></span>
                        <span class="nexura-acc-icon">▾</span>
                    </div>
                    <div class="nexura-accordion-body open" id="nexura-acc-slider">
                        <div class="nexura-field-row">
                            <label for="nexura_gen_arrows"><?php 
        echo esc_html__( 'Show Arrows', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_arrows" class="nexura-gen-input">
                                <option value="true"><?php 
        echo esc_html__( 'Yes', 'nexura-logo-showcase' );
        ?></option>
                                <option value="false"><?php 
        echo esc_html__( 'No', 'nexura-logo-showcase' );
        ?></option>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_arrow_position"><?php 
        echo esc_html__( 'Arrow Position', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_arrow_position" class="nexura-gen-input">
                                <?php 
        foreach ( nexura_get_arrow_positions() as $pval => $plabel ) {
            ?>
                                <option value="<?php 
            echo esc_attr( $pval );
            ?>"><?php 
            echo esc_html( $plabel );
            ?></option>
                                <?php 
        }
        ?>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_dots"><?php 
        echo esc_html__( 'Show Dots', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_dots" class="nexura-gen-input">
                                <option value="true"><?php 
        echo esc_html__( 'Yes', 'nexura-logo-showcase' );
        ?></option>
                                <option value="false"><?php 
        echo esc_html__( 'No', 'nexura-logo-showcase' );
        ?></option>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_autoplay"><?php 
        echo esc_html__( 'Autoplay', 'nexura-logo-showcase' );
        ?></label>
                            <select id="nexura_gen_autoplay" class="nexura-gen-input">
                                <option value="true"><?php 
        echo esc_html__( 'Yes', 'nexura-logo-showcase' );
        ?></option>
                                <option value="false"><?php 
        echo esc_html__( 'No', 'nexura-logo-showcase' );
        ?></option>
                            </select>
                        </div>
                        <div class="nexura-field-row">
                            <label for="nexura_gen_autoplay_speed"><?php 
        echo esc_html__( 'Speed (ms)', 'nexura-logo-showcase' );
        ?></label>
                            <input type="number" id="nexura_gen_autoplay_speed" class="nexura-gen-input" value="3000" min="200" max="20000" step="100"
                                style="width:80px; flex:none;">
                            <small style="color:#888;"><?php 
        echo esc_html__( '(3000 = 3s)', 'nexura-logo-showcase' );
        ?></small>
                        </div>
                        <?php 
        /**
         * Action hook to add extra slider settings.
         */
        do_action( 'nexura_shortcode_generator_slider_settings' );
        ?>
                    </div>
                </div>

                <!-- Direction applies to slider and marquee -->
                <div class="nexura-field-row nexura-direction-setting" style="display:none; margin-top:10px;">
                    <label for="nexura_gen_direction"><?php 
        echo esc_html__( 'Direction', 'nexura-logo-showcase' );
        ?></label>
                    <select id="nexura_gen_direction" class="nexura-gen-input">
                        <option value="left"><?php 
        echo esc_html__( '← Left', 'nexura-logo-showcase' );
        ?></option>
                        <option value="right"><?php 
        echo esc_html__( '→ Right', 'nexura-logo-showcase' );
        ?></option>
                    </select>
                </div>

                <?php 
        if ( !empty( $extra_fields ) ) {
            ?>
                <!-- SECTION 5: Pro / add-on options -->
                <div class="nexura-accordion">
                    <div class="nexura-accordion-header open" data-target="nexura-acc-extra" role="button" tabindex="0" aria-expanded="true">
                        <span>⭐ <?php 
            echo esc_html__( 'Pro Features', 'nexura-logo-showcase' );
            ?> <span class="nexura-acc-tag orange"><?php 
            echo esc_html__( 'Pro', 'nexura-logo-showcase' );
            ?></span></span>
                        <span class="nexura-acc-icon">▾</span>
                    </div>
                    <div class="nexura-accordion-body open" id="nexura-acc-extra">
                        <?php 
            foreach ( $extra_fields as $key => $field ) {
                nexura_render_generator_field( $key, $field );
            }
            ?>
                    </div>
                </div>
                <?php 
        }
        ?>

                <?php 
        /**
         * Action hook to add extra generator fields.
         */
        do_action( 'nexura_shortcode_generator_fields' );
        ?>

                <h2 style="margin-top: 20px;">📋 <?php 
        echo esc_html__( 'Generated Shortcode', 'nexura-logo-showcase' );
        ?></h2>
                <label for="nexura_generated_shortcode" class="screen-reader-text"><?php 
        echo esc_html__( 'Generated Shortcode', 'nexura-logo-showcase' );
        ?></label>
                <input type="text" id="nexura_generated_shortcode" readonly
                    style="width: 100%; padding: 10px; font-family: monospace; background: #f9f9f9; border-radius:4px;"
                    value='[nexura_logo_showcase style="style-1" columns="4" tablet_columns="3" mobile_columns="2" limit="-1"]'>
                <button type="button" id="nexura_copy_shortcode" class="button button-primary" style="margin-top: 10px;">📋 <?php 
        echo esc_html__( 'Copy Shortcode', 'nexura-logo-showcase' );
        ?></button>

                <?php 
        if ( !nexura_ls_is_pro() ) {
            ?>
                <div class="nexura-pro-upgrade-card" style="margin-top: 25px; padding: 16px; background: linear-gradient(135deg, #f0f7ff 0%, #e6f0fa 100%); border: 1px solid #b8daff; border-radius: 8px;">
                    <h3 style="margin: 0 0 8px; color: #0056b3; font-size: 14px; display: flex; align-items: center; gap: 6px;">
                        🚀 <?php 
            echo esc_html__( 'Get more with Nexura Logo Showcase Pro', 'nexura-logo-showcase' );
            ?>
                    </h3>
                    <p style="margin: 0 0 10px; font-size: 12px; color: #333; line-height: 1.5;">
                        <?php 
            echo esc_html__( 'Everything above stays free. Pro adds:', 'nexura-logo-showcase' );
            ?>
                    </p>
                    <ul style="margin: 0 0 12px 18px; font-size: 12px; color: #444; list-style-type: disc; line-height: 1.6;">
                        <li><?php 
            echo esc_html__( 'Continuous marquee ticker (smooth infinite logo scroll)', 'nexura-logo-showcase' );
            ?></li>
                        <li><?php 
            echo esc_html__( 'Bulk Add Logos: create many logos from the Media Library in one click', 'nexura-logo-showcase' );
            ?></li>
                        <li><?php 
            echo esc_html__( '4 extra card styles: Neumorphism, 3D Lift, Dark Neon, Stripe', 'nexura-logo-showcase' );
            ?></li>
                        <li><?php 
            echo esc_html__( 'Group filter tabs above the logo grid', 'nexura-logo-showcase' );
            ?></li>
                        <li><?php 
            echo esc_html__( 'Logo name tooltips on hover', 'nexura-logo-showcase' );
            ?></li>
                        <li><?php 
            echo esc_html__( 'Logo click tracking with a Clicks column in the logo list', 'nexura-logo-showcase' );
            ?></li>
                        <li><?php 
            echo esc_html__( 'Premium email support and automatic updates', 'nexura-logo-showcase' );
            ?></li>
                    </ul>
                    <a href="<?php 
            echo esc_url( nexura_fs()->get_upgrade_url() );
            ?>" class="button button-primary" style="background: #0073aa; border-color: #005177;">
                        <?php 
            echo esc_html__( 'See Pro plans', 'nexura-logo-showcase' );
            ?> &rarr;
                    </a>
                </div>
                <?php 
        }
        ?>
            </div>

            <!-- Right Column: Live Preview -->
            <div id="nexura_preview_panel" style="flex: 2; min-width: 400px; transition: all 0.3s ease;">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; background: #f1f1f1; padding: 10px; border: 1px solid #ccd0d4; border-bottom: none;">
                    <div class="nexura-device-switcher">
                        <button type="button" class="button button-primary nexura-device-btn" data-device="desktop"
                            title="<?php 
        echo esc_attr__( 'Desktop', 'nexura-logo-showcase' );
        ?>" aria-label="<?php 
        echo esc_attr__( 'Desktop', 'nexura-logo-showcase' );
        ?>"><span class="dashicons dashicons-desktop"
                                style="margin-top:4px;"></span></button>
                        <button type="button" class="button nexura-device-btn" data-device="tablet" title="<?php 
        echo esc_attr__( 'Tablet', 'nexura-logo-showcase' );
        ?>" aria-label="<?php 
        echo esc_attr__( 'Tablet', 'nexura-logo-showcase' );
        ?>"><span
                                class="dashicons dashicons-tablet" style="margin-top:4px;"></span></button>
                        <button type="button" class="button nexura-device-btn" data-device="mobile" title="<?php 
        echo esc_attr__( 'Mobile', 'nexura-logo-showcase' );
        ?>" aria-label="<?php 
        echo esc_attr__( 'Mobile', 'nexura-logo-showcase' );
        ?>"><span
                                class="dashicons dashicons-smartphone" style="margin-top:4px;"></span></button>
                    </div>
                    <div>
                        <button type="button" id="nexura_focus_mode" class="button"><span
                            class="dashicons dashicons-fullscreen-alt" style="margin-top:4px;"></span> <?php 
        echo esc_html__( 'Focus Mode', 'nexura-logo-showcase' );
        ?></button>
                        <button type="button" id="nexura_refresh_preview" class="button"><span
                            class="dashicons dashicons-update" style="margin-top:4px;"></span> <?php 
        echo esc_html__( 'Refresh', 'nexura-logo-showcase' );
        ?></button>
                    </div>
                </div>
                <div id="nexura_live_preview_wrapper"
                    style="background: #fff; border: 1px solid #ccd0d4; padding: 20px; display: flex; justify-content: center; overflow-x: hidden; min-height: 300px; flex-grow: 1;">
                    <div id="nexura_device_frame_wrapper">
                        <!-- Phone Frame (mobile) -->
                        <div class="nexura-phone-frame" id="nexura_phone_frame">
                            <div class="nexura-phone-notch"></div>
                            <div class="nexura-phone-screen" id="nexura_phone_screen">
                                <!-- content injected here in mobile mode -->
                            </div>
                            <div class="nexura-phone-home"></div>
                        </div>
                        <!-- Tablet Frame -->
                        <div class="nexura-tablet-frame" id="nexura_tablet_frame">
                            <div class="nexura-tablet-camera"></div>
                            <div class="nexura-tablet-screen" id="nexura_tablet_screen">
                                <!-- content injected here in tablet mode -->
                            </div>
                            <div class="nexura-tablet-home"></div>
                        </div>
                        <!-- Default desktop container -->
                        <div id="nexura_live_preview_container" class="nexura-device-desktop" aria-live="polite">
                            <p style="text-align:center; color:#999; margin-top: 80px;"><?php 
        echo esc_html__( 'Loading preview...', 'nexura-logo-showcase' );
        ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <?php 
    }

    /**
     * AJAX Handler for Live Preview.
     */
    function nexura_live_preview_ajax() {
        check_ajax_referer( 'nexura_live_preview_nonce', 'nonce' );
        if ( !current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You are not allowed to preview logos.', 'nexura-logo-showcase' ), '', array(
                'response' => 403,
            ) );
        }
        $keys = array(
            'group',
            'style',
            'box_shadow',
            'layout',
            'border_type',
            'border_width',
            'border_color',
            'columns',
            'tablet_columns',
            'mobile_columns',
            'limit',
            'orderby',
            'order',
            'arrows',
            'arrow_position',
            'dots',
            'autoplay',
            'autoplay_speed',
            'direction',
            'logo_height'
        );
        $keys = array_merge( $keys, array_keys( nexura_get_extra_fields() ) );
        $atts = array();
        foreach ( $keys as $key ) {
            if ( isset( $_POST[$key] ) && is_scalar( $_POST[$key] ) ) {
                $atts[$key] = sanitize_text_field( wp_unslash( $_POST[$key] ) );
            }
        }
        // Every value is validated again against allow-lists in nexura_sanitize_showcase_atts().
        $html = nexura_render_shortcode( $atts );
        if ( '' === $html ) {
            $html = '<p style="text-align:center; padding: 20px; color: #777;">' . esc_html__( 'No logos found. Please add logos first.', 'nexura-logo-showcase' ) . '</p>';
        }
        echo $html;
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the renderer.
        wp_die();
    }

    add_action( 'wp_ajax_nexura_live_preview', 'nexura_live_preview_ajax' );
    /**
     * Register the logo image size.
     */
    function nexura_add_image_size() {
        add_image_size(
            'nexura-logo-size',
            300,
            200,
            false
        );
    }

    add_action( 'after_setup_theme', 'nexura_add_image_size' );
    /**
     * Keep a shortcode value inside an allow-list.
     *
     * @param mixed  $value   Raw value.
     * @param array  $allowed Allowed values.
     * @param string $default Fallback.
     * @return string
     */
    function nexura_sanitize_choice(  $value, $allowed, $default  ) {
        $value = ( is_scalar( $value ) ? sanitize_key( (string) $value ) : '' );
        return ( in_array( $value, array_map( 'strval', $allowed ), true ) ? $value : $default );
    }

    /**
     * Normalize a boolean-like shortcode attribute to 'true' or 'false'.
     *
     * @param mixed  $value   Raw value.
     * @param string $default Fallback.
     * @return string
     */
    function nexura_sanitize_flag(  $value, $default = 'true'  ) {
        if ( is_bool( $value ) ) {
            return ( $value ? 'true' : 'false' );
        }
        if ( is_numeric( $value ) ) {
            return ( (int) $value === 1 ? 'true' : 'false' );
        }
        $v = strtolower( trim( (string) $value ) );
        if ( in_array( $v, array(
            'true',
            '1',
            'yes',
            'on'
        ), true ) ) {
            return 'true';
        }
        if ( in_array( $v, array(
            'false',
            '0',
            'no',
            'off'
        ), true ) ) {
            return 'false';
        }
        return $default;
    }

    /**
     * Clamp an integer attribute to a safe range.
     *
     * @param mixed $value   Raw value.
     * @param int   $min     Minimum allowed value.
     * @param int   $max     Maximum allowed value.
     * @param int   $default Fallback.
     * @return int
     */
    function nexura_clamp_int(
        $value,
        $min,
        $max,
        $default
    ) {
        if ( !is_numeric( $value ) ) {
            return $default;
        }
        $int = (int) $value;
        if ( $int < $min ) {
            return $min;
        }
        if ( $int > $max ) {
            return $max;
        }
        return $int;
    }

    /**
     * Sanitize and normalize attributes passed to the logo showcase shortcode.
     *
     * @param array|string $atts Raw attributes.
     * @return array
     */
    function nexura_sanitize_showcase_atts(  $atts  ) {
        $extra_fields = nexura_get_extra_fields();
        $defaults = array(
            'group'          => '',
            'style'          => 'style-1',
            'box_shadow'     => 'none',
            'border_type'    => 'none',
            'border_width'   => '1',
            'border_color'   => '#e3e8ee',
            'layout'         => 'grid',
            'columns'        => '4',
            'tablet_columns' => '3',
            'mobile_columns' => '2',
            'limit'          => '-1',
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
            'arrows'         => 'true',
            'arrow_position' => 'outside',
            'dots'           => 'true',
            'autoplay'       => 'true',
            'autoplay_speed' => '3000',
            'direction'      => 'left',
            'logo_height'    => 'auto',
        );
        foreach ( $extra_fields as $key => $field ) {
            $defaults[$key] = ( isset( $field['default'] ) ? $field['default'] : '' );
        }
        $atts = shortcode_atts( $defaults, ( is_array( $atts ) ? $atts : array() ), 'nexura_logo_showcase' );
        $height = strtolower( trim( (string) $atts['logo_height'] ) );
        if ( !preg_match( '/^(auto|\\d{1,4}(?:\\.\\d{1,2})?(?:px|em|rem|%|vh|vw))$/', $height ) ) {
            $height = 'auto';
        }
        $color = sanitize_hex_color( (string) $atts['border_color'] );
        if ( !$color ) {
            $color = '#e3e8ee';
        }
        $limit = ( is_numeric( $atts['limit'] ) ? (int) $atts['limit'] : -1 );
        if ( $limit <= 0 ) {
            $limit = -1;
        }
        if ( $limit > 500 ) {
            $limit = 500;
        }
        $order = strtoupper( (string) $atts['order'] );
        if ( !in_array( $order, array('ASC', 'DESC'), true ) ) {
            $order = 'ASC';
        }
        $clean = array(
            'layout'         => nexura_sanitize_choice( $atts['layout'], array_keys( nexura_get_layouts() ), 'grid' ),
            'columns'        => nexura_clamp_int(
                $atts['columns'],
                1,
                10,
                4
            ),
            'tablet_columns' => nexura_clamp_int(
                $atts['tablet_columns'],
                1,
                8,
                3
            ),
            'mobile_columns' => nexura_clamp_int(
                $atts['mobile_columns'],
                1,
                6,
                2
            ),
            'limit'          => $limit,
            'orderby'        => nexura_sanitize_choice( $atts['orderby'], array_keys( nexura_get_orderby_options() ), 'menu_order' ),
            'order'          => $order,
            'group'          => sanitize_title( (string) $atts['group'] ),
            'style'          => nexura_sanitize_choice( $atts['style'], array_keys( nexura_get_card_styles() ), 'style-1' ),
            'box_shadow'     => nexura_sanitize_choice( $atts['box_shadow'], array(
                'none',
                'shadow-1',
                'shadow-2',
                'shadow-3',
                'shadow-4',
                'shadow-5'
            ), 'none' ),
            'border_type'    => nexura_sanitize_choice( $atts['border_type'], array(
                'none',
                'solid',
                'dashed',
                'dotted',
                'double'
            ), 'none' ),
            'border_width'   => nexura_clamp_int(
                $atts['border_width'],
                1,
                10,
                1
            ),
            'border_color'   => $color,
            'arrows'         => nexura_sanitize_flag( $atts['arrows'], 'true' ),
            'arrow_position' => nexura_sanitize_choice( $atts['arrow_position'], array_keys( nexura_get_arrow_positions() ), 'outside' ),
            'dots'           => nexura_sanitize_flag( $atts['dots'], 'true' ),
            'autoplay'       => nexura_sanitize_flag( $atts['autoplay'], 'true' ),
            'autoplay_speed' => nexura_clamp_int(
                $atts['autoplay_speed'],
                200,
                20000,
                3000
            ),
            'direction'      => nexura_sanitize_choice( $atts['direction'], array('left', 'right'), 'left' ),
            'logo_height'    => $height,
        );
        foreach ( $extra_fields as $key => $field ) {
            $type = ( isset( $field['type'] ) ? $field['type'] : 'select' );
            $default = ( isset( $field['default'] ) ? $field['default'] : '' );
            if ( 'toggle' === $type ) {
                $clean[$key] = nexura_sanitize_flag( $atts[$key], nexura_sanitize_flag( $default, 'false' ) );
            } elseif ( 'number' === $type ) {
                $min = ( isset( $field['min'] ) ? (int) $field['min'] : PHP_INT_MIN );
                $max = ( isset( $field['max'] ) ? (int) $field['max'] : PHP_INT_MAX );
                $clean[$key] = nexura_clamp_int(
                    $atts[$key],
                    $min,
                    $max,
                    (int) $default
                );
            } else {
                $options = ( isset( $field['options'] ) ? array_keys( (array) $field['options'] ) : array() );
                $clean[$key] = nexura_sanitize_choice( $atts[$key], $options, (string) $default );
            }
        }
        /**
         * Filter the sanitized showcase attributes.
         *
         * @param array $clean Sanitized attributes.
         * @param array $atts  Raw attributes merged with defaults.
         */
        return apply_filters( 'nexura_showcase_atts', $clean, $atts );
    }

    /**
     * Build the HTML for one logo item.
     *
     * @param int    $post_id     Logo ID.
     * @param array  $atts        Sanitized showcase attributes.
     * @param string $extra_class Extra item class.
     * @param bool   $duplicate   True for decorative copies (marquee), hidden from assistive tech.
     * @return string
     */
    function nexura_get_logo_item_html(
        $post_id,
        $atts,
        $extra_class = '',
        $duplicate = false
    ) {
        $url = get_post_meta( $post_id, '_nexura_logo_url', true );
        $title = get_the_title( $post_id );
        $height_style = ( 'auto' !== $atts['logo_height'] ? 'height: ' . $atts['logo_height'] . ';' : '' );
        $item_attrs = array(
            'class' => trim( 'nexura-logo-item ' . $extra_class ),
            'style' => $height_style,
        );
        if ( $duplicate ) {
            $item_attrs['aria-hidden'] = 'true';
        }
        /**
         * Filter attributes of a logo item wrapper.
         *
         * @param array $item_attrs Attribute => value.
         * @param int   $post_id    Logo ID.
         * @param array $atts       Showcase attributes.
         */
        $item_attrs = apply_filters(
            'nexura_logo_item_attributes',
            $item_attrs,
            $post_id,
            $atts
        );
        $attr_html = '';
        foreach ( $item_attrs as $name => $value ) {
            if ( '' === $value || null === $value ) {
                continue;
            }
            $attr_html .= ' ' . sanitize_key( $name ) . '="' . esc_attr( $value ) . '"';
        }
        $html = '<div' . $attr_html . '>';
        if ( !empty( $url ) ) {
            $link_attrs = ' href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer"';
            if ( $duplicate ) {
                $link_attrs .= ' tabindex="-1"';
            } else {
                /* translators: %s: logo name. */
                $label = sprintf( __( '%s (opens in a new tab)', 'nexura-logo-showcase' ), $title );
                $link_attrs .= ' aria-label="' . esc_attr( $label ) . '"';
            }
            $html .= '<a' . $link_attrs . '>';
        }
        $thumb_id = get_post_thumbnail_id( $post_id );
        if ( $thumb_id ) {
            $alt = trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) );
            if ( '' === $alt ) {
                $alt = $title;
            }
            $img_attrs = array(
                'class'    => 'nexura-logo-img',
                'alt'      => ( $duplicate ? '' : $alt ),
                'loading'  => 'lazy',
                'decoding' => 'async',
            );
            if ( $height_style ) {
                $img_attrs['style'] = 'max-height: 100%; width: auto; object-fit: contain;';
            }
            $html .= wp_get_attachment_image(
                $thumb_id,
                'nexura-logo-size',
                false,
                $img_attrs
            );
        } else {
            $html .= '<span class="nexura-no-image">' . esc_html( $title ) . '</span>';
        }
        if ( !empty( $url ) ) {
            $html .= '</a>';
        }
        $html .= '</div>';
        return $html;
    }

    /**
     * Shortcode for rendering logos.
     *
     * @param array|string $atts Shortcode attributes.
     * @return string
     */
    function nexura_render_shortcode(  $atts  ) {
        $atts = nexura_sanitize_showcase_atts( $atts );
        wp_enqueue_style( 'nexura-ls-style' );
        if ( 'slider' === $atts['layout'] ) {
            wp_enqueue_style( 'nexura-ls-swiper-css' );
            wp_enqueue_script( 'nexura-ls-swiper-js' );
            wp_enqueue_script( 'nexura-ls-script' );
        }
        /**
         * Let add-ons enqueue assets for the current showcase.
         *
         * @param array $atts Sanitized attributes.
         */
        do_action( 'nexura_enqueue_showcase_assets', $atts );
        $args = array(
            'post_type'              => 'nexura_logo',
            'post_status'            => 'publish',
            'posts_per_page'         => (int) $atts['limit'],
            'no_found_rows'          => true,
            'ignore_sticky_posts'    => true,
            'update_post_term_cache' => false,
            'update_post_meta_cache' => true,
        );
        if ( 'menu_order' === $atts['orderby'] ) {
            $args['orderby'] = array(
                'menu_order' => $atts['order'],
                'date'       => 'DESC',
            );
        } elseif ( 'rand' === $atts['orderby'] ) {
            $args['orderby'] = 'rand';
        } else {
            $args['orderby'] = $atts['orderby'];
            $args['order'] = $atts['order'];
        }
        if ( !empty( $atts['group'] ) ) {
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required to filter logos by the selected group on a limited shortcode query.
            $args['tax_query'] = array(array(
                'taxonomy' => 'nexura_group',
                'field'    => 'slug',
                'terms'    => $atts['group'],
            ));
        }
        /**
         * Filter the logo query arguments.
         *
         * @param array $args WP_Query arguments.
         * @param array $atts Sanitized attributes.
         */
        $args = apply_filters( 'nexura_query_args', $args, $atts );
        $query = new WP_Query($args);
        if ( !$query->have_posts() ) {
            if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
                return '<p class="nexura-empty" style="text-align:center; padding: 20px; color: #777;">' . esc_html__( 'No logos found. Please add logos first.', 'nexura-logo-showcase' ) . '</p>';
            }
            return '';
        }
        $inline_style = sprintf(
            '--nexura-cols-desktop: %d; --nexura-cols-tablet: %d; --nexura-cols-mobile: %d;',
            (int) $atts['columns'],
            (int) $atts['tablet_columns'],
            (int) $atts['mobile_columns']
        );
        if ( 'none' !== $atts['border_type'] ) {
            $inline_style .= sprintf(
                ' --nexura-border-type: %s; --nexura-border-width: %dpx; --nexura-border-color: %s;',
                $atts['border_type'],
                (int) $atts['border_width'],
                $atts['border_color']
            );
        }
        $classes = array('nexura-logo-showcase-wrapper', 'nexura-' . $atts['style'], 'nexura-layout-' . $atts['layout']);
        if ( 'none' !== $atts['box_shadow'] ) {
            $classes[] = 'nexura-' . $atts['box_shadow'];
        }
        if ( 'none' !== $atts['border_type'] ) {
            $classes[] = 'nexura-has-border';
        }
        /**
         * Filter wrapper classes.
         *
         * @param array $classes CSS classes.
         * @param array $atts    Sanitized attributes.
         */
        $classes = apply_filters( 'nexura_wrapper_classes', $classes, $atts );
        $post_ids = wp_list_pluck( $query->posts, 'ID' );
        ob_start();
        echo '<div class="' . esc_attr( implode( ' ', array_map( 'sanitize_html_class', $classes ) ) ) . '" style="' . esc_attr( $inline_style ) . '">';
        /**
         * Output before the logos (e.g. Pro filter tabs).
         *
         * @param array $atts     Sanitized attributes.
         * @param int[] $post_ids Logo IDs.
         */
        do_action( 'nexura_before_showcase', $atts, $post_ids );
        /**
         * Render a custom layout. Return HTML to replace the built-in grid/slider markup.
         *
         * @param string|null $html     Null to use the built-in layout.
         * @param array       $atts     Sanitized attributes.
         * @param int[]       $post_ids Logo IDs.
         */
        $custom = apply_filters(
            'nexura_render_layout',
            null,
            $atts,
            $post_ids
        );
        if ( is_string( $custom ) ) {
            echo $custom;
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts by the layout renderer.
        } elseif ( 'slider' === $atts['layout'] ) {
            $arrow_class = 'nexura-arrows-' . $atts['arrow_position'];
            echo '<div class="nexura-slider-container ' . esc_attr( $arrow_class ) . '" data-columns="' . esc_attr( $atts['columns'] ) . '" data-tablet-columns="' . esc_attr( $atts['tablet_columns'] ) . '" data-mobile-columns="' . esc_attr( $atts['mobile_columns'] ) . '" data-arrows="' . esc_attr( $atts['arrows'] ) . '" data-dots="' . esc_attr( $atts['dots'] ) . '" data-autoplay="' . esc_attr( $atts['autoplay'] ) . '" data-autoplay-speed="' . esc_attr( $atts['autoplay_speed'] ) . '" data-direction="' . esc_attr( $atts['direction'] ) . '">';
            echo '<div class="swiper' . (( 'true' === $atts['dots'] ? ' nexura-has-dots' : '' )) . '">';
            echo '<div class="swiper-wrapper">';
            foreach ( $post_ids as $post_id ) {
                echo nexura_get_logo_item_html( $post_id, $atts, 'swiper-slide' );
                // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while building.
            }
            echo '</div>';
            if ( 'true' === $atts['dots'] ) {
                echo '<div class="swiper-pagination"></div>';
            }
            echo '</div>';
            if ( 'true' === $atts['arrows'] ) {
                echo '<div class="swiper-button-prev"></div>';
                echo '<div class="swiper-button-next"></div>';
            }
            echo '</div>';
        } else {
            echo '<div class="nexura-logo-grid">';
            foreach ( $post_ids as $post_id ) {
                echo nexura_get_logo_item_html( $post_id, $atts );
                // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while building.
            }
            echo '</div>';
        }
        /**
         * Output after the logos.
         *
         * @param array $atts     Sanitized attributes.
         * @param int[] $post_ids Logo IDs.
         */
        do_action( 'nexura_after_showcase', $atts, $post_ids );
        echo '</div>';
        return ob_get_clean();
    }

    add_shortcode( 'nexura_logo_showcase', 'nexura_render_shortcode' );
    /**
     * Activation: register types so WordPress knows about them.
     */
    function nexura_activate_plugin() {
        nexura_register_post_type();
        nexura_register_taxonomy();
        update_option( 'nexura_ls_version', NEXURA_LS_VERSION, false );
    }

    register_activation_hook( __FILE__, 'nexura_activate_plugin' );
}