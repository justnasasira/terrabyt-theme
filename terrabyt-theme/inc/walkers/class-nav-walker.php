<?php
/**
 * Custom Navigation Walker
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Custom Nav Walker Class
 */
class Terrabyt_Nav_Walker extends Walker_Nav_Menu {

    /**
     * Start Level
     *
     * @param string   $output Used to append additional content (passed by reference).
     * @param int      $depth  Depth of menu item.
     * @param stdClass $args   An object of wp_nav_menu() arguments.
     */
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
            $t = '';
            $n = '';
        } else {
            $t = "\t";
            $n = "\n";
        }
        $indent = str_repeat( $t, $depth );

        $classes = array( 'sub-menu' );

        if ( $depth === 0 ) {
            $classes[] = 'tb-dropdown-menu';
        }

        $class_names = implode( ' ', apply_filters( 'nav_menu_submenu_css_class', $classes, $args, $depth ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $output .= "{$n}{$indent}<ul{$class_names}>{$n}";
    }

    /**
     * Start Element
     *
     * @param string   $output Used to append additional content (passed by reference).
     * @param WP_Post  $item   Menu item data object.
     * @param int      $depth  Depth of menu item.
     * @param stdClass $args   An object of wp_nav_menu() arguments.
     * @param int      $id     Current item ID.
     */
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
            $t = '';
            $n = '';
        } else {
            $t = "\t";
            $n = "\n";
        }
        $indent = ( $depth ) ? str_repeat( $t, $depth ) : '';

        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        // Check if item has children
        $has_children = in_array( 'menu-item-has-children', $classes, true );

        if ( $has_children ) {
            $classes[] = 'has-dropdown';
        }

        // Add depth class
        $classes[] = 'menu-item-depth-' . $depth;

        $args = apply_filters( 'nav_menu_item_args', $args, $item, $depth );

        $class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
        $id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

        $output .= $indent . '<li' . $id . $class_names . '>';

        $atts           = array();
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';
        if ( '_blank' === $item->target && empty( $item->xfn ) ) {
            $atts['rel'] = 'noopener';
        } else {
            $atts['rel'] = $item->xfn;
        }
        $atts['href']         = ! empty( $item->url ) ? $item->url : '';
        $atts['aria-current'] = $item->current ? 'page' : '';

        // Add aria-haspopup for items with children
        if ( $has_children ) {
            $atts['aria-haspopup'] = 'true';
            $atts['aria-expanded'] = 'false';
        }

        $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
                $value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters( 'the_title', $item->title, $item->ID );
        $title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

        $item_output  = isset( $args->before ) ? $args->before : '';
        $item_output .= '<a' . $attributes . '>';
        $item_output .= isset( $args->link_before ) ? $args->link_before : '';
        $item_output .= $title;
        $item_output .= isset( $args->link_after ) ? $args->link_after : '';

        // Add dropdown arrow for items with children
        if ( $has_children && $depth === 0 ) {
            $item_output .= ' <i class="fas fa-angle-down dropdown-arrow"></i>';
        } elseif ( $has_children && $depth > 0 ) {
            $item_output .= ' <i class="fas fa-angle-right dropdown-arrow"></i>';
        }

        $item_output .= '</a>';
        $item_output .= isset( $args->after ) ? $args->after : '';

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }

    /**
     * End Element
     *
     * @param string   $output Used to append additional content (passed by reference).
     * @param WP_Post  $item   Page data object.
     * @param int      $depth  Depth of page.
     * @param stdClass $args   An object of wp_nav_menu() arguments.
     */
    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
            $t = '';
            $n = '';
        } else {
            $t = "\t";
            $n = "\n";
        }
        $output .= "</li>{$n}";
    }

    /**
     * Fallback
     *
     * @param array $args Menu arguments.
     * @return string
     */
    public static function fallback( $args ) {
        if ( current_user_can( 'edit_theme_options' ) ) {
            $output = '<ul';

            if ( isset( $args['menu_class'] ) ) {
                $output .= ' class="' . esc_attr( $args['menu_class'] ) . '"';
            }

            $output .= '>';
            $output .= '<li class="menu-item">';
            $output .= '<a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">';
            $output .= esc_html__( 'Add a menu', 'terrabyt' );
            $output .= '</a>';
            $output .= '</li>';
            $output .= '</ul>';

            if ( isset( $args['container'] ) && $args['container'] ) {
                $container_class = isset( $args['container_class'] ) ? ' class="' . esc_attr( $args['container_class'] ) . '"' : '';
                $output          = '<' . esc_html( $args['container'] ) . $container_class . '>' . $output . '</' . esc_html( $args['container'] ) . '>';
            }

            return $output;
        }

        return '';
    }
}
