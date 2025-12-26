<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <?php
    $focus_keyword = get_post_meta(get_the_ID(), 'rank_math_focus_keyword', true);
    ?>
    <meta name="keywords" content="<?= $focus_keyword ??  get_bloginfo('name'); ?>">
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <?php
    $scripts = get_field('header-scripts', 'option');
    echo $scripts ?? '';
    ?>
</head>
<body <?php body_class(); ?> x-data="{ open: false, scrolled: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })">
<?php
$isRegister = !is_page_template('registration-login.php');
$scripts = get_field('body-scripts', 'option');
echo $scripts ?? ''; ?>
<?php if($isRegister) {
    get_template_part('template-parts/layout/header-content');
    get_template_part('template-parts/layout/header-nav');
}?>
<main id="<?= get_post_type() ?? ''; ?>-<?= the_ID(); ?>"
      class="<?= $isRegister ? 'pt-[40px]' : ''; ?>">



