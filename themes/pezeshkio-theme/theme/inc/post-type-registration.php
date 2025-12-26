<?php

function create_question_post_type() {
    register_post_type('questions',
        array(
            'labels' => array(
                'name' => __('Questions'),
                'singular_name' => __('Question')
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'author'),
            'taxonomies' => array('question_category') // Associating the taxonomy
        )
    );
}
add_action('init', 'create_question_post_type');


function create_question_taxonomy() {
    $labels = array(
        'name'              => _x('Question Categories', 'taxonomy general name'),
        'singular_name'     => _x('Question Category', 'taxonomy singular name'),
        'search_items'      => __('Search Question Categories'),
        'all_items'         => __('All Question Categories'),
        'parent_item'       => __('Parent Question Category'),
        'parent_item_colon' => __('Parent Question Category:'),
        'edit_item'         => __('Edit Question Category'),
        'update_item'       => __('Update Question Category'),
        'add_new_item'      => __('Add New Question Category'),
        'new_item_name'     => __('New Question Category Name'),
        'menu_name'         => __('Question Categories'),
    );

    $args = array(
        'hierarchical'      => true, // Set to true for categories-like, false for tags-like
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'question-category'),
    );

    register_taxonomy('question_category', array('questions'), $args);
}
add_action('init', 'create_question_taxonomy');

