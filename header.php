<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
    <div class="site-header-inner">
        <div class="site-title">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php bloginfo( 'name' ); ?>
            </a>
        </div>
        <nav class="site-nav">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'komik' ) ); ?>">Daftar Komik</a>
            <a href="<?php echo esc_url( get_permalink( 19 ) ); ?>">Pencarian</a>
        </nav>
    </div>
    <div class="site-header-inner" style="margin-top:8px;">
        <?php get_search_form(); ?>
    </div>
</header>


<div class="komiku-container">
