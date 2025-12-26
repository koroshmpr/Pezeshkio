<?php
function custom_menu_icons() {
    global $menu;

    // Define an array that maps menu slugs to their respective icons
    $custom_icons = array(
        'woocommerce' => 'url-to-your-woocommerce-icon.svg',
        // Add more menu items and their icons as needed
    );

    foreach ($menu as $key => $item) {
        $menu_slug = $item[2];

        if (isset($custom_icons[$menu_slug])) {
            // Inject the custom icon HTML before the menu item
            $menu[$key][0] = '<img src="' . esc_url($custom_icons[$menu_slug]) . '" alt="" />' . $menu[$key][0];
        }
    }
}

add_action('admin_menu', 'custom_menu_icons');