<?php

function child_styles() {
	wp_enqueue_style( 'my-child-theme-style', get_stylesheet_directory_uri() . '/style.css', array( 'vamtam-front-all' ), false, 'all' );
}
add_action( 'wp_enqueue_scripts', 'child_styles', 11 );

add_filter( 'body_class', function( $classes ) {
    $classes[] = 'no-jolie-cursor';
    return $classes;
} );

function show_featured_products_first( $query ) {
    if ( ! is_admin() && $query->is_main_query() && is_shop() ) {
        $tax_query = array(
            'relation' => 'OR',
            array(
                'taxonomy' => 'product_visibility',
                'field'    => 'name',
                'terms'    => array( 'featured' ),
                'operator' => 'IN',
            ),
            array(
                'taxonomy' => 'product_visibility',
                'field'    => 'name',
                'terms'    => array( 'featured' ),
                'operator' => 'NOT IN',
            ),
        );
        $query->set( 'tax_query', $tax_query );
        $query->set( 'orderby', array(
            'date'  => 'DESC',
        ) );
    }
}
add_action( 'pre_get_posts', 'show_featured_products_first' );

add_action( 'woocommerce_after_shop_loop_item_title', 'show_custom_attributes_in_loop', 9 );

function show_custom_attributes_in_loop() {
    global $product;

    $attributes = $product->get_attributes();

    if ( ! empty( $attributes ) ) {
        foreach ( $attributes as $attribute ) {
            if ( $attribute->is_taxonomy() ) {
                continue;
            }

            $name = wc_attribute_label( $attribute->get_name() );

            echo '<div class="product-attribute">' . esc_html( $name ) . '</div>';
        }
    }
}

// ✅ Single top bar below the header with rotating text
function jolie_custom_top_bar() {
    ?>
    <div class="jolie-top-bar">
        <div class="rotating-text">
            <span class="rotating-message">Because You Deserve More - Free shipping Over ₹999</span>
            <span class="rotating-message hidden">Bonded By Love, Crafted With Care</span>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const messages = document.querySelectorAll('.rotating-message');
            let index = 0;

            setInterval(() => {
                messages[index].classList.add('hidden');
                index = (index + 1) % messages.length;
                messages[index].classList.remove('hidden');
            }, 4000);
        });
    </script>
    <?php
}
add_action('wp_body_open', 'jolie_custom_top_bar');


// Hide all other shipping methods if free shipping is available
add_filter( 'woocommerce_package_rates', 'hide_flat_rate_when_free_shipping_available', 100 );
function hide_flat_rate_when_free_shipping_available( $rates ) {
    $free = array();
    foreach ( $rates as $rate_id => $rate ) {
        if ( 'free_shipping' === $rate->method_id ) {
            $free[ $rate_id ] = $rate;
            break;
        }
    }
    return ! empty( $free ) ? $free : $rates;
}

// Automatically select free shipping if available
add_filter( 'woocommerce_shipping_chosen_method', 'choose_free_shipping_if_available', 10, 3 );
function choose_free_shipping_if_available( $method, $available_methods, $package ) {
    foreach ( $available_methods as $available_method ) {
        if ( 'free_shipping' === $available_method->method_id ) {
            return $available_method->id;
        }
    }
    return $method;
}


function search_only_products( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $query->set( 'post_type', 'product' );
    }
}
add_action( 'pre_get_posts', 'search_only_products' );


