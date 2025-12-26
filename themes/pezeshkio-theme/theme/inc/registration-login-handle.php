<?php

function custom_logout_redirect($logout_url, $redirect)
{
    // Specify the URL you want users to be redirected to after logout
    $custom_redirect_url = home_url('/registration-and-login/');

    // Check if the current logout URL already contains a redirect parameter
    if (strpos($logout_url, 'redirect_to=') === false) {
        // If not, add the custom redirect URL as a parameter
        $logout_url = add_query_arg('redirect_to', urlencode($custom_redirect_url), $logout_url);
    }

    return $logout_url;
}

add_filter('logout_url', 'custom_logout_redirect', 10, 2);


function handle_custom_registration_form()
{
    if (isset($_POST['register'])) {
        $user_role = sanitize_text_field($_POST['user_role']);
        $user_first_name = sanitize_text_field($_POST['user_first_name']);
        $user_last_name = sanitize_text_field($_POST['user_last_name']);
        $user_email = sanitize_email($_POST['user_email']);
        $user_password = sanitize_text_field($_POST['user_password']);
//        $recaptcha_response = sanitize_text_field($_POST['g-recaptcha-response']);

//        error_log('reCAPTCHA Token: ' . $recaptcha_response);
//        $recaptcha_secret_key = '6LcASF0pAAAAAJjiuyKF1R4T8t7XcGESHX7w0Hun'; // Replace with your secret key
//        $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
//        $recaptcha_data = [
//            'secret' => $recaptcha_secret_key,
//            'response' => $recaptcha_response,
//        ];
//
//        $recaptcha_options = [
//            'http' => [
//                'header' => 'Content-type: application/x-www-form-urlencoded',
//                'method' => 'POST',
//                'content' => http_build_query($recaptcha_data),
//            ],
//        ];
//
//        $recaptcha_context = stream_context_create($recaptcha_options);
//        $recaptcha_result = json_decode(file_get_contents($recaptcha_url, false, $recaptcha_context));
//
//        if (!$recaptcha_result->success || $recaptcha_result->action != 'register_form') {
//            // reCAPTCHA verification failed
//            $response['register_status'] = 'error';
//            $response['message'] = 'reCAPTCHA verification failed.';
//            wp_send_json($response);
//        }

        $response = ['register_status' => '', 'message' => ''];

        // Create the user account with a password
        $user_id = wp_create_user($user_email, $user_password, $user_email);

        // Check if user creation was successful
        if (is_wp_error($user_id)) {
            $response['register_status'] = 'error';
            $response['message'] = 'Registration failed. Please check your credentials.';
        } else {
            // Assign the selected role to the user
            $user = new WP_User($user_id);

            if ($user_role === 'doctor') {
                $user->set_role('doctor');

                // Set doctor approval status to 'pending'
                update_user_meta($user_id, 'doctor_approval_status', 'pending');

                $response['register_status'] = 'pending_approval';
                $response['message'] = 'ثبت نام با موفقیت انجام شد. حساب کاربری شما پس از تایید قابل دسترسی می‌باشد.';
            } elseif ($user_role === 'patient') {
                $user->set_role('patient');

                // Update user meta
                update_user_meta($user_id, 'first_name', $user_first_name);
                update_user_meta($user_id, 'last_name', $user_last_name);

                // Success case for patients
                $response['register_status'] = 'success';
                $response['redirect_url'] = home_url();
                $response['message'] = 'ثبت نام با موفقیت انجام شد';

                // Set authentication cookies to keep the patient logged in
                wp_set_auth_cookie($user_id);
            } else {
                // For other roles (if any), handle accordingly
                $response['register_status'] = 'error';
                $response['message'] = 'Invalid user role.';
            }
        }

        // Send JSON response
        wp_send_json($response);
    }
}

add_action('wp_ajax_handle_custom_registration_form', 'handle_custom_registration_form');
add_action('wp_ajax_nopriv_handle_custom_registration_form', 'handle_custom_registration_form');




// Function to check doctor approval status
function check_doctor_approval()
{
    $user_role = sanitize_text_field($_POST['user_role']);
    $user_email = sanitize_email($_POST['user_email']);
    $user_password = sanitize_text_field($_POST['user_password']); // Include user password
    $approval_status = 'approved'; // Default approval status for non-doctor users

    // Check if the user exists in the database
    $user = get_user_by('email', $user_email);

    if (!$user) {
        // User does not exist, return an error response
        wp_send_json(array('approval_status' => 'error', 'message' => 'User does not exist.'));
    }

    // Check if the user is a doctor
    if ($user_role === 'doctor' && in_array('doctor', $user->roles)) {
        // User is a doctor, check the approval status
        $approval_status = get_user_meta($user->ID, 'doctor_approval_status', true);

        if ($approval_status === 'pending') {
            // Return a response indicating pending approval
            wp_send_json(array('approval_status' => 'pending'));
        }
    }

    // Return the approval status as JSON
    wp_send_json(array('approval_status' => $approval_status));
}

add_action('wp_ajax_check_doctor_approval', 'check_doctor_approval');
add_action('wp_ajax_nopriv_check_doctor_approval', 'check_doctor_approval');

// Function to handle custom login
function handle_custom_login()
{
    if (isset($_POST['login'])) {
        // Get user role, email, and password from the form
        $user_role = sanitize_text_field($_POST['user_role']);
        $user_email = sanitize_email($_POST['user_email']);
        $user_password = sanitize_text_field($_POST['user_password']);

        // Check if the user exists in the database
        $user = get_user_by('email', $user_email);

        if (!$user || !in_array($user_role, $user->roles)) {
            // User does not exist, display an error message
            wp_send_json(array('login_status' => 'error', 'message' => 'کاربری یافت نشد.'));
        }

        // Check if the user is a doctor
        if ($user_role === 'doctor' && in_array('doctor', $user->roles)) {
            // User is a doctor, check the approval status
            $approval_status = get_user_meta($user->ID, 'doctor_approval_status', true);

            if ($approval_status === 'pending') {
                // Return a response indicating pending approval
                wp_send_json(array('login_status' => 'pending', 'message' => 'Your doctor account is pending approval. You cannot log in until your request is approved.'));
            }
        }

        // Proceed with the login
        $creds = array(
            'user_login' => $user_email,
            'user_password' => $user_password,
            'remember' => true
        );

        $user = wp_signon($creds, false);

        if (!is_wp_error($user)) {
            // Success case
            wp_send_json(['login_status' => 'success', 'redirect_url' => home_url(), 'message' => 'Login successful.']);
        } else {
            // Error case
            wp_send_json(['login_status' => 'error', 'message' => 'Login failed. Please check your credentials.']);
        }
    }
}

add_action('wp_ajax_handle_custom_login', 'handle_custom_login');
add_action('wp_ajax_nopriv_handle_custom_login', 'handle_custom_login');
