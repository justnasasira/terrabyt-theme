<?php
/**
 * The front page template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main" class="site-main tb-homepage">

    <?php
    // Hero Slider
    get_template_part( 'template-parts/components/hero-slider' );
    ?>

    <?php
    // Category Showcase
    get_template_part( 'template-parts/components/category-showcase' );
    ?>

    <div class="tb-container">

        <?php
        // Featured Products Section
        if ( class_exists( 'WooCommerce' ) ) :
            $featured_products = wc_get_products( array(
                'status'   => 'publish',
                'limit'    => 12,
                'featured' => true,
            ) );

            if ( ! empty( $featured_products ) ) :
                ?>
                <section class="tb-products-section tb-featured-products">
                    <div class="tb-section-title">
                        <h2><?php esc_html_e( 'Featured Products', 'terrabyt' ); ?></h2>
                        <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="view-all">
                            <?php esc_html_e( 'View All', 'terrabyt' ); ?> <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="tb-products-carousel swiper" id="featuredProductsCarousel">
                        <div class="swiper-wrapper">
                            <?php
                            foreach ( $featured_products as $product ) :
                                $GLOBALS['product'] = $product;
                                ?>
                                <div class="swiper-slide">
                                    <?php get_template_part( 'template-parts/product/product-card' ); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>

        <?php
        // Promotional Banners (2 columns)
        $banner_1 = get_theme_mod( 'terrabyt_promo_banner_1' );
        $banner_1_link = get_theme_mod( 'terrabyt_promo_banner_1_link', '#' );
        $banner_2 = get_theme_mod( 'terrabyt_promo_banner_2' );
        $banner_2_link = get_theme_mod( 'terrabyt_promo_banner_2_link', '#' );

        if ( $banner_1 || $banner_2 ) :
            ?>
            <section class="tb-promo-section">
                <div class="tb-promo-banners cols-2">
                    <?php if ( $banner_1 ) : ?>
                        <a href="<?php echo esc_url( $banner_1_link ); ?>" class="tb-promo-banner">
                            <img src="<?php echo esc_url( $banner_1 ); ?>" alt="<?php esc_attr_e( 'Promotional Banner', 'terrabyt' ); ?>">
                        </a>
                    <?php else : ?>
                        <a href="#" class="tb-promo-banner">
                            <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/placeholder-banner.png' ); ?>" alt="<?php esc_attr_e( 'Promotional Banner', 'terrabyt' ); ?>">
                        </a>
                    <?php endif; ?>

                    <?php if ( $banner_2 ) : ?>
                        <a href="<?php echo esc_url( $banner_2_link ); ?>" class="tb-promo-banner">
                            <img src="<?php echo esc_url( $banner_2 ); ?>" alt="<?php esc_attr_e( 'Promotional Banner', 'terrabyt' ); ?>">
                        </a>
                    <?php else : ?>
                        <a href="#" class="tb-promo-banner">
                            <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/placeholder-banner.png' ); ?>" alt="<?php esc_attr_e( 'Promotional Banner', 'terrabyt' ); ?>">
                        </a>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php
        // New Arrivals Section
        if ( class_exists( 'WooCommerce' ) ) :
            $new_products = wc_get_products( array(
                'status'  => 'publish',
                'limit'   => 12,
                'orderby' => 'date',
                'order'   => 'DESC',
            ) );

            if ( ! empty( $new_products ) ) :
                ?>
                <section class="tb-products-section tb-new-arrivals">
                    <div class="tb-section-title">
                        <h2><?php esc_html_e( 'New Arrivals', 'terrabyt' ); ?></h2>
                        <a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', wc_get_page_permalink( 'shop' ) ) ); ?>" class="view-all">
                            <?php esc_html_e( 'View All', 'terrabyt' ); ?> <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="tb-products-carousel swiper" id="newArrivalsCarousel">
                        <div class="swiper-wrapper">
                            <?php
                            foreach ( $new_products as $product ) :
                                $GLOBALS['product'] = $product;
                                ?>
                                <div class="swiper-slide">
                                    <?php get_template_part( 'template-parts/product/product-card' ); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>

        <?php
        // Best Sellers Section
        if ( class_exists( 'WooCommerce' ) ) :
            $best_sellers = wc_get_products( array(
                'status'   => 'publish',
                'limit'    => 12,
                'orderby'  => 'meta_value_num',
                'meta_key' => 'total_sales',
                'order'    => 'DESC',
            ) );

            if ( ! empty( $best_sellers ) ) :
                ?>
                <section class="tb-products-section tb-best-sellers">
                    <div class="tb-section-title">
                        <h2><?php esc_html_e( 'Best Sellers', 'terrabyt' ); ?></h2>
                        <a href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', wc_get_page_permalink( 'shop' ) ) ); ?>" class="view-all">
                            <?php esc_html_e( 'View All', 'terrabyt' ); ?> <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="tb-products-carousel swiper" id="bestSellersCarousel">
                        <div class="swiper-wrapper">
                            <?php
                            foreach ( $best_sellers as $product ) :
                                $GLOBALS['product'] = $product;
                                ?>
                                <div class="swiper-slide">
                                    <?php get_template_part( 'template-parts/product/product-card' ); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>

        <?php
        // On Sale Products Section
        if ( class_exists( 'WooCommerce' ) ) :
            $sale_products = wc_get_products( array(
                'status'   => 'publish',
                'limit'    => 12,
                'on_sale'  => true,
            ) );

            if ( ! empty( $sale_products ) ) :
                ?>
                <section class="tb-products-section tb-on-sale">
                    <div class="tb-section-title">
                        <h2><?php esc_html_e( 'Hot Deals', 'terrabyt' ); ?></h2>
                        <a href="<?php echo esc_url( add_query_arg( 'on_sale', 'true', wc_get_page_permalink( 'shop' ) ) ); ?>" class="view-all">
                            <?php esc_html_e( 'View All', 'terrabyt' ); ?> <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="tb-products-carousel swiper" id="onSaleCarousel">
                        <div class="swiper-wrapper">
                            <?php
                            foreach ( $sale_products as $product ) :
                                $GLOBALS['product'] = $product;
                                ?>
                                <div class="swiper-slide">
                                    <?php get_template_part( 'template-parts/product/product-card' ); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>

    </div><!-- .tb-container -->

    <?php
    // Brands Slider
    get_template_part( 'template-parts/components/brands-slider' );
    ?>

</main>

<?php
// Add carousel initialization script
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Featured Products Carousel
    if (document.getElementById('featuredProductsCarousel')) {
        new Swiper('#featuredProductsCarousel', {
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: '#featuredProductsCarousel .swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '#featuredProductsCarousel .swiper-button-next',
                prevEl: '#featuredProductsCarousel .swiper-button-prev',
            },
            breakpoints: {
                480: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                992: { slidesPerView: 4 },
                1200: { slidesPerView: 5 },
            }
        });
    }

    // New Arrivals Carousel
    if (document.getElementById('newArrivalsCarousel')) {
        new Swiper('#newArrivalsCarousel', {
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: '#newArrivalsCarousel .swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '#newArrivalsCarousel .swiper-button-next',
                prevEl: '#newArrivalsCarousel .swiper-button-prev',
            },
            breakpoints: {
                480: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                992: { slidesPerView: 4 },
                1200: { slidesPerView: 5 },
            }
        });
    }

    // Best Sellers Carousel
    if (document.getElementById('bestSellersCarousel')) {
        new Swiper('#bestSellersCarousel', {
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: '#bestSellersCarousel .swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '#bestSellersCarousel .swiper-button-next',
                prevEl: '#bestSellersCarousel .swiper-button-prev',
            },
            breakpoints: {
                480: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                992: { slidesPerView: 4 },
                1200: { slidesPerView: 5 },
            }
        });
    }

    // On Sale Carousel
    if (document.getElementById('onSaleCarousel')) {
        new Swiper('#onSaleCarousel', {
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: '#onSaleCarousel .swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '#onSaleCarousel .swiper-button-next',
                prevEl: '#onSaleCarousel .swiper-button-prev',
            },
            breakpoints: {
                480: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                992: { slidesPerView: 4 },
                1200: { slidesPerView: 5 },
            }
        });
    }
});
</script>

<?php
get_footer();
