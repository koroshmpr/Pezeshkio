<?php

function get_user_ip_data()
{
    $ip = $_SERVER['REMOTE_ADDR'];
    $response = wp_remote_get("https://freeipapi.com/api/json/{$ip}");

    if (is_wp_error($response)) {
        return false;
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    return $data;
}


function check_user_country_and_video($post_id) {
    $ip_data = get_user_ip_data();

    if (!$ip_data) {
        error_log('Error fetching user country');
        return;
    }

    $user_country = $ip_data['countryCode'];
    $is_video_loaded = true; // Assuming the video is loaded. You might need to adjust this condition.

    // Fetching ACF fields
    $video_group = get_field('video', $post_id);
    if (!$video_group) {
        error_log('No video group found for post ID: ' . $post_id);
        return;
    }

    $aparat = $video_group['aparat'];
    $youtube = $video_group['youtube'];

    if ($is_video_loaded && $user_country === 'IR' && $aparat) {
        // Show Aparat video for users from Iran
        echo '<div class="rounded-lg overflow-hidden">' . $aparat . '</div>';
    } elseif ($is_video_loaded && $youtube) {
        // Show YouTube video for users not from Iran
        echo '<div class="rounded-lg overflow-hidden parent-div">' . $youtube . '</div>';
    } else {
        echo 'Conditions not met or video not available';
    }
}


