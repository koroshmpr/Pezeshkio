<?php
/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package academy
 */
global $wp;
// Define login and logout URLs
$login_url = wp_login_url(get_permalink());
$current_user = wp_get_current_user();
$current_url = home_url($wp->request); // Get the current URL

?>
<header :class="scrolled ? 'top-0' : <?= current_user_can( 'administrator' ) ? 'top-8' : 'top-0' ?>" class="bg-white py-4 fixed w-full inset-x-0 z-50 transition-all duration-300 shadow-md lg:rounded-b-xl">
    <div class="container mx-auto flex justify-between">
        <a href="<?= is_user_logged_in() ? home_url('/dashboard') : esc_url(home_url('/registration-and-login/')); ?>"
           class="flex gap-x-1 justify-center items-center group text-secondary/60">
            <svg width="20" height="20" fill="currentColor" class="bi bi-person-fill group-hover:scale-125 transition-all duration-300 text-secondary/90"
                 viewBox="0 0 16 16">
                <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
            </svg>
            <span class="text-sm group-hover:text-secondary transition-colors"><?= is_user_logged_in() ? esc_html($current_user->first_name) : 'ورود'; ?></span>
        </a>
        <a href="<?= home_url(); ?>" class="uppercase font-bold text-xl">
            پزشکیو
        </a>
        <div class="w-16"></div>
    </div>
</header>


