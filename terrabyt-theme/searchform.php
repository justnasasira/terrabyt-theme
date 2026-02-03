<?php
/**
 * Custom Search Form
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$unique_id = wp_unique_id( 'search-form-' );
?>

<form role="search" method="get" class="search-form tb-search-form-basic" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label for="<?php echo esc_attr( $unique_id ); ?>">
        <span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'terrabyt' ); ?></span>
    </label>
    <input type="search" id="<?php echo esc_attr( $unique_id ); ?>" class="search-field" placeholder="<?php esc_attr_e( 'Search &hellip;', 'terrabyt' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
    <button type="submit" class="search-submit tb-btn tb-btn-primary">
        <i class="fas fa-search"></i>
        <span class="screen-reader-text"><?php esc_html_e( 'Search', 'terrabyt' ); ?></span>
    </button>
</form>
