<?php
/**
 * Navigation template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="tb-navigation">
    <div class="tb-container">
        <div class="tb-navigation-inner">
            <!-- All Categories Dropdown -->
            <div class="tb-all-categories">
                <button class="tb-all-categories-toggle" aria-expanded="false" aria-controls="allCategoriesMenu">
                    <i class="fas fa-bars"></i>
                    <span><?php esc_html_e( 'All Categories', 'terrabyt' ); ?></span>
                    <i class="fas fa-angle-down"></i>
                </button>

                <ul class="tb-all-categories-menu" id="allCategoriesMenu">
                    <?php
                    if ( class_exists( 'WooCommerce' ) ) :
                        $product_categories = get_terms( array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => true,
                            'parent'     => 0,
                            'number'     => 15,
                        ) );

                        if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) :
                            foreach ( $product_categories as $category ) :
                                $children = get_terms( array(
                                    'taxonomy'   => 'product_cat',
                                    'hide_empty' => true,
                                    'parent'     => $category->term_id,
                                ) );
                                ?>
                                <li class="<?php echo ! empty( $children ) ? 'has-children' : ''; ?>">
                                    <a href="<?php echo esc_url( get_term_link( $category ) ); ?>">
                                        <?php echo esc_html( $category->name ); ?>
                                        <?php if ( ! empty( $children ) ) : ?>
                                            <i class="fas fa-angle-right"></i>
                                        <?php endif; ?>
                                    </a>

                                    <?php if ( ! empty( $children ) ) : ?>
                                        <div class="tb-mega-menu">
                                            <div class="tb-mega-menu-columns">
                                                <?php
                                                $columns = array_chunk( $children, ceil( count( $children ) / 3 ) );
                                                foreach ( $columns as $column ) :
                                                    ?>
                                                    <div class="tb-mega-menu-column">
                                                        <ul>
                                                            <?php foreach ( $column as $child ) : ?>
                                                                <li>
                                                                    <a href="<?php echo esc_url( get_term_link( $child ) ); ?>">
                                                                        <?php echo esc_html( $child->name ); ?>
                                                                    </a>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <?php
                                            // Category thumbnail as banner
                                            $thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
                                            if ( $thumbnail_id ) :
                                                ?>
                                                <div class="tb-mega-menu-banner">
                                                    <a href="<?php echo esc_url( get_term_link( $category ) ); ?>">
                                                        <?php echo wp_get_attachment_image( $thumbnail_id, 'medium' ); ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </li>
                                <?php
                            endforeach;
                        endif;
                    endif;
                    ?>
                </ul>
            </div>

            <!-- Main Navigation Menu -->
            <nav class="tb-main-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'terrabyt' ); ?>">
                <?php
                if ( has_nav_menu( 'primary' ) ) :
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'tb-main-menu',
                        'container'      => false,
                        'fallback_cb'    => false,
                        'depth'          => 3,
                        'walker'         => new Terrabyt_Nav_Walker(),
                    ) );
                else :
                    // Default menu items
                    ?>
                    <ul class="tb-main-menu">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'terrabyt' ); ?></a></li>
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop', 'terrabyt' ); ?></a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'about' ) ) ); ?>"><?php esc_html_e( 'About Us', 'terrabyt' ); ?></a></li>
                        <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ); ?>"><?php esc_html_e( 'Contact', 'terrabyt' ); ?></a></li>
                    </ul>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</div>

<!-- Mobile Navigation -->
<div class="tb-mobile-nav" id="mobileNav">
    <div class="tb-mobile-nav-header">
        <h4><?php esc_html_e( 'Menu', 'terrabyt' ); ?></h4>
        <button class="tb-mobile-nav-close" id="mobileNavClose" aria-label="<?php esc_attr_e( 'Close menu', 'terrabyt' ); ?>">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="tb-mobile-nav-search">
        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="search" name="s" placeholder="<?php esc_attr_e( 'Search...', 'terrabyt' ); ?>">
            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <input type="hidden" name="post_type" value="product">
            <?php endif; ?>
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="tb-mobile-nav-content">
        <?php
        if ( has_nav_menu( 'mobile' ) ) :
            wp_nav_menu( array(
                'theme_location' => 'mobile',
                'menu_class'     => 'tb-mobile-menu',
                'container'      => false,
                'fallback_cb'    => false,
                'depth'          => 2,
            ) );
        elseif ( has_nav_menu( 'primary' ) ) :
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_class'     => 'tb-mobile-menu',
                'container'      => false,
                'fallback_cb'    => false,
                'depth'          => 2,
            ) );
        endif;
        ?>

        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
            <div class="tb-mobile-nav-categories">
                <h5><?php esc_html_e( 'Categories', 'terrabyt' ); ?></h5>
                <ul>
                    <?php
                    $categories = get_terms( array(
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => true,
                        'parent'     => 0,
                        'number'     => 10,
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
            </div>
        <?php endif; ?>
    </div>

    <div class="tb-mobile-nav-footer">
        <?php if ( is_user_logged_in() ) : ?>
            <a href="<?php echo class_exists( 'WooCommerce' ) ? esc_url( wc_get_page_permalink( 'myaccount' ) ) : '#'; ?>">
                <i class="fas fa-user"></i> <?php esc_html_e( 'My Account', 'terrabyt' ); ?>
            </a>
            <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>">
                <i class="fas fa-sign-out-alt"></i> <?php esc_html_e( 'Logout', 'terrabyt' ); ?>
            </a>
        <?php else : ?>
            <a href="<?php echo class_exists( 'WooCommerce' ) ? esc_url( wc_get_page_permalink( 'myaccount' ) ) : esc_url( wp_login_url() ); ?>">
                <i class="fas fa-sign-in-alt"></i> <?php esc_html_e( 'Login', 'terrabyt' ); ?>
            </a>
        <?php endif; ?>
    </div>
</div>
