<?php
if (!defined('ABSPATH')) exit;



/**
 * ===========================================================================================
 * Villa Booking System - Meta box Bookimg Information
 * ===========================================================================================
 */


?>

<div style="margin-bottom:20px;">

    <p><strong>Order ID:</strong>
        <?php echo esc_html($data['_order_id'] ?? 'Not Created'); ?>
    </p>

    <p><strong>Customer:</strong>
        <?php echo esc_html($data['customer_name'] ?? 'N/A'); ?>
    </p>

    <p><strong>Email:</strong>
        <?php echo esc_html($data['customer_email'] ?? 'N/A'); ?>
    </p>

    <p><strong>Phone:</strong>
        <?php echo esc_html($data['customer_phone_no'] ?? 'N/A'); ?>
    </p>

    <p><strong>Guests:</strong>
        <?php echo esc_html($data['no_of_guests'] ?? 0); ?>
    </p>

    <p><strong>Check In/Out:</strong>
        <?php echo esc_html($data['check_incheck_out'] ?? 'N/A'); ?>
    </p>

    <p><strong>Nights:</strong>
        <?php echo esc_html($data['nights_to_stay'] ?? 0); ?>
    </p>

    <hr>

    <p><strong>Total Price:</strong>
        $<?php echo esc_html($data['total_price'] ?? 0); ?>
    </p>

    <p><strong>Received:</strong>
        <span style="color:green;">
            $<?php echo esc_html($data['_received_payment'] ?? 0); ?>
        </span>
    </p>

    <p><strong>Remaining:</strong>
        <span style="color:red;">
            $<?php echo esc_html($data['remaining'] ?? 0); ?>
        </span>
    </p>

</div>