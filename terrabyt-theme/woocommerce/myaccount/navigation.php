<?php
/**
 * My Account navigation
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

do_action( 'woocommerce_before_account_navigation' );

$icons = array(
    'dashboard'       => 'fa-home',
    'orders'          => 'fa-box',
    'downloads'       => 'fa-download',
    'edit-address'    => 'fa-map-marker-alt',
    'edit-account'    => 'fa-user',
    'customer-logout' => 'fa-sign-out-alt',
);
?>

<nav class="woocommerce-MyAccount-navigation tb-account-nav">
    <div class="tb-account-user-info">
        <?php
        $current_user = wp_get_current_user();
        echo get_avatar( $current_user->ID, 80 );
        ?>
        <div class="user-details">
            <h4><?php echo esc_html( $current_user->display_name ); ?></h4>
            <span><?php echo esc_html( $current_user->user_email ); ?></span>
        </div>
    </div>

    <ul>
        <?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
            <li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); ?>">
                <a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>">
                    <?php if ( isset( $icons[ $endpoint ] ) ) : ?>
                        <i class="fas <?php echo esc_attr( $icons[ $endpoint ] ); ?>"></i>
                    <?php endif; ?>
                    <?php echo esc_html( $label ); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
