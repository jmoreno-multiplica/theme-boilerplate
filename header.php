<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Trinity
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
	<?php
    $head_code = get_field('head_code', 'option');
    if ($head_code) {
        echo $head_code;
    }
    ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open();
	$body_code = get_field('after_body_tag_code', 'option');
    if ($body_code) {
        echo $body_code;
    } ?>
    <div id="page" class="site">


        <?php get_template_part('inc/headers/megamenu-header'); ?>