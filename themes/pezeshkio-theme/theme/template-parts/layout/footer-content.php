<?php
/**
 * Template part for displaying the footer content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Armani
 */

?>

<footer class="bg-secondary pt-10 lg:pt-16 pb-28" id="footer">
    <div class="container text-white mx-auto grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-4 item-center justify-center lg:justify-between">
        <div class="flex flex-col justify-start item-center">
            <?php
            $args = array(
                'size' => '200',
                'class' => 'justify-center lg:mb-5',
                'height' => '50',
                'logoLink' => 'footer_logo' ?? '',
            );
            get_template_part('template-parts/global/logo', null, $args); ?>
            <?php
            $enamad = get_field('enamad', 'option');
            if ($enamad) :
                ?>
                <div class="flex justify-center mt-5">
                    <?= $enamad;?>
                </div>
            <?php endif; ?>
        </div>
        <div>
            <?php if (has_nav_menu('footerLocationOne')) :
                wp_nav_menu(
                array(
                'theme_location' => 'footerLocationOne',
                'menu_class' => 'footer-menu lg:grid flex gap-3 justify-center lg:justify-start',
                'depth' => 1,
                'walker' => new Footer_Walker_Nav_Menu(), // Add custom walker
                )
                );
           endif; ?>
        </div>
        <div class="flex flex-col gap-y-3 lg:items-start items-center">
            <?php $address = get_field('address', 'option');
            if ($address) :?>
                <address class="flex gap-1 not-italic justify-center items-center lg:justify-start">
                    <svg width="25" height="25" fill="currentColor" class="bi bi-geo" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999zm2.493 8.574a.5.5 0 0 1-.411.575c-.712.118-1.28.295-1.655.493a1.3 1.3 0 0 0-.37.265.3.3 0 0 0-.057.09V14l.002.008.016.033a.6.6 0 0 0 .145.15c.165.13.435.27.813.395.751.25 1.82.414 3.024.414s2.273-.163 3.024-.414c.378-.126.648-.265.813-.395a.6.6 0 0 0 .146-.15l.015-.033L12 14v-.004a.3.3 0 0 0-.057-.09 1.3 1.3 0 0 0-.37-.264c-.376-.198-.943-.375-1.655-.493a.5.5 0 1 1 .164-.986c.77.127 1.452.328 1.957.594C12.5 13 13 13.4 13 14c0 .426-.26.752-.544.977-.29.228-.68.413-1.116.558-.878.293-2.059.465-3.34.465s-2.462-.172-3.34-.465c-.436-.145-.826-.33-1.116-.558C3.26 14.752 3 14.426 3 14c0-.599.5-1 .961-1.243.505-.266 1.187-.467 1.957-.594a.5.5 0 0 1 .575.411"/>
                    </svg>
                    <?= get_field('address', 'option'); ?>
                </address>
            <?php endif; ?>
            <?php
            $phone = get_field('phone', 'option');
            if ($phone) :?>
                <a aria-label="call us" class="flex gap-1 hover:text-warning transition-colors justify-center lg:justify-start" href="tel:<?= $phone; ?>">
                    <svg width="25" height="25" fill="currentColor" class="bi bi-headset" viewBox="0 0 16 16">
                        <path d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v6a2.5 2.5 0 0 1-2.5 2.5H9.366a1 1 0 0 1-.866.5h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 .866.5H11.5A1.5 1.5 0 0 0 13 12h-1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h1V6a5 5 0 0 0-5-5"/>
                    </svg>
                    <?= $phone; ?>
                </a>
            <?php endif;
            $email = get_field('email', 'option');
            if ($email) :?>
            <a aria-label="call us" class="flex gap-2 hover:text-warning transition-colors justify-center lg:justify-start" href="mailto:<?= $email; ?>">
                <svg width="22" height="22" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                    <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z"/>
                </svg>
                <?= $email; ?>
            </a>
            <?php endif; ?>
        </div>

        <?php get_template_part('template-parts/global/social-media'); ?>
    </div>
    <div class="text-white/60 text-sm mt-6 text-center">ﺗﻤﺎﻣﯽ ﺣﻘﻮق ﺑﺮای ﭘﺰﺷﮑﯿﻮ ﻣﺤﻔﻮظ اﺳﺖ</div>
</footer>