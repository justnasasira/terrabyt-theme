<?php
/**
 * The shop sidebar template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! is_active_sidebar( 'sidebar-shop' ) ) {
    return;
}
?>

<aside id="secondary" class="widget-area tb-shop-sidebar">
    <?php dynamic_sidebar( 'sidebar-shop' ); ?>
</aside>
