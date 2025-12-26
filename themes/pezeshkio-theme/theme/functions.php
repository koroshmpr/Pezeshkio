<?php
/**
 * Enqueue scripts and styles.
 */
function theme_scripts()
{
    //    <!-- Icons -->
    wp_enqueue_style('custom', get_stylesheet_directory_uri() . '/custom/custom.css', array());
    wp_enqueue_style('style-tailwind', get_template_directory_uri() . '/public/css/app.css', array());
    wp_enqueue_style('font-face', get_template_directory_uri() . '/public/fonts/bakh/fontface.css', array());
    wp_enqueue_style('remixicon', get_template_directory_uri() . '/public/fonts/remixicon/remixicon.css', array());
//    wp_style_add_data('style', 'rtl', 'replace');
    wp_enqueue_script('main-js', get_template_directory_uri() . '/public/js/app.js', array('jquery'), true);
    wp_enqueue_script('custom-js', get_template_directory_uri() . '/custom/custom.js', true);


    $current_user = wp_get_current_user();
    // Pass AJAX URL to the JavaScript file
    wp_localize_script('main-js', 'custom_login_vars', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'posts_nonce' => wp_create_nonce('load_more_posts'),
        'current_user_id' => $current_user->ID,
        'nonce' => wp_create_nonce('update_user_credentials_nonce')
    ));
};
require get_theme_file_path('/inc/theme-defaults-option.php');
require get_theme_file_path('/inc/toc.php');
//require get_theme_file_path('/inc/course-rating.php');
//require get_theme_file_path('/inc/add-to-cart-ajax.php');
//require get_theme_file_path('/inc/disable-emojis.php');
//require get_theme_file_path('/inc/custom-course-dashboard-menu-item.php');
//require get_theme_file_path('/inc/dashboard-menu-icon.php');
require get_theme_file_path('/inc/header-menu-icon.php');
require get_theme_file_path('/inc/menu-link-custom.php');
require get_theme_file_path('/inc/get_user_ip.php');
require get_theme_file_path('/inc/post-type-registration.php');
require get_theme_file_path('/inc/registration-login-handle.php');
require get_theme_file_path('/inc/reading-time.php');
require get_theme_file_path('/inc/persian-date.php');
require get_theme_file_path('/custom/custom.php');


function create_custom_roles()
{
    add_role('patient', 'Patient', array(
        'read' => true,
        'submit_question' => true, // Custom capability for submitting questions
        // Add more capabilities as needed
    ));

    add_role('doctor', 'Doctor', array(
        'read' => true,
        'submit_question' => true, // Custom capability for submitting questions
        'submit_answer' => true
        // Add more capabilities as needed
    ));
}

add_action('init', 'create_custom_roles');


function hide_admin_bar()
{
    if (!current_user_can('manage_options')) {
        show_admin_bar(false);
    }
}

add_action('after_setup_theme', 'hide_admin_bar');


function handle_question_submission()
{
    if (isset($_POST['question_nonce'], $_POST['question_title'], $_POST['question_content']) && wp_verify_nonce($_POST['question_nonce'], 'submit_question')) {
        $question_title = sanitize_text_field($_POST['question_title']);
        $question_content = sanitize_textarea_field($_POST['question_content']);

        $current_user = wp_get_current_user();
        // Check if the user is logged in and has the right role
        if (is_user_logged_in() && in_array('patient', (array) $current_user->roles)) {
            $question_args = array(
                'post_title' => $question_title,
                'post_content' => $question_content,
                'post_status' => 'pending', // or 'draft' if you want to review it first
                'post_type' => 'questions',
                'post_author' => get_current_user_id(),
            );

            // Insert the post into the database
            $post_id = wp_insert_post($question_args);

            // Check if the post was successfully created
            if (!is_wp_error($post_id)) {
                // Success response for AJAX
                wp_send_json_success('Your question has been submitted successfully!');
            }
        }
    }

    // Error response for AJAX
    wp_send_json_error('Failed to submit the question.');
}

add_action('wp_ajax_handle_question_submission', 'handle_question_submission');
add_action('wp_ajax_nopriv_handle_question_submission', 'handle_question_submission');



function handle_doctor_answer_submission()
{
    if (isset($_POST['submit_answer'], $_POST['doctor_answer_nonce'], $_POST['question_id'])
        && wp_verify_nonce($_POST['doctor_answer_nonce'], 'submit_answer_' . $_POST['question_id'])) {

        $question_id = intval($_POST['question_id']);
        $doctor_answer = sanitize_textarea_field($_POST['doctor_answer']);
        $current_user = wp_get_current_user();
        // Get first and last name
        $first_name = get_user_meta($current_user->ID, 'first_name', true);
        $last_name = get_user_meta($current_user->ID, 'last_name', true);
        $doctors_name = $first_name . ' ' . $last_name;

        // Assuming 'doctor_answers' is your repeater field key
        $row = array(
            'doctors_name' => $doctors_name, // or any other user attribute
            'doctors_answer' => $doctor_answer
        );

        // Add a new row to the repeater field
        add_row('doctor_answers', $row, $question_id);
    }
}

add_action('init', 'handle_doctor_answer_submission');


add_action('wp_ajax_update_user_credentials', 'update_user_credentials');
add_action('wp_ajax_nopriv_update_user_credentials', 'update_user_credentials');

function update_user_credentials()
{
    $response = array();

    // Check if the current user is logged in
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();

        // Check if any field is being updated
        $updated = false;

        if (isset($_POST['new_firstname'])) {
            $new_firstname = sanitize_text_field($_POST['new_firstname']);
            if (!empty($new_firstname)) {
                wp_update_user(array('ID' => $user_id, 'first_name' => $new_firstname));
                $updated = true;
                $response['success'] = true;
                $response['message'] = 'نام با موفقیت به‌روز شد';
            }
        }

        if (isset($_POST['new_lastname'])) {
            $new_lastname = sanitize_text_field($_POST['new_lastname']);
            if (!empty($new_lastname)) {
                wp_update_user(array('ID' => $user_id, 'last_name' => $new_lastname));
                $updated = true;
                $response['success'] = true;
                $response['message'] = 'نام خانوادگی با موفقیت به‌روز شد';
            }
        }

        if (isset($_POST['new_email'])) {
            $new_email = sanitize_email($_POST['new_email']);
            if (!empty($new_email)) {
                $email_exists = email_exists($new_email);
                if (!$email_exists || $email_exists === $user_id) {
                    wp_update_user(array('ID' => $user_id, 'user_email' => $new_email));
                    $updated = true;
                    $response['success'] = true;
                    $response['message'] = 'ایمیل با موفقیت به‌روز شد';
                } else {
                    $response['success'] = false;
                    $response['message'] = 'ایمیل وارد شده قبلاً استفاده شده است';
                }
            }
        }

        if (isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
            $new_password = sanitize_text_field($_POST['new_password']);
            $confirm_new_password = sanitize_text_field($_POST['confirm_new_password']);

            if (!empty($new_password) && !empty($confirm_new_password) && $new_password === $confirm_new_password) {
                wp_set_password($new_password, $user_id);
                $updated = true;
                $response['success'] = true;
                $response['message'] = 'رمز عبور با موفقیت به‌روز شد';
            }
        }

        if (!$updated) {
            $response['success'] = false;
            $response['message'] = 'هیچ تغییری اعمال نشده است';
        }
    } else {
        $response['success'] = false;
        $response['message'] = 'کاربر وارد نشده است';
    }

    echo json_encode($response);
    wp_die();
}


//function coming_soon_redirect() {
//    if ( ! is_user_logged_in() && ! is_page_template( 'coming-soon.php' ) ) {
//        wp_redirect( home_url( '/coming-soon' ) );
//        exit;
//    }
//}
//add_action( 'template_redirect', 'coming_soon_redirect' );
//


function load_more_questions() {
    $paged = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $posts_per_page = get_option('posts_per_page');

    $args = array(
        'post_type'      => 'questions',
        'post_status'    => 'publish',
        'paged'          => $paged,
        'posts_per_page' => $posts_per_page,
    );

    $questions_query = new WP_Query($args);

    if ($questions_query->have_posts()) {
        while ($questions_query->have_posts()) {
            $questions_query->the_post();
            $question_id = get_the_ID();
            get_template_part('template-parts/question-card', null, ['question_id' => $question_id]);
        }
    }
    wp_reset_postdata();
    die();
}

add_action('wp_ajax_load_more_questions', 'load_more_questions');
add_action('wp_ajax_nopriv_load_more_questions', 'load_more_questions');

class Footer_Walker_Nav_Menu extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = ' class="' . esc_attr($class_names) . ' text-gray-500 hover:text-gray-700 transition"';

        $output .= '<li' . $class_names . '>';
        $atts = array();
        $atts['href'] = !empty($item->url) ? $item->url : '';
        $atts['class'] = 'text-white hover:text-warning transition';

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $attributes .= ' ' . $attr . '="' . esc_attr($value) . '"';
            }
        }

        $title = apply_filters('the_title', $item->title, $item->ID);
        $output .= '<a' . $attributes . '>' . $title . '</a>';
    }
}