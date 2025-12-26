<?php
function submit_rating()
{
    if (isset($_POST['post_id']) && isset($_POST['rating'])) {
        $post_id = intval($_POST['post_id']);
        $rating = intval($_POST['rating']);

        // Store the user's rating in a cookie
        setcookie('user_rating_' . $post_id, $rating, time() + 365 * 24 * 60 * 60, '/');

        // Update the post's rating in post meta data
        $ratings = get_post_meta($post_id, 'post_ratings', true);
        $ratings = is_array($ratings) ? $ratings : array();
        $ratings[] = $rating;
        update_post_meta($post_id, 'post_ratings', $ratings);

        // Calculate the average rating and number of ratings for the post
        $average_rating = calculate_average_rating($post_id);
        $total_ratings = count($ratings);

        // Prepare a JSON array to send as the response
        $response = array(
            'message' => 'Rating updated successfully',
            'average_rating' => round($average_rating, 2),
            'total_ratings' => $total_ratings
        );

        // Send the JSON response
        echo json_encode($response);
    }
    wp_die();
}


function calculate_average_rating($post_id)
{
    $ratings = get_post_meta($post_id, 'post_ratings', true);

    if (!is_array($ratings) || empty($ratings)) {
        return 0;
    }

    $total_ratings = count($ratings);
    $sum_ratings = array_sum($ratings);
    $average_rating = round($sum_ratings / $total_ratings, 1);

    return $average_rating;
}

add_action('wp_ajax_submit_rating', 'submit_rating');
add_action('wp_ajax_nopriv_submit_rating', 'submit_rating');

function get_total_ratings($post_id)
{
    // Retrieve the ratings stored in post meta
    $ratings = get_post_meta($post_id, 'post_ratings', true);

    // Check if ratings exist and return the total count
    if (is_array($ratings)) {
        return count($ratings);
    } else {
        return 0;
    }
}

function post_rating_shortcode($atts)
{
    $post_id = get_the_ID();
    $current_rating = get_post_meta($post_id, 'post_rating', true);
    $average_rating = calculate_average_rating($post_id);
    $user_rating = isset($_COOKIE['user_rating_' . $post_id]) ? intval($_COOKIE['user_rating_' . $post_id]) : 0;
    $total_ratings = get_total_ratings($post_id); // Add this function

    // Add a condition to display a sample rating if total_ratings is zero
    if ($total_ratings == 0) {
        // Generate a random rating between 4 and 5
        $sample_rating = number_format((4 + (rand(0, 100) / 100)), 2);
        $fake_reviews = rand(100, 150);
    } else {
        $sample_rating = $average_rating;
        $fake_reviews = $total_ratings;
    }

    ob_start(); ?>

    <div class="post-rating border-1 border-white border-opacity-30 rounded-md p-2 overflow-hidden my-5">
        <div class="rating-stars inline-flex align-middle w-full justify-between flex-row-reverse">
            <div class="inline-flex gap-1 text-white align-middle">
                <div>(<span class="total-ratings"
                            data-post-id="<?php echo $post_id; ?>"><?php echo $fake_reviews . ' رای'; ?></span>)
                </div>
                <div>
                    <span class="average-rating"
                          data-post-id="<?php echo $post_id; ?>"><?php echo round($sample_rating, 2); ?></span>/<span>5</span>

                </div>
            </div>
            <div class="inline-flex">
                <?php for ($i = 5; $i >= 1; $i--) { ?>
                    <svg class="rate-button peer peer-hover:fill-[#EBB513] hover:fill-[#EBB513] <?= $i <= $user_rating ? 'fill-[#EBB513]' : 'fill-gray' ?>"
                         width="25px" height="25px" viewBox="0 0 28 26"
                         fill="gray" xmlns="http://www.w3.org/2000/svg" data-post-id="<?php echo $post_id; ?>"
                         data-rating="<?php echo $i; ?>">
                        <path d="M21.8914 16.0935C21.5461 16.4282 21.3874 16.9122 21.4661 17.3868L22.6514 23.9468C22.7514 24.5028 22.5168 25.0655 22.0514 25.3868C21.5954 25.7202 20.9888 25.7602 20.4914 25.4935L14.5861 22.4135C14.3808 22.3042 14.1528 22.2455 13.9194 22.2388H13.5581C13.4328 22.2575 13.3101 22.2975 13.1981 22.3588L7.29143 25.4535C6.99943 25.6002 6.66876 25.6522 6.34476 25.6002C5.55543 25.4508 5.02876 24.6988 5.15809 23.9055L6.34476 17.3455C6.42343 16.8668 6.26476 16.3802 5.91943 16.0402L1.10476 11.3735C0.702094 10.9828 0.562094 10.3962 0.746094 9.86683C0.924761 9.33883 1.38076 8.9535 1.93143 8.86683L8.55809 7.9055C9.06209 7.8535 9.50476 7.54683 9.73143 7.0935L12.6514 1.10683C12.7208 0.973496 12.8101 0.850829 12.9181 0.746829L13.0381 0.653496C13.1008 0.584163 13.1728 0.526829 13.2528 0.480163L13.3981 0.426829L13.6248 0.333496H14.1861C14.6874 0.385496 15.1288 0.685496 15.3594 1.1335L18.3181 7.0935C18.5314 7.5295 18.9461 7.83216 19.4248 7.9055L26.0514 8.86683C26.6114 8.94683 27.0794 9.3335 27.2648 9.86683C27.4394 10.4015 27.2888 10.9882 26.8781 11.3735L21.8914 16.0935Z"></path>
                    </svg>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php
    return ob_get_clean();
}

add_shortcode('post_rating', 'post_rating_shortcode');


function course_card_rating_shortcode($atts){
    $post_id = get_the_ID();
    $current_rating = get_post_meta($post_id, 'post_rating', true);
    $average_rating = calculate_average_rating($post_id);
    $user_rating = isset($_COOKIE['user_rating_' . $post_id]) ? intval($_COOKIE['user_rating_' . $post_id]) : 0;
    $total_ratings = get_total_ratings($post_id); // Add this function

    // Add a condition to display a sample rating if total_ratings is zero
    if ($total_ratings == 0) {
        // Generate a random rating between 4 and 5
        $sample_rating = number_format((4 + (rand(0, 100) / 100)), 2);
        $fake_reviews = rand(100, 150);
    } else {
        $sample_rating = $average_rating;
        $fake_reviews = $total_ratings;
    }

    ob_start(); ?>

    <div class="post-rating inline-flex items-center gap-2">
        <div class="inline-flex items-center gap-1">
            <span class="average-rating"
                  data-post-id="<?php echo $post_id; ?>">5</span>/<span><?php echo round($sample_rating, 2); ?></span>
        </div>
        <svg class="rate-button fill-[#EBB513]"
             width="25px" height="25px" viewBox="0 0 28 26"
             fill="gray" xmlns="http://www.w3.org/2000/svg">
            <path d="M21.8914 16.0935C21.5461 16.4282 21.3874 16.9122 21.4661 17.3868L22.6514 23.9468C22.7514 24.5028 22.5168 25.0655 22.0514 25.3868C21.5954 25.7202 20.9888 25.7602 20.4914 25.4935L14.5861 22.4135C14.3808 22.3042 14.1528 22.2455 13.9194 22.2388H13.5581C13.4328 22.2575 13.3101 22.2975 13.1981 22.3588L7.29143 25.4535C6.99943 25.6002 6.66876 25.6522 6.34476 25.6002C5.55543 25.4508 5.02876 24.6988 5.15809 23.9055L6.34476 17.3455C6.42343 16.8668 6.26476 16.3802 5.91943 16.0402L1.10476 11.3735C0.702094 10.9828 0.562094 10.3962 0.746094 9.86683C0.924761 9.33883 1.38076 8.9535 1.93143 8.86683L8.55809 7.9055C9.06209 7.8535 9.50476 7.54683 9.73143 7.0935L12.6514 1.10683C12.7208 0.973496 12.8101 0.850829 12.9181 0.746829L13.0381 0.653496C13.1008 0.584163 13.1728 0.526829 13.2528 0.480163L13.3981 0.426829L13.6248 0.333496H14.1861C14.6874 0.385496 15.1288 0.685496 15.3594 1.1335L18.3181 7.0935C18.5314 7.5295 18.9461 7.83216 19.4248 7.9055L26.0514 8.86683C26.6114 8.94683 27.0794 9.3335 27.2648 9.86683C27.4394 10.4015 27.2888 10.9882 26.8781 11.3735L21.8914 16.0935Z"></path>
        </svg>

    </div>

    <?php
    return ob_get_clean();

}
add_shortcode('card_rating','course_card_rating_shortcode');