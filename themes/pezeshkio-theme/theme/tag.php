<?php
/** Template Name: Blog Category Page */

get_header(); ?>

    <section class="container lg:px-10 py-5 min-h-full">
        <h1 class="text-secondary text-4xl mt-2 max-lg:text-center font-bold">
            <?php single_cat_title(); ?>
        </h1>
            <?php
            $args = array(
                    'taxonomy' => 'post_tag',
            );
            get_template_part('template-parts/blog/category-list', null, $args); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
            <?php
            $post_index = 0; // Initialize a counter outside the loop
            if (have_posts()) : while (have_posts()) : the_post();
                // Use two columns for the first two posts and three columns thereafter
                $grid_class = $post_index < 2 ? 'md:col-span-2 lg:col-span-3' : 'md:col-span-1 lg:col-span-2';
                $post_index++;
                ?>
                <div class="<?php echo $grid_class; ?>">
                    <?php get_template_part('template-parts/single-card-blog'); ?>
                </div>
            <?php endwhile; endif; ?>
        </div>
        <div class="mt-5 py-5 w-100">
            <?php
            $links = paginate_links(array(
                'type' => 'array',
                'prev_next' => false,

            ));
            if ($links) : ?>

                <nav aria-label="age navigation example text-dark">
                    <?php echo '<ul class="pagination gap-x-q justify-content-center align-items-center flex-row-reverse mb-0">';
                    // get_previous_posts_link will return a string or void if no link is set.
                    if ($prev_posts_link = get_previous_posts_link(__('>'))) :
                        echo '<li class="prev-list-item page-item">';
                        echo $prev_posts_link;
                        echo '</li>';
                    endif;
                    echo '<li class="page-item">';
                    echo join('</li><li class="page-item">', $links);
                    echo '</li>';

                    // get_next_posts_link will return a string or void if no link is set.
                    if ($next_posts_link = get_next_posts_link(__('<'))) :
                        echo '<li class="next-list-item page-item">';
                        echo $next_posts_link;
                        echo '</li>';
                    endif;
                    echo '</ul>';
                    ?>
                </nav>

            <?php endif;
            wp_reset_postdata();
            ?>
        </div>
    </section>
<?php get_footer(); ?>