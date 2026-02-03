/**
 * Theme Customizer enhancements for a better user experience.
 *
 * @package Terrabyt
 */

(function($) {
    'use strict';

    // Site title and description.
    wp.customize('blogname', function(value) {
        value.bind(function(to) {
            $('.site-title a').text(to);
        });
    });

    wp.customize('blogdescription', function(value) {
        value.bind(function(to) {
            $('.site-description').text(to);
        });
    });

    // Header phone number
    wp.customize('terrabyt_phone', function(value) {
        value.bind(function(to) {
            $('.tb-top-bar .phone-number').text(to);
        });
    });

    // Header email
    wp.customize('terrabyt_email', function(value) {
        value.bind(function(to) {
            $('.tb-top-bar .email-address').text(to);
        });
    });

    // Free shipping text
    wp.customize('terrabyt_free_shipping_text', function(value) {
        value.bind(function(to) {
            $('.tb-top-bar .free-shipping').text(to);
        });
    });

    // Footer about text
    wp.customize('terrabyt_footer_about', function(value) {
        value.bind(function(to) {
            $('.tb-footer-about p').text(to);
        });
    });

    // Copyright text
    wp.customize('terrabyt_copyright_text', function(value) {
        value.bind(function(to) {
            $('.tb-copyright-text').html(to);
        });
    });

    // Primary color
    wp.customize('terrabyt_primary_color', function(value) {
        value.bind(function(to) {
            document.documentElement.style.setProperty('--tb-primary', to);
        });
    });

    // Secondary color
    wp.customize('terrabyt_secondary_color', function(value) {
        value.bind(function(to) {
            document.documentElement.style.setProperty('--tb-secondary', to);
        });
    });

})(jQuery);
