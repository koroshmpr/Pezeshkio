<?php
// helper function to find a menu item in an array of items
function wpd_get_menu_item($field, $object_id, $items)
{
    foreach ($items as $item) {
        if ($item->$field == $object_id) {
            return $item;
        }
    }

    return false;
}

function add_content_to_menu_items($items, $args) {
    if ($args->theme_location === 'mobileMenuLocation') {
        foreach ($items as $item) {
            // You can customize the content you want to echo here
            $custom_content = get_field('menu_icon', $item->ID);

            // Modify the item's title to include the custom content inside the <span>
            $item->title = '<span class="text-2xl">' . $custom_content . '</span>' . $item->title;
        }
    }
    return $items;
}
add_filter('wp_nav_menu_objects', 'add_content_to_menu_items', 10, 2);
