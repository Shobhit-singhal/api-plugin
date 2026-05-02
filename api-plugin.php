<?php
/**
 * Plugin Name: Product API Plugin
 */

function load_tailwind() {
    echo '<script src="https://cdn.tailwindcss.com"></script>';
}
add_action('wp_head', 'load_tailwind');

function get_products() {

    $selected_category = isset($_GET['category']) ? $_GET['category'] : '';

    $response = wp_remote_get("https://dummyjson.com/products");
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    $products = $data['products'];

    $res = "<div class='max-w-5xl mx-auto p-4'>";

    $res .= "
    <form method='GET' class='mb-6 flex items-center gap-2'>
        <select name='category' class='border p-2 rounded'>
            <option value=''>All Categories</option>
            <option value='beauty' " . ($selected_category == 'beauty' ? 'selected' : '') . ">Beauty</option>
            <option value='fragrances' " . ($selected_category == 'fragrances' ? 'selected' : '') . ">Fragrances</option>
            <option value='furniture' " . ($selected_category == 'furniture' ? 'selected' : '') . ">Furniture</option>
            <option value='groceries' " . ($selected_category == 'groceries' ? 'selected' : '') . ">Groceries</option>
        </select>

        <button type='submit' class='px-4 py-2 bg-blue-500 text-white rounded'>
            Filter
        </button>
    </form>
    ";

    $res .= "<div class='space-y-4'>";

    foreach ($products as $product) {

        if (!empty($selected_category) && $product['category'] !== $selected_category) {
            continue;
        }

        $res .= "
        <div class='flex gap-6 p-4 border rounded-lg shadow-sm hover:shadow-md transition bg-white'>

            <!-- IMAGE -->
            <div class='w-32 flex-shrink-0'>
                <img class='w-full h-32 object-contain' src='{$product['thumbnail']}' />
            </div>

            <!-- DETAILS -->
            <div class='flex-1'>
                <h2 class='text-lg font-semibold text-blue-600 hover:underline cursor-pointer'>
                    {$product['title']}
                </h2>

                <p class='text-sm text-gray-600 mt-1'>
                    {$product['description']}
                </p>

                <p class='text-xs text-gray-500 mt-2'>
                    Category: {$product['category']}
                </p>

                <!-- View Details -->
                <details class='mt-2'>
                    <summary class='text-blue-500 cursor-pointer text-sm'>
                        View Details
                    </summary>
                    <p class='text-sm text-gray-600 mt-1'>
                        Full product info available here.
                    </p>
                </details>
            </div>

            <!-- PRICE -->
            <div class='text-right flex flex-col justify-center'>
                <p class='text-xl font-bold text-gray-800'>
                    $ {$product['price']}
                </p>

                <p class='text-green-600 text-sm mt-1'>
                    Special Offer
                </p>
            </div>

        </div>
        ";
    }

    $res .= "</div>"; 
    $res .= "</div>"; 

    return $res;
}

add_shortcode('products', 'get_products');