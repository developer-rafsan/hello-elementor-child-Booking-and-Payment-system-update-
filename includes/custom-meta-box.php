<?php

/**
 * ===========================================================================================
 * Villa Booking System - custom meta box for booking system 
 * ===========================================================================================
 */





// =========================================================
// Meta Box Register
// =========================================================
function villa_booking_add_meta_box()
{
    add_meta_box(
        'booking_actions',
        'Create Payment Link',
        'villa_booking_actions_callback',
        'villa-bookings',
        'side'
    );
}



// =========================================================
// Booking Meta Box Content
// =========================================================
function villa_booking_actions_callback($post)
{
    // get booking meta info
    $metafields = [
        'customer_name'     => 'N/A',
        'customer_email'    => '',
        'customer_phone_no' => '',
        'no_of_guests'      => 0,
        'check_incheck_out' => '',
        'nights_to_stay'    => 0,
        'total_price'       => 0,
        '_received_payment' => 0,
        '_order_id'         => '',
    ];

    $data = [];

    foreach ($metafields as $key => $default) {

        $data[$key] = villa_get_meta(
            $post->ID,
            $key,
            $default
        );
    }

    // total and received amount get
    $total_price = (float) ($data['total_price'] ?? 0);
    $received    = (float) ($data['_received_payment'] ?? 0);

    // remaining amount
    $data['remaining'] = max(0, $total_price - $received);

    // this is booking id call post id
    $post_id = $post->ID;

    // include template
    include get_stylesheet_directory() . '/templates/booking-info.php';
    include get_stylesheet_directory() . '/templates/pay-link-create.php';
}
