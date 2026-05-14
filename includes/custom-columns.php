<?php

/**
 * =========================================================
 * Villa Booking System - Custom Post Columns
 * =========================================================
 */


//  =========================================================
//  Column Register
//  =========================================================
function villa_booking_custom_columns($columns)
{
    $new_columns = [];

    foreach ($columns as $key => $label) {

        $new_columns[$key] = $label;

        if ($key === 'title') {
            $new_columns['booking_status'] = __('Status', 'villa-booking');
            $new_columns['total_price']    = __('Total Price', 'villa-booking');
            $new_columns['received_price'] = __('Received Price', 'villa-booking');
            $new_columns['order_id']       = __('Order ID', 'villa-booking');
        }
    }

    return $new_columns;
}


//  =========================================================
//  Column Content Render
//  =========================================================
function villa_booking_custom_column_content($column, $post_id)
{


    // Booking Status
    if ($column === 'booking_status') {

        $status = villa_get_meta($post_id, '_booking_status', 'pending');
        $map    = villa_booking_status_map();

        $data = $map[$status] ?? [
            'label' => ucfirst(str_replace('_', ' ', $status)),
            'color' => '#999',
        ];

        echo '<span class="villa-status" style="
            background:' . esc_attr($data['color']) . ';
            padding:3px 10px;
            border-radius:30px;
            color:#fff;
            font-size:12px;
            display:inline-block;
            text-transform:capitalize;
        ">
            ' . esc_html($data['label']) . '
        </span>';
    }


    // Total Price
    if ($column === 'total_price') {

        $price = villa_get_meta($post_id, 'total_price', 0);

        echo '<strong>$' . esc_html($price) . '</strong>';
    }


    // Received Price
    if ($column === 'received_price') {

        $received = villa_get_meta($post_id, '_received_payment', 0);

        echo '<strong style="color:green;">$' . esc_html($received) . '</strong>';
    }


    // Order ID
    if ($column === 'order_id') {

        $order_id = villa_get_meta($post_id, '_order_id');

        echo $order_id ? '#' . esc_html($order_id) : '—';
    }
}
