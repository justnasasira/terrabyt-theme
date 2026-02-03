<?php
/**
 * My Account Dashboard
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$allowed_html = array(
    'a' => array(
        'href' => array(),
    ),
);

?>

<div class="tb-dashboard">
    <div class="tb-dashboard-welcome">
        <h2><?php printf( esc_html__( 'Hello %s', 'terrabyt' ), '<strong>' . esc_html( $current_user->display_name ) . '</strong>' ); ?></h2>
        <p>
            <?php
            printf(
                wp_kses( __( 'From your account dashboard you can view your <a href="%1$s">recent orders</a>, manage your <a href="%2$s">shipping and billing addresses</a>, and <a href="%3$s">edit your password and account details</a>.', 'terrabyt' ), $allowed_html ),
                esc_url( wc_get_endpoint_url( 'orders' ) ),
                esc_url( wc_get_endpoint_url( 'edit-address' ) ),
                esc_url( wc_get_endpoint_url( 'edit-account' ) )
            );
            ?>
        </p>
    </div>

    <div class="tb-dashboard-stats">
        <div class="tb-stat-box">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-content">
                <span class="stat-number">
                    <?php
                    $customer_orders = wc_get_orders( array(
                        'customer' => get_current_user_id(),
                        'limit'    => -1,
                        'return'   => 'ids',
                    ) );
                    echo esc_html( count( $customer_orders ) );
                    ?>
                </span>
                <span class="stat-label"><?php esc_html_e( 'Total Orders', 'terrabyt' ); ?></span>
            </div>
        </div>

        <div class="tb-stat-box">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <span class="stat-number">
                    <?php
                    $pending_orders = wc_get_orders( array(
                        'customer' => get_current_user_id(),
                        'status'   => array( 'pending', 'processing', 'on-hold' ),
                        'limit'    => -1,
                        'return'   => 'ids',
                    ) );
                    echo esc_html( count( $pending_orders ) );
                    ?>
                </span>
                <span class="stat-label"><?php esc_html_e( 'Pending Orders', 'terrabyt' ); ?></span>
            </div>
        </div>

        <div class="tb-stat-box">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <span class="stat-number">
                    <?php
                    $completed_orders = wc_get_orders( array(
                        'customer' => get_current_user_id(),
                        'status'   => 'completed',
                        'limit'    => -1,
                        'return'   => 'ids',
                    ) );
                    echo esc_html( count( $completed_orders ) );
                    ?>
                </span>
                <span class="stat-label"><?php esc_html_e( 'Completed Orders', 'terrabyt' ); ?></span>
            </div>
        </div>
    </div>

    <?php
    /**
     * My Account dashboard.
     */
    do_action( 'woocommerce_account_dashboard' );

    /**
     * Deprecated woocommerce_before_my_account action.
     *
     * @deprecated 2.6.0
     */
    do_action( 'woocommerce_before_my_account' );

    /**
     * Deprecated woocommerce_after_my_account action.
     *
     * @deprecated 2.6.0
     */
    do_action( 'woocommerce_after_my_account' );
    ?>
</div>
