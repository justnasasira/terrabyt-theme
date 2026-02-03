<?php
/**
 * My Account page
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="tb-my-account">
    <div class="tb-container">
        <div class="tb-account-layout">
            <div class="tb-account-sidebar">
                <?php
                /**
                 * My Account navigation.
                 */
                do_action( 'woocommerce_account_navigation' );
                ?>
            </div>

            <div class="tb-account-content woocommerce-MyAccount-content">
                <?php
                /**
                 * My Account content.
                 */
                do_action( 'woocommerce_account_content' );
                ?>
            </div>
        </div>
    </div>
</div>
