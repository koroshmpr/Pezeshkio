<?php /* Template Name: questions */
get_header();
    ?>

    <div class="container lg:px-20 py-16">
        <div class="bg-secondary p-5 rounded-3xl flex flex-col items-start justify-center gap-3 mb-5">
            <span class="text-white">
                خدمات پزشکی
            </span>
            <h1 class="xl:text-4xl text-xl text-white font-bold">
                <?= get_field('hero_text'); ?>
            </h1>
            <div  @click="open = true;" class="cursor-pointer bg-warning p-2 rounded-2xl w-full text-center border border-warning hover:bg-opacity-0 hover:text-warning transition-all duration-300">
                ثبت سوال
            </div>
        </div>
        <?php get_template_part('template-parts/forum/answer-form'); ?>

    </div>


<?php
get_footer();
