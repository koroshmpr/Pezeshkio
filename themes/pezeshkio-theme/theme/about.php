<?php
/* Template Name: about */


get_header();
?>

    <section class="container grid gap-y-6 lg:grid-cols-2 my-16">
        <div class="prose max-w-none text-justify lg:pe-10">
            <h1><?php the_title() ?></h1>
            <?php the_content(); ?>
        </div>
        <div data-aos="fade-right" class="w-full">
            <?php
            // Get the post ID
            $post_id = get_the_ID();
            // Get the featured image ID
            $featured_image_id = get_post_thumbnail_id($post_id);
            // Get the full-size image URL
            $image_url = wp_get_attachment_image_src($featured_image_id, 'full');
            // Check if the image URL is available
            if ($image_url) { ?>
                <img class="object-cover h-full opacity-80 rounded-2xl"
                     src="<?php echo $image_url[0]; ?>" alt="<?= the_title(); ?>"
                     title="<?= the_title(); ?>">
            <?php } ?>
        </div>
    </section>
    <section class="container bg-white p-8 rounded-xl">
        <h2 class="text-2xl mb-5">
            ما کی هستیم؟
        </h2>
        <div class="grid grid-cols-3 max-xl:grid-cols-1 justify-center items-center gap-3">
            <?php
            if (have_rows('team_members')):
                while (have_rows('team_members')) : the_row();
                    $title = get_sub_field('title');
                    $subtitle = get_sub_field('subtitle');
                    $image = get_sub_field('image'); ?>
                    <div class="flex-col flex items-center justify-center rounded-xl shadow-lg bg-secondary pt-4 px-4 gap-4 overflow-hidden h-full">
                        <h4 class="font-bold text-sm text-white">
                            <?= $title; ?>
                        </h4>
                        <div class="aspect-square lg:w-64 lg:h-64 w-full h-full">
                            <img src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>"
                                 class="object-cover rounded-2xl h-full">
                        </div>
                    </div>
                <?php endwhile;
            endif; ?>
        </div>
        <div class="text-center mt-10 w-full">
            میتونی برای کسب اطلاع از <a href="/privacy-policy" target="_blank" class="text-secondary underline">قوانین
                پزشکیو</a> هم اینجا رو مطالعه کنی.

        </div>
    </section>
    <section class="container pb-8">
        <h3 class="text-2xl mt-5 mb-5 py-5 border-t border-secondary/20">
            تماس با ما
        </h3>
        <div class="grid grid-cols-2 max-lg:grid-cols-1 items-start gap-4">
            <div>
                <div class="flex flex-col gap-y-3 items-start">
                    <?php $address = get_field('address', 'option');
                    if ($address) :?>
                        <address class="flex gap-1 not-italic justify-center items-center lg:justify-start">
                            <svg width="25" height="25" fill="currentColor" class="bi bi-geo" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                      d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999zm2.493 8.574a.5.5 0 0 1-.411.575c-.712.118-1.28.295-1.655.493a1.3 1.3 0 0 0-.37.265.3.3 0 0 0-.057.09V14l.002.008.016.033a.6.6 0 0 0 .145.15c.165.13.435.27.813.395.751.25 1.82.414 3.024.414s2.273-.163 3.024-.414c.378-.126.648-.265.813-.395a.6.6 0 0 0 .146-.15l.015-.033L12 14v-.004a.3.3 0 0 0-.057-.09 1.3 1.3 0 0 0-.37-.264c-.376-.198-.943-.375-1.655-.493a.5.5 0 1 1 .164-.986c.77.127 1.452.328 1.957.594C12.5 13 13 13.4 13 14c0 .426-.26.752-.544.977-.29.228-.68.413-1.116.558-.878.293-2.059.465-3.34.465s-2.462-.172-3.34-.465c-.436-.145-.826-.33-1.116-.558C3.26 14.752 3 14.426 3 14c0-.599.5-1 .961-1.243.505-.266 1.187-.467 1.957-.594a.5.5 0 0 1 .575.411"/>
                            </svg>
                            <?= get_field('address', 'option'); ?>
                        </address>
                    <?php endif; ?>
                    <?php
                    $phone = get_field('phone', 'option');
                    if ($phone) :?>
                        <a aria-label="call us" class="flex gap-1 transition-colors justify-center lg:justify-start"
                           href="tel:<?= $phone; ?>">
                            <svg width="25" height="25" fill="currentColor" class="bi bi-headset" viewBox="0 0 16 16">
                                <path d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v6a2.5 2.5 0 0 1-2.5 2.5H9.366a1 1 0 0 1-.866.5h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 .866.5H11.5A1.5 1.5 0 0 0 13 12h-1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h1V6a5 5 0 0 0-5-5"/>
                            </svg>
                            <?= $phone; ?>
                        </a>
                    <?php endif;
                    $email = get_field('email', 'option');
                    if ($email) :?>
                        <a aria-label="call us" class="flex gap-2 transition-colors justify-center lg:justify-start"
                           href="mailto:<?= $email; ?>">
                            <svg width="22" height="22" fill="currentColor" class="bi bi-mailbox-flag"
                                 viewBox="0 0 16 16">
                                <path d="M10.5 8.5V3.707l.854-.853A.5.5 0 0 0 11.5 2.5v-2A.5.5 0 0 0 11 0H9.5a.5.5 0 0 0-.5.5v8zM5 7c0 .334-.164.264-.415.157C4.42 7.087 4.218 7 4 7s-.42.086-.585.157C3.164 7.264 3 7.334 3 7a1 1 0 0 1 2 0"/>
                                <path d="M4 3h4v1H6.646A4 4 0 0 1 8 7v6h7V7a3 3 0 0 0-3-3V3a4 4 0 0 1 4 4v6a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V7a4 4 0 0 1 4-4m0 1a3 3 0 0 0-3 3v6h6V7a3 3 0 0 0-3-3"/>
                            </svg>
                            <?= $email; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <?= do_shortcode('[gravityform id = "1" title = "false" description = "false" ajax = "true" ]') ?>
            </div>
        </div>
    </section>
<?php
get_footer();