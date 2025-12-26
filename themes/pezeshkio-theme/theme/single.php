<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package academy
 */

get_header();
?>
    <header class="single-bg-header flex mt-8">
        <div class="container grid lg:grid-cols-2 p-8 gap-y-4 justify-between items-center">
            <div class="flex flex-col text-white/70 gap-y-3 text-sm">
                <h1 class="text-white text-2xl xl:text-4xl font-bold">
                    <?php the_title(); ?>
                </h1>
                <?php $svgSize = '20'; ?>
                <span class="flex gap-x-2">
                                        <svg width="<?= $svgSize ?>" height="<?= $svgSize ?>"
                                             fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                                          <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                        </svg>
                                        <?php
                                        $author_id = get_the_author_meta('ID');
                                        $author_data = get_userdata($author_id);
                                        echo 'نویسنده: ' . $author_data->first_name . ' ' . $author_data->last_name;
                                        ?>
                                    </span>
                <span class="flex gap-x-2">
                 <svg width="<?= $svgSize ?>" height="<?= $svgSize ?>" fill="currentColor" class="bi bi-calendar2-check"
                      viewBox="0 0 16 16">
                  <path d="M10.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                  <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M2 2a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1z"/>
                  <path d="M2.5 4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5z"/>
                </svg>
                    <p>آخرین بروزرسانی:</p>
                    <?= shamsi_date('d F, Y', get_the_modified_time('U')); ?>
                </span>
                <?php
                $approved = get_field('Approved');
                if ($approved) : ?>
                    <span class="flex gap-x-2">
                                <svg width="<?= $svgSize ?>" height="<?= $svgSize ?>" fill="currentColor"
                                     class="bi bi-patch-check-fill" viewBox="0 0 16 16">
                                    <path d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708"/>
                                </svg>
                                <?php
                                echo 'تائید شده توسط: ' . $approved['user_firstname'] . ' ' . $approved['user_lastname']; ?>
                            </span>
                <?php endif; ?>
                <span class="flex gap-x-1">
                                <svg width="<?= $svgSize ?>" height="<?= $svgSize ?>" fill="currentColor"
                                     class="bi bi-stopwatch-fill" viewBox="0 0 16 16">
                                  <path d="M6.5 0a.5.5 0 0 0 0 1H7v1.07A7.001 7.001 0 0 0 8 16a7 7 0 0 0 5.29-11.584l.013-.012.354-.354.353.354a.5.5 0 1 0 .707-.707l-1.414-1.415a.5.5 0 1 0-.707.707l.354.354-.354.354-.012.012A6.97 6.97 0 0 0 9 2.071V1h.5a.5.5 0 0 0 0-1zm2 5.6V9a.5.5 0 0 1-.5.5H4.5a.5.5 0 0 1 0-1h3V5.6a.5.5 0 1 1 1 0"/>
                                </svg>
                                <span>زمان مطالعه:</span>
                                <span class="font-bold"><?= do_shortcode('[reading_time]') ?></span>
                                <span>دقیقه</span>
                            </span>
            </div>
            <div class="max-lg:order-first rounded-xl overflow-hidden">
                <?php
                // Get the post ID
                $post_id = get_the_ID();
                // Get the featured image ID
                $featured_image_id = get_post_thumbnail_id($post_id);
                // Get the full-size image URL
                $image_url = wp_get_attachment_image_src($featured_image_id, 'full');
                // Check if the image URL is available
                if ($image_url) { ?>
                    <img class="object-cover h-full"
                         src="<?php echo $image_url[0]; ?>" alt="<?= the_title(); ?>"
                         title="<?= the_title(); ?>">
                <?php } ?>
            </div>
        </div>
    </header>
    <section class="flex xl:flex-row flex-col gap-3 container max-lg:flex-col-reverse my-10">
        <article class="flex flex-col xl:w-2/3">
            <?php
            $args = array(
                'class' => 'max-lg:hidden'
            );
            get_template_part('template-parts/global/breadcrumb', null, $args); ?>
            <div id="single-content"
                 class="post-content prose max-w-full text-justify mx-auto bg-white lg:p-8 p-5 rounded-lg border border-black/10">

                <!--                --><?php //check_user_country_and_video(get_the_ID()); ?>
                <?php the_content(); ?>
            </div>
            <div class="lg:hidden">
                <div class="mt-5 bg-white p-4 rounded-lg shadow ">
                    <h3 class="text-lg font-bold mb-4">مقالات مرتبط</h3>
                    <?php
                    $current_post_categories = wp_get_post_categories($post->ID);
                    $args = array(
                        'category__in' => $current_post_categories,
                        'posts_per_page' => 3, // Limit the number of posts displayed
                        'post__not_in' => array($post->ID) // Exclude current post from the list
                    );
                    $related_posts = new WP_Query($args);
                    if ($related_posts->have_posts()) :
                        while ($related_posts->have_posts()) : $related_posts->the_post();
                            get_template_part('template-parts/blog/sidebar-card');
                        endwhile;
                        wp_reset_postdata();
                    else : ?>
                        <p>No related posts found.</p>
                    <?php endif; ?>
                </div>
                <a href="/visit"
                   class="bg-secondary flex flex-col p-4 mt-3 rounded-lg transition-all text-white/70 text-base gap-2 w-full text-center justify-center">
                    نیاز به مشاوره پزشکی یا روانشناسی دارید؟
                    <div class="inline-flex gap-2 justify-center text-xl text-white font-bold">
                        رزرو نوبت
                        <i class="ri-calendar-2-line"></i>
                    </div>
                </a>
            </div>
            <div class="bg-white p-5 shadow-sm mt-5 rounded-lg border">
                <h5 class="mb-0 text-2xl pt-3 border-b-3 pe-5 w-fit pb-3 border-secondary">
                    ارسال نظر
                </h5>
                <?php
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;
                ?>
            </div>
        </article>
        <aside class="xl:w-1/3">
            <?php
            $args = array(
                'class' => 'lg:hidden'
            );
            get_template_part('template-parts/global/breadcrumb', null, $args); ?>
            <div class="flex !sticky top-[100px] flex-col gap-2 overflow-y-auto">
                <div x-data="{ open: true }" class="bg-gray-100 border p-5 rounded-xl">
                    <button @click="open = !open" class="text-lg flex justify-between items-center w-full">
                        <span>فهرست مطالب</span>
                        <svg :class="open ? '' : 'rotate-180'" width="16" height="16" fill="currentColor"
                             class="bi bi-chevron-up transition-all" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                  d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708z"/>
                        </svg>
                    </button>
                    <div :class="open ? 'max-h-[70vh] mt-3 pt-3 border-t' : 'max-h-0'"
                         class="duration-[300ms] transition-all overflow-y-scroll">
                        <?php echo do_shortcode('[TOC levels="2"]'); ?>
                    </div>
                </div>
                <div class="hidden lg:block">
                    <div class="mt-5 bg-white p-5 rounded-xl shadow-sm">
                        <h3 class="text-lg font-bold mb-4">مقالات مرتبط</h3>
                        <?php
                        $current_post_categories = wp_get_post_categories($post->ID);
                        $args = array(
                            'category__in' => $current_post_categories,
                            'posts_per_page' => 3, // Limit the number of posts displayed
                            'post__not_in' => array($post->ID) // Exclude current post from the list
                        );
                        $related_posts = new WP_Query($args);
                        if ($related_posts->have_posts()) :
                            while ($related_posts->have_posts()) : $related_posts->the_post();
                                get_template_part('template-parts/blog/sidebar-card');
                            endwhile;
                            wp_reset_postdata();
                        else : ?>
                            <p>No related posts found.</p>
                        <?php endif; ?>
                    </div>
                    <a href="/visit"
                       class="bg-secondary flex flex-col py-3 lg:px-12 mt-3 rounded-lg transition-all text-white/80 hover:brightness-150 text-xl gap-2 w-full text-center justify-center">
                        نیاز به مشاوره پزشکی یا روانشناسی دارید؟
                        <div class="inline-flex gap-2 justify-center text-white font-bold">
                            رزرو نوبت
                            <i class="ri-calendar-2-line"></i>
                        </div>
                    </a>
                </div>
        </aside>
    </section>

<?php
get_footer();
