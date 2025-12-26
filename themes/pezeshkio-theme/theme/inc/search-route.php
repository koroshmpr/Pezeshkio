<?php
function register_new_search(){
    register_rest_route('search/v1','search', array(
        'methods' => WP_REST_Server::READABLE,
        'callback' => 'GoldSearchResults'
    ));
}
function GoldSearchResults($data){
    $mainQuery = new WP_Query(array(
        'post_type' => array('courses'),
        's' => sanitize_text_field($data['term']),
    ));
    $mainResults = array(
        'courses' => array()
    );
    while ($mainQuery->have_posts()) {
        $mainQuery->the_post();
        if (get_post_type() == 'courses') {
            $content = get_the_content();
            $content = wp_strip_all_tags($content);
            $content = wp_trim_words($content, 24, '...'); // limit content to 24 words
            $categories = get_the_terms(get_the_ID(), 'course-category'); // Get the custom taxonomy terms
            $category_names = '';
            if ($categories) {
                foreach ($categories as $category) {
                    if (!empty($category_names)) {
                        $category_names .= ', '; // Add a comma and space as a delimiter
                    }
                    $category_names .= $category->name;
                }
            }
            $mainResults['courses'][] = array(
                'title' => get_the_title(),
                'url' => get_the_permalink(),
                'img' => get_the_post_thumbnail_url(),
                'category' => $category_names, // Combine category names into a single string
                'content' => $content
            );
        }
    }
    return $mainResults;
}
add_action('rest_api_init', 'register_new_search');
?>
