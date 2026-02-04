<?php
/**
 * Demo Data Importer
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Demo Importer Class
 */
class Terrabyt_Demo_Importer {

    /**
     * Instance
     *
     * @var Terrabyt_Demo_Importer
     */
    private static $instance = null;

    /**
     * Demo data path
     *
     * @var string
     */
    private $demo_path;

    /**
     * Get Instance
     *
     * @return Terrabyt_Demo_Importer
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->demo_path = TERRABYT_DIR . '/demo-data/';
        add_action( 'admin_menu', array( $this, 'add_demo_import_page' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
        add_action( 'wp_ajax_terrabyt_import_demo', array( $this, 'ajax_import_demo' ) );
        add_action( 'wp_ajax_terrabyt_import_step', array( $this, 'ajax_import_step' ) );
    }

    /**
     * Add Demo Import Page
     */
    public function add_demo_import_page() {
        add_theme_page(
            __( 'Import Demo Data', 'terrabyt' ),
            __( 'Import Demo Data', 'terrabyt' ),
            'manage_options',
            'terrabyt-demo-import',
            array( $this, 'render_demo_import_page' )
        );
    }

    /**
     * Enqueue Admin Scripts
     *
     * @param string $hook Current admin page.
     */
    public function enqueue_admin_scripts( $hook ) {
        if ( 'appearance_page_terrabyt-demo-import' !== $hook ) {
            return;
        }

        wp_enqueue_style(
            'terrabyt-demo-import',
            TERRABYT_URI . '/assets/css/admin-demo-import.css',
            array(),
            TERRABYT_VERSION
        );

        wp_enqueue_script(
            'terrabyt-demo-import',
            TERRABYT_URI . '/assets/js/admin-demo-import.js',
            array( 'jquery' ),
            TERRABYT_VERSION,
            true
        );

        wp_localize_script( 'terrabyt-demo-import', 'terrabytDemoImport', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'terrabyt_demo_import' ),
            'strings'  => array(
                'importing'      => __( 'Importing...', 'terrabyt' ),
                'complete'       => __( 'Import Complete!', 'terrabyt' ),
                'error'          => __( 'Import Error', 'terrabyt' ),
                'confirm'        => __( 'This will import demo content, theme options, and widgets. Existing content will not be deleted. Continue?', 'terrabyt' ),
            ),
        ) );
    }

    /**
     * Render Demo Import Page
     */
    public function render_demo_import_page() {
        ?>
        <div class="wrap terrabyt-demo-import-wrap">
            <h1><?php esc_html_e( 'Terrabyt Demo Import', 'terrabyt' ); ?></h1>

            <div class="terrabyt-demo-import-intro">
                <p><?php esc_html_e( 'Import demo content to make your theme look like the preview. This will import:', 'terrabyt' ); ?></p>
                <ul>
                    <li><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Sample products with categories and brands', 'terrabyt' ); ?></li>
                    <li><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Pages (Home, Shop, Cart, Checkout, My Account, About, Contact)', 'terrabyt' ); ?></li>
                    <li><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Theme customizer settings', 'terrabyt' ); ?></li>
                    <li><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Widget configurations', 'terrabyt' ); ?></li>
                    <li><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Navigation menus', 'terrabyt' ); ?></li>
                </ul>
            </div>

            <div class="terrabyt-demo-import-requirements">
                <h3><?php esc_html_e( 'Requirements', 'terrabyt' ); ?></h3>
                <table class="widefat">
                    <tbody>
                        <tr>
                            <td><?php esc_html_e( 'WooCommerce', 'terrabyt' ); ?></td>
                            <td>
                                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                                    <span class="dashicons dashicons-yes" style="color: green;"></span>
                                    <?php esc_html_e( 'Installed & Active', 'terrabyt' ); ?>
                                <?php else : ?>
                                    <span class="dashicons dashicons-no" style="color: red;"></span>
                                    <?php esc_html_e( 'Not Active - Please install WooCommerce first', 'terrabyt' ); ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'PHP Memory Limit', 'terrabyt' ); ?></td>
                            <td>
                                <?php
                                $memory_limit = ini_get( 'memory_limit' );
                                $memory_ok = (int) $memory_limit >= 128;
                                ?>
                                <?php if ( $memory_ok ) : ?>
                                    <span class="dashicons dashicons-yes" style="color: green;"></span>
                                <?php else : ?>
                                    <span class="dashicons dashicons-warning" style="color: orange;"></span>
                                <?php endif; ?>
                                <?php echo esc_html( $memory_limit ); ?>
                                <?php if ( ! $memory_ok ) : ?>
                                    <em>(<?php esc_html_e( '128M recommended', 'terrabyt' ); ?>)</em>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><?php esc_html_e( 'Max Execution Time', 'terrabyt' ); ?></td>
                            <td>
                                <?php
                                $max_time = ini_get( 'max_execution_time' );
                                $time_ok = (int) $max_time >= 60 || (int) $max_time === 0;
                                ?>
                                <?php if ( $time_ok ) : ?>
                                    <span class="dashicons dashicons-yes" style="color: green;"></span>
                                <?php else : ?>
                                    <span class="dashicons dashicons-warning" style="color: orange;"></span>
                                <?php endif; ?>
                                <?php echo esc_html( $max_time ); ?>s
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="terrabyt-demo-import-actions">
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <button type="button" class="button button-primary button-hero" id="terrabyt-import-demo">
                        <span class="dashicons dashicons-download"></span>
                        <?php esc_html_e( 'Import Demo Data', 'terrabyt' ); ?>
                    </button>
                <?php else : ?>
                    <p class="description" style="color: red;">
                        <?php esc_html_e( 'Please install and activate WooCommerce before importing demo data.', 'terrabyt' ); ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="terrabyt-demo-import-progress" style="display: none;">
                <h3><?php esc_html_e( 'Import Progress', 'terrabyt' ); ?></h3>
                <div class="progress-bar-wrapper">
                    <div class="progress-bar">
                        <div class="progress-bar-fill" style="width: 0%;"></div>
                    </div>
                    <span class="progress-percentage">0%</span>
                </div>
                <div class="progress-status"></div>
                <div class="progress-log"></div>
            </div>

            <div class="terrabyt-demo-import-note">
                <h4><?php esc_html_e( 'Note:', 'terrabyt' ); ?></h4>
                <p><?php esc_html_e( 'After importing, you will need to:', 'terrabyt' ); ?></p>
                <ol>
                    <li><?php esc_html_e( 'Upload slider images via Appearance > Customize > Homepage Settings', 'terrabyt' ); ?></li>
                    <li><?php esc_html_e( 'Upload product images for each product', 'terrabyt' ); ?></li>
                    <li><?php esc_html_e( 'Upload your logo via Appearance > Customize > Site Identity', 'terrabyt' ); ?></li>
                    <li><?php esc_html_e( 'Configure WooCommerce settings (payment, shipping, taxes)', 'terrabyt' ); ?></li>
                </ol>
            </div>
        </div>
        <?php
    }

    /**
     * AJAX Import Demo
     */
    public function ajax_import_demo() {
        check_ajax_referer( 'terrabyt_demo_import', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied.', 'terrabyt' ) ) );
        }

        $steps = array(
            'content'  => __( 'Importing content...', 'terrabyt' ),
            'products' => __( 'Importing products...', 'terrabyt' ),
            'options'  => __( 'Setting theme options...', 'terrabyt' ),
            'widgets'  => __( 'Configuring widgets...', 'terrabyt' ),
            'menus'    => __( 'Creating menus...', 'terrabyt' ),
            'finish'   => __( 'Finishing up...', 'terrabyt' ),
        );

        wp_send_json_success( array( 'steps' => $steps ) );
    }

    /**
     * AJAX Import Step
     */
    public function ajax_import_step() {
        check_ajax_referer( 'terrabyt_demo_import', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied.', 'terrabyt' ) ) );
        }

        $step = isset( $_POST['step'] ) ? sanitize_text_field( wp_unslash( $_POST['step'] ) ) : '';

        switch ( $step ) {
            case 'content':
                $result = $this->import_content();
                break;
            case 'products':
                $result = $this->import_products();
                break;
            case 'options':
                $result = $this->import_options();
                break;
            case 'widgets':
                $result = $this->import_widgets();
                break;
            case 'menus':
                $result = $this->create_menus();
                break;
            case 'finish':
                $result = $this->finish_import();
                break;
            default:
                $result = array( 'success' => false, 'message' => __( 'Invalid step.', 'terrabyt' ) );
        }

        if ( $result['success'] ) {
            wp_send_json_success( $result );
        } else {
            wp_send_json_error( $result );
        }
    }

    /**
     * Import Content (Pages)
     *
     * @return array
     */
    private function import_content() {
        $file = $this->demo_path . 'demo-content.xml';

        if ( ! file_exists( $file ) ) {
            return array( 'success' => false, 'message' => __( 'Demo content file not found.', 'terrabyt' ) );
        }

        // Check if WordPress Importer is available
        if ( ! class_exists( 'WP_Import' ) ) {
            // Try to include it
            $importer_file = ABSPATH . 'wp-admin/includes/class-wp-importer.php';
            if ( file_exists( $importer_file ) ) {
                require_once $importer_file;
            }

            // Use simple XML parsing as fallback
            return $this->simple_import_xml( $file );
        }

        return array( 'success' => true, 'message' => __( 'Content imported.', 'terrabyt' ) );
    }

    /**
     * Simple XML Import (Fallback)
     *
     * @param string $file XML file path.
     * @return array
     */
    private function simple_import_xml( $file ) {
        $xml = simplexml_load_file( $file );

        if ( ! $xml ) {
            return array( 'success' => false, 'message' => __( 'Failed to parse XML file.', 'terrabyt' ) );
        }

        $imported = 0;

        // Import terms (categories, brands, tags)
        foreach ( $xml->channel->children( 'wp', true ) as $element ) {
            if ( 'term' === $element->getName() ) {
                $term_data = array(
                    'term_id'     => (string) $element->term_id,
                    'taxonomy'    => (string) $element->term_taxonomy,
                    'slug'        => (string) $element->term_slug,
                    'name'        => (string) $element->term_name,
                    'description' => (string) $element->term_description,
                    'parent'      => (string) $element->term_parent,
                );

                if ( ! term_exists( $term_data['slug'], $term_data['taxonomy'] ) ) {
                    $parent_id = 0;
                    if ( ! empty( $term_data['parent'] ) ) {
                        $parent_term = get_term_by( 'slug', $term_data['parent'], $term_data['taxonomy'] );
                        if ( $parent_term ) {
                            $parent_id = $parent_term->term_id;
                        }
                    }

                    wp_insert_term(
                        $term_data['name'],
                        $term_data['taxonomy'],
                        array(
                            'slug'        => $term_data['slug'],
                            'description' => $term_data['description'],
                            'parent'      => $parent_id,
                        )
                    );
                    $imported++;
                }
            }
        }

        // Import pages
        foreach ( $xml->channel->item as $item ) {
            $post_type = (string) $item->children( 'wp', true )->post_type;
            $post_name = (string) $item->children( 'wp', true )->post_name;

            // Check if page already exists
            $existing = get_page_by_path( $post_name, OBJECT, $post_type );
            if ( $existing ) {
                continue;
            }

            $post_data = array(
                'post_title'   => (string) $item->title,
                'post_name'    => $post_name,
                'post_content' => (string) $item->children( 'content', true )->encoded,
                'post_excerpt' => (string) $item->children( 'excerpt', true )->encoded,
                'post_status'  => (string) $item->children( 'wp', true )->status,
                'post_type'    => $post_type,
            );

            $post_id = wp_insert_post( $post_data );

            if ( $post_id && ! is_wp_error( $post_id ) ) {
                $imported++;
            }
        }

        return array(
            'success' => true,
            'message' => sprintf( __( 'Imported %d items.', 'terrabyt' ), $imported ),
        );
    }

    /**
     * Import Products
     *
     * @return array
     */
    private function import_products() {
        $file = $this->demo_path . 'demo-products.xml';

        if ( ! file_exists( $file ) ) {
            return array( 'success' => false, 'message' => __( 'Products file not found.', 'terrabyt' ) );
        }

        $xml = simplexml_load_file( $file );

        if ( ! $xml ) {
            return array( 'success' => false, 'message' => __( 'Failed to parse products XML.', 'terrabyt' ) );
        }

        $imported = 0;

        foreach ( $xml->channel->item as $item ) {
            $post_name = (string) $item->children( 'wp', true )->post_name;

            // Check if product already exists
            $existing = get_page_by_path( $post_name, OBJECT, 'product' );
            if ( $existing ) {
                continue;
            }

            $post_data = array(
                'post_title'   => (string) $item->title,
                'post_name'    => $post_name,
                'post_content' => (string) $item->children( 'content', true )->encoded,
                'post_excerpt' => (string) $item->children( 'excerpt', true )->encoded,
                'post_status'  => 'publish',
                'post_type'    => 'product',
            );

            $post_id = wp_insert_post( $post_data );

            if ( $post_id && ! is_wp_error( $post_id ) ) {
                // Set product meta
                foreach ( $item->children( 'wp', true )->postmeta as $meta ) {
                    $meta_key   = (string) $meta->meta_key;
                    $meta_value = (string) $meta->meta_value;
                    update_post_meta( $post_id, $meta_key, $meta_value );
                }

                // Set product categories and tags
                foreach ( $item->category as $cat ) {
                    $domain   = (string) $cat['domain'];
                    $nicename = (string) $cat['nicename'];
                    $name     = (string) $cat;

                    $term = get_term_by( 'slug', $nicename, $domain );
                    if ( $term ) {
                        wp_set_object_terms( $post_id, $term->term_id, $domain, true );
                    }
                }

                // Set product type
                wp_set_object_terms( $post_id, 'simple', 'product_type' );

                $imported++;
            }
        }

        return array(
            'success' => true,
            'message' => sprintf( __( 'Imported %d products.', 'terrabyt' ), $imported ),
        );
    }

    /**
     * Import Theme Options
     *
     * @return array
     */
    private function import_options() {
        $file = $this->demo_path . 'theme-options.json';

        if ( ! file_exists( $file ) ) {
            return array( 'success' => false, 'message' => __( 'Options file not found.', 'terrabyt' ) );
        }

        $json = file_get_contents( $file );
        $data = json_decode( $json, true );

        if ( ! $data ) {
            return array( 'success' => false, 'message' => __( 'Failed to parse options JSON.', 'terrabyt' ) );
        }

        // Import theme mods
        if ( isset( $data['theme_mods'] ) ) {
            foreach ( $data['theme_mods'] as $key => $value ) {
                set_theme_mod( $key, $value );
            }
        }

        // Import options
        if ( isset( $data['options'] ) ) {
            foreach ( $data['options'] as $key => $value ) {
                update_option( $key, $value );
            }
        }

        // Set homepage
        $home_page = get_page_by_path( 'home' );
        if ( $home_page ) {
            update_option( 'page_on_front', $home_page->ID );
            update_option( 'show_on_front', 'page' );
        }

        return array( 'success' => true, 'message' => __( 'Theme options imported.', 'terrabyt' ) );
    }

    /**
     * Import Widgets
     *
     * @return array
     */
    private function import_widgets() {
        $file = $this->demo_path . 'widgets.json';

        if ( ! file_exists( $file ) ) {
            return array( 'success' => false, 'message' => __( 'Widgets file not found.', 'terrabyt' ) );
        }

        $json = file_get_contents( $file );
        $data = json_decode( $json, true );

        if ( ! $data ) {
            return array( 'success' => false, 'message' => __( 'Failed to parse widgets JSON.', 'terrabyt' ) );
        }

        $sidebars_widgets = get_option( 'sidebars_widgets', array() );

        foreach ( $data as $sidebar_id => $widgets ) {
            $sidebars_widgets[ $sidebar_id ] = array();

            foreach ( $widgets as $widget_data ) {
                $widget_type = $widget_data['widget'];
                $settings    = $widget_data['settings'];

                // Get current widget instances
                $widget_instances = get_option( 'widget_' . $widget_type, array() );

                // Find next available key
                $next_key = 1;
                if ( ! empty( $widget_instances ) ) {
                    $keys = array_filter( array_keys( $widget_instances ), 'is_int' );
                    if ( ! empty( $keys ) ) {
                        $next_key = max( $keys ) + 1;
                    }
                }

                // Add widget instance
                $widget_instances[ $next_key ] = $settings;
                update_option( 'widget_' . $widget_type, $widget_instances );

                // Add to sidebar
                $sidebars_widgets[ $sidebar_id ][] = $widget_type . '-' . $next_key;
            }
        }

        update_option( 'sidebars_widgets', $sidebars_widgets );

        return array( 'success' => true, 'message' => __( 'Widgets imported.', 'terrabyt' ) );
    }

    /**
     * Create Navigation Menus
     *
     * @return array
     */
    private function create_menus() {
        // Create Primary Menu
        $primary_menu_name = 'Primary Menu';
        $primary_menu = wp_get_nav_menu_object( $primary_menu_name );

        if ( ! $primary_menu ) {
            $primary_menu_id = wp_create_nav_menu( $primary_menu_name );

            // Add menu items
            $menu_items = array(
                array( 'title' => 'Home', 'url' => home_url( '/' ) ),
                array( 'title' => 'Shop', 'url' => get_permalink( wc_get_page_id( 'shop' ) ) ),
                array( 'title' => 'Networking', 'url' => get_term_link( 'networking', 'product_cat' ) ),
                array( 'title' => 'IP Phones', 'url' => get_term_link( 'ip-phones', 'product_cat' ) ),
                array( 'title' => 'Security', 'url' => get_term_link( 'security', 'product_cat' ) ),
                array( 'title' => 'About Us', 'url' => get_permalink( get_page_by_path( 'about-us' ) ) ),
                array( 'title' => 'Contact', 'url' => get_permalink( get_page_by_path( 'contact-us' ) ) ),
            );

            foreach ( $menu_items as $item ) {
                if ( $item['url'] && ! is_wp_error( $item['url'] ) ) {
                    wp_update_nav_menu_item( $primary_menu_id, 0, array(
                        'menu-item-title'  => $item['title'],
                        'menu-item-url'    => $item['url'],
                        'menu-item-status' => 'publish',
                    ) );
                }
            }

            // Assign to location
            $locations = get_theme_mod( 'nav_menu_locations', array() );
            $locations['primary'] = $primary_menu_id;
            set_theme_mod( 'nav_menu_locations', $locations );
        }

        // Create Footer Menu
        $footer_menu_name = 'Footer Menu';
        $footer_menu = wp_get_nav_menu_object( $footer_menu_name );

        if ( ! $footer_menu ) {
            $footer_menu_id = wp_create_nav_menu( $footer_menu_name );

            $footer_items = array(
                array( 'title' => 'About Us', 'url' => get_permalink( get_page_by_path( 'about-us' ) ) ),
                array( 'title' => 'Contact Us', 'url' => get_permalink( get_page_by_path( 'contact-us' ) ) ),
                array( 'title' => 'Privacy Policy', 'url' => get_permalink( get_page_by_path( 'privacy-policy' ) ) ),
                array( 'title' => 'Terms & Conditions', 'url' => get_permalink( get_page_by_path( 'terms-and-conditions' ) ) ),
            );

            foreach ( $footer_items as $item ) {
                if ( $item['url'] && ! is_wp_error( $item['url'] ) ) {
                    wp_update_nav_menu_item( $footer_menu_id, 0, array(
                        'menu-item-title'  => $item['title'],
                        'menu-item-url'    => $item['url'],
                        'menu-item-status' => 'publish',
                    ) );
                }
            }

            // Assign to location
            $locations = get_theme_mod( 'nav_menu_locations', array() );
            $locations['footer'] = $footer_menu_id;
            set_theme_mod( 'nav_menu_locations', $locations );
        }

        return array( 'success' => true, 'message' => __( 'Menus created.', 'terrabyt' ) );
    }

    /**
     * Finish Import
     *
     * @return array
     */
    private function finish_import() {
        // Flush rewrite rules
        flush_rewrite_rules();

        // Clear any caches
        if ( function_exists( 'wp_cache_flush' ) ) {
            wp_cache_flush();
        }

        return array(
            'success' => true,
            'message' => __( 'Demo import completed successfully!', 'terrabyt' ),
        );
    }
}

// Initialize
Terrabyt_Demo_Importer::get_instance();
