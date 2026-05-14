<?php
/**
 * =========================================================
 * Villa Booking System - Hooks Loader
 * =========================================================
 */


// =========================================================
// Admin Columns (Custom Post Type)
// =========================================================
add_filter(
    'manage_villa-bookings_posts_columns',
    'villa_booking_custom_columns'
);

add_action(
    'manage_villa-bookings_posts_custom_column',
    'villa_booking_custom_column_content',
    10,
    2
);


// =========================================================
// Meta Box (Booking Details)
// =========================================================
add_action(
    'add_meta_boxes',
    'villa_booking_add_meta_box'
);


// =========================================================
// Create Booking Payment Link
// =========================================================
add_action(
    'wp_ajax_villa_send_payment_link',
    'villa_send_payment_link_callback'
);


// =========================================================
// WooCommerce Payment Status Hooks
// =========================================================
add_action(
    'woocommerce_order_status_processing',
    'villa_booking_payment_complete'
);

add_action(
    'woocommerce_order_status_completed',
    'villa_booking_payment_complete'
);