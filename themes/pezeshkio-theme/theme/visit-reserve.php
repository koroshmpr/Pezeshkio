<?php
/** Template Name: Visit Reserve */

get_header(); ?>

    <section class="container py-20 min-h-full">
        <h1 class="text-secondary text-4xl mb-4 mt-2 pb-2">
            رزرو نوبت
            <span class="text-secondary/40 text-sm">(نسخه آزمایشی)</span>
        </h1>
        <div class="mb-5">
            <?= do_shortcode('[gravityform id="2" title="false" description="false" ajax="true" ]') ?>
        </div>
    </section>
<?php get_footer(); ?>