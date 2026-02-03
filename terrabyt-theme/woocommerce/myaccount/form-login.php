<?php
/**
 * Login Form
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

do_action( 'woocommerce_before_customer_login_form' ); ?>

<div class="tb-login-page">
    <div class="tb-container">
        <?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>

        <div class="tb-auth-layout u-columns col2-set" id="customer_login">

            <div class="u-column1 col-1 tb-login-form">

        <?php endif; ?>

                <div class="tb-auth-box">
                    <h2><?php esc_html_e( 'Login', 'terrabyt' ); ?></h2>

                    <form class="woocommerce-form woocommerce-form-login login" method="post">

                        <?php do_action( 'woocommerce_login_form_start' ); ?>

                        <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide tb-form-group">
                            <label for="username"><?php esc_html_e( 'Username or email address', 'terrabyt' ); ?>&nbsp;<span class="required">*</span></label>
                            <input type="text" class="woocommerce-Input woocommerce-Input--text input-text tb-form-control" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" />
                        </p>
                        <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide tb-form-group">
                            <label for="password"><?php esc_html_e( 'Password', 'terrabyt' ); ?>&nbsp;<span class="required">*</span></label>
                            <input class="woocommerce-Input woocommerce-Input--text input-text tb-form-control" type="password" name="password" id="password" autocomplete="current-password" />
                        </p>

                        <?php do_action( 'woocommerce_login_form' ); ?>

                        <p class="form-row tb-form-group tb-remember-row">
                            <label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
                                <input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" />
                                <span><?php esc_html_e( 'Remember me', 'terrabyt' ); ?></span>
                            </label>
                            <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="tb-forgot-password"><?php esc_html_e( 'Lost your password?', 'terrabyt' ); ?></a>
                        </p>

                        <p class="form-row tb-form-group">
                            <?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
                            <button type="submit" class="woocommerce-button button woocommerce-form-login__submit tb-btn tb-btn-primary tb-btn-lg tb-btn-block" name="login" value="<?php esc_attr_e( 'Log in', 'terrabyt' ); ?>"><?php esc_html_e( 'Log in', 'terrabyt' ); ?></button>
                        </p>

                        <?php do_action( 'woocommerce_login_form_end' ); ?>

                    </form>
                </div>

        <?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>

            </div>

            <div class="u-column2 col-2 tb-register-form">

                <div class="tb-auth-box">
                    <h2><?php esc_html_e( 'Register', 'terrabyt' ); ?></h2>

                    <form method="post" class="woocommerce-form woocommerce-form-register register" <?php do_action( 'woocommerce_register_form_tag' ); ?> >

                        <?php do_action( 'woocommerce_register_form_start' ); ?>

                        <?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>

                            <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide tb-form-group">
                                <label for="reg_username"><?php esc_html_e( 'Username', 'terrabyt' ); ?>&nbsp;<span class="required">*</span></label>
                                <input type="text" class="woocommerce-Input woocommerce-Input--text input-text tb-form-control" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" />
                            </p>

                        <?php endif; ?>

                        <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide tb-form-group">
                            <label for="reg_email"><?php esc_html_e( 'Email address', 'terrabyt' ); ?>&nbsp;<span class="required">*</span></label>
                            <input type="email" class="woocommerce-Input woocommerce-Input--text input-text tb-form-control" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" />
                        </p>

                        <?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>

                            <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide tb-form-group">
                                <label for="reg_password"><?php esc_html_e( 'Password', 'terrabyt' ); ?>&nbsp;<span class="required">*</span></label>
                                <input type="password" class="woocommerce-Input woocommerce-Input--text input-text tb-form-control" name="password" id="reg_password" autocomplete="new-password" />
                            </p>

                        <?php else : ?>

                            <p><?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'terrabyt' ); ?></p>

                        <?php endif; ?>

                        <?php do_action( 'woocommerce_register_form' ); ?>

                        <p class="woocommerce-form-row form-row tb-form-group">
                            <?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
                            <button type="submit" class="woocommerce-Button woocommerce-button button woocommerce-form-register__submit tb-btn tb-btn-secondary tb-btn-lg tb-btn-block" name="register" value="<?php esc_attr_e( 'Register', 'terrabyt' ); ?>"><?php esc_html_e( 'Register', 'terrabyt' ); ?></button>
                        </p>

                        <?php do_action( 'woocommerce_register_form_end' ); ?>

                    </form>
                </div>

            </div>

        </div>
        <?php endif; ?>
    </div>
</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
