<?php
/**
 * The header template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">

    <?php
    // Top Bar
    get_template_part( 'template-parts/header/top-bar' );

    // Main Header
    get_template_part( 'template-parts/header/main-header' );

    // Navigation
    get_template_part( 'template-parts/header/navigation' );
    ?>

    <?php
    // Breadcrumbs
    do_action( 'terrabyt_breadcrumbs' );
    ?>

    <div id="content" class="site-content">
