<?php
function custom_endpoint()
{
    add_rewrite_endpoint('custom-page', EP_ROOT | EP_PAGES);
}

add_action('init', 'custom_endpoint');

function custom_endpoint_content()
{
    // Get the current user ID
    $user_id = get_current_user_id();

    // Get the user's orders
    $customer_orders = wc_get_orders(array(
        'customer' => $user_id,
    ));
    $args = array(
        'post_type' => 'product', // Replace 'your_custom_post_type' with the actual name of your custom post type
        'posts_per_page' => -1, // Use -1 to retrieve all posts, or specify a number to limit the results
        'post_status' => 'publish', // You can change this to 'draft', 'pending', etc. if needed
    );
    $custom_query = new WP_Query($args); ?>
    <h3 class="pb-5 text-2xl">
        دوره ها
    </h3>
    <?php if ($customer_orders) {
    if ($custom_query->have_posts()) {
        while ($custom_query->have_posts()) {
            $custom_query->the_post();
            foreach ($customer_orders as $order) {
                $order_items = $order->get_items();
                foreach ($order_items as $item) {
                    // Get the product ID
                    $product_id = $item->get_product_id();
                    $courses = get_posts(array(
                        'post_type' => 'courses',
                        'meta_query' => array(
                            array(
                                'key' => 'course_relation', // name of custom field
                                'value' => '"' . $product_id . '"', // matches exactly "123", not just 123. This prevents a match for "1234"
                                'compare' => 'LIKE'
                            )
                        )
                    ));
                    if ($courses): ?>
                        <ul class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-5">
                            <?php foreach ($courses as $course): ?>
                                <li class="bg-primary-light rounded-lg overflow-hidden shadow">
                                    <?php
                                    // Get the post ID (you should replace this with the actual post ID)
                                    $post_id = get_the_ID();
                                    $thumbnail = get_the_post_thumbnail($course->ID, 'full'); ?>

                                    <a class="relative" href="<?php echo get_permalink($course->ID); ?>">
                                        <div class="absolute top-[10px] right-[10px] bg-primary p-2 rounded-md">
                                            <?php $terms = get_the_terms($course->ID, 'course-category');
                                            if ($terms && !is_wp_error($terms)) {
                                                // Loop through the terms to display or use them
                                                foreach ($terms as $term) { ?>
                                                    <div class="text-white">
                                                        <div>
                                                            <?= esc_html($term->name); ?>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            <?php }
                                            ?>
                                        </div>
                                        <?= $thumbnail; ?>
                                    </a>
                                    <div class="px-4 pb-2">
                                        <h2 class="text-xl mt-2 text-primary"><?php echo get_the_title($course->ID); ?></h2>
                                        <?php
                                        $content_post = get_post($course->ID);
                                        $content = $content_post->post_content;
                                        $content = apply_filters('the_content', $content);
                                        $content = str_replace(']]>', ']]&gt;', $content);
                                        ?>
                                        <p class="text-primary text-sm text-opacity-60 mt-2 text-justify leading-5">
                                            <?= wp_trim_words($content, 16); ?>
                                        </p>
                                        <div class="mt-5 inline-flex w-full justify-between gap-2">
                                            <button data-modal="showModal-<?= $course->ID; ?>"
                                                    class="flex-col justify-center items-center text-white bg-primary rounded-full p-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                                     fill="#fff"
                                                     class="bi bi-play-fill" viewBox="0 0 16 16">
                                                    <path d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393z"/>
                                                </svg>
                                            </button>
                                            <a class="bg-primary pt-2 pb-1 leading-none px-3 text-white transition-all duration-300 hover:bg-opacity-0 hover:text-primary border-1 border-primary hover:border-opacity-100 rounded-md text-sm"
                                               href="<?php echo get_permalink($course->ID); ?>">مشاهده دوره</a>

                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif;

                }
            }


        }

        wp_reset_postdata(); // Reset the post data
    }
} else { ?>
    <span class="text-secondary px-2 py-3 border-1 border-secondary">
       شما در هیچ دوره ای شرکت نکرده اید.
    </span>
<?php }
}

add_action('woocommerce_account_custom-page_endpoint', 'custom_endpoint_content');

function add_custom_page_link($menu_links)
{
    $logout_link = $menu_links ['customer-logout'];
    unset($menu_links ['customer-logout']);
    $menu_links['custom-page'] = 'دوره ها'; // Change 'Custom Page' to your desired link text.
    $menu_links ['customer-logout'] = $logout_link;
    return $menu_links;
}

add_filter('woocommerce_account_menu_items', 'add_custom_page_link', 10, 1);