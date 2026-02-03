<?php
/**
 * Footer Widgets template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$about_text = get_theme_mod( 'terrabyt_footer_about', 'Terrabyt is a leading IT wholesale and retail distribution company based in the UAE, with a strong presence in Dubai, Abu Dhabi, Al Ain, and Deira. We specialize in delivering a comprehensive range of cutting-edge technology products from top global brands, catering to both retail and wholesale clients across the region.' );
?>

<footer class="tb-footer">
    <div class="tb-container">
        <div class="tb-footer-widgets">
            <!-- About Column -->
            <div class="tb-footer-widget tb-footer-about">
                <h5><?php esc_html_e( 'ABOUT US', 'terrabyt' ); ?></h5>
                <p><?php echo wp_kses_post( $about_text ); ?></p>
            </div>

            <!-- Quick Links Column -->
            <div class="tb-footer-widget">
                <h5><?php esc_html_e( 'QUICK LINKS', 'terrabyt' ); ?></h5>
                <?php
                if ( has_nav_menu( 'footer-links' ) ) :
                    wp_nav_menu( array(
                        'theme_location' => 'footer-links',
                        'menu_class'     => 'tb-footer-menu',
                        'container'      => false,
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    ) );
                else :
                    ?>
                    <ul class="tb-footer-menu">
                        <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ); ?>"><?php esc_html_e( 'Contact Us', 'terrabyt' ); ?></a></li>
                        <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'about-us' ) ) ); ?>"><?php esc_html_e( 'About Us', 'terrabyt' ); ?></a></li>
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <li><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'Track Order', 'terrabyt' ); ?></a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'returns' ) ) ); ?>"><?php esc_html_e( 'Returns', 'terrabyt' ); ?></a></li>
                        <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'warranty' ) ) ); ?>"><?php esc_html_e( 'Warranty', 'terrabyt' ); ?></a></li>
                        <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'delivery' ) ) ); ?>"><?php esc_html_e( 'Deliveries', 'terrabyt' ); ?></a></li>
                        <li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy Policy', 'terrabyt' ); ?></a></li>
                        <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'terms-conditions' ) ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'terrabyt' ); ?></a></li>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Best Categories Column -->
            <div class="tb-footer-widget">
                <h5><?php esc_html_e( 'BEST CATEGORY', 'terrabyt' ); ?></h5>
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <ul class="tb-footer-menu">
                        <?php
                        $categories = get_terms( array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => true,
                            'orderby'    => 'count',
                            'order'      => 'DESC',
                            'number'     => 14,
                        ) );

                        if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
                            foreach ( $categories as $category ) :
                                ?>
                                <li>
                                    <a href="<?php echo esc_url( get_term_link( $category ) ); ?>">
                                        <?php echo esc_html( $category->name ); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Popular Searches Column -->
            <div class="tb-footer-widget">
                <h5><?php esc_html_e( 'POPULAR SEARCHES', 'terrabyt' ); ?></h5>
                <div class="tb-popular-searches">
                    <?php
                    $popular_searches = get_theme_mod( 'terrabyt_popular_searches', 'router, 5g router, access point, poe switch, wifi6, wifi7, ip phone, iphone, grandstream, ubiquiti, tplink, network switch, vpn router, qnap, synology' );
                    $searches = array_map( 'trim', explode( ',', $popular_searches ) );

                    foreach ( $searches as $search ) :
                        if ( ! empty( $search ) ) :
                            ?>
                            <a href="<?php echo esc_url( add_query_arg( 's', urlencode( $search ), home_url( '/' ) ) ); ?>" class="badge">
                                <?php echo esc_html( $search ); ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Download App Column -->
            <div class="tb-footer-widget tb-footer-apps">
                <h5><?php esc_html_e( 'DOWNLOAD OUR APP', 'terrabyt' ); ?></h5>
                <div class="tb-app-downloads">
                    <?php
                    $app_store_link = get_theme_mod( 'terrabyt_app_store_link', '#' );
                    $play_store_link = get_theme_mod( 'terrabyt_play_store_link', '#' );
                    $app_gallery_link = get_theme_mod( 'terrabyt_app_gallery_link', '#' );
                    ?>
                    <a href="<?php echo esc_url( $app_store_link ); ?>" target="_blank" rel="noopener noreferrer">
                        <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/app-store.png' ); ?>" alt="<?php esc_attr_e( 'Download on App Store', 'terrabyt' ); ?>">
                    </a>
                    <a href="<?php echo esc_url( $play_store_link ); ?>" target="_blank" rel="noopener noreferrer">
                        <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/google-play.png' ); ?>" alt="<?php esc_attr_e( 'Get it on Google Play', 'terrabyt' ); ?>">
                    </a>
                    <a href="<?php echo esc_url( $app_gallery_link ); ?>" target="_blank" rel="noopener noreferrer">
                        <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/app-gallery.png' ); ?>" alt="<?php esc_attr_e( 'Explore it on AppGallery', 'terrabyt' ); ?>">
                    </a>
                </div>
            </div>
        </div>

        <!-- Social Links and Payment -->
        <div class="tb-footer-social-row">
            <div class="tb-footer-payment">
                <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/payment-icons/ngenius.png' ); ?>" alt="<?php esc_attr_e( 'Network International', 'terrabyt' ); ?>">
            </div>

            <div class="tb-social-links">
                <?php
                $social_links = array(
                    'facebook'  => get_theme_mod( 'terrabyt_facebook', 'https://www.facebook.com/' ),
                    'twitter'   => get_theme_mod( 'terrabyt_twitter', 'https://twitter.com/' ),
                    'instagram' => get_theme_mod( 'terrabyt_instagram', 'https://www.instagram.com/' ),
                    'youtube'   => get_theme_mod( 'terrabyt_youtube', 'https://www.youtube.com/' ),
                    'linkedin'  => get_theme_mod( 'terrabyt_linkedin', 'https://www.linkedin.com/' ),
                    'tiktok'    => get_theme_mod( 'terrabyt_tiktok', '' ),
                    'pinterest' => get_theme_mod( 'terrabyt_pinterest', '' ),
                );

                foreach ( $social_links as $platform => $url ) :
                    if ( ! empty( $url ) ) :
                        ?>
                        <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $platform ) ); ?>">
                            <i class="fab fa-<?php echo esc_attr( $platform ); ?>"></i>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>
