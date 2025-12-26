<?php
function add_to_cart_ajax()
{

    if (isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $added_to_cart = WC()->cart->add_to_cart($product_id);

        if ($added_to_cart) {
            $cart_count = WC()->cart->get_cart_contents_count();
            $response = array(
                'status' => 'success',
                'cart_number' => $cart_count
            );
            echo json_encode($response);
        } else {
            $response = array(
                'status' => 'error'
            );
            echo json_encode($response);
        }
    }

    die();
}

add_action('wp_ajax_add_to_cart', 'add_to_cart_ajax');
add_action('wp_ajax_nopriv_add_to_cart', 'add_to_cart_ajax');