<?php
/**
 * =========================================================
 * Villa Booking System - Action Loader 
 * =========================================================
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// =========================================================
// Create and send a WooCommerce payment link for a booking.
// =========================================================
function villa_send_payment_link_callback() {
	// Security & Authorization
	if ( ! isset( $_POST['villa_payment_nonce'] ) || ! wp_verify_nonce( $_POST['villa_payment_nonce'], 'villa_send_payment_link_action' ) ) {
		wp_send_json_error( __( 'Security check failed. Please refresh and try again.', 'villa-booking' ) );
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( __( 'Unauthorized access.', 'villa-booking' ) );
	}

	// Data Sanitization
	$booking_id     = isset( $_POST['booking_id'] ) ? absint( $_POST['booking_id'] ) : 0;
	$payment_type   = isset( $_POST['payment_type'] ) ? sanitize_text_field( $_POST['payment_type'] ) : 'full';
	$booking_amount = isset( $_POST['booking_amount'] ) ? floatval( $_POST['booking_amount'] ) : 0;

	if ( ! $booking_id ) {
		wp_send_json_error( __( 'Invalid Booking ID.', 'villa-booking' ) );
	}

	// Fetch Booking Data
	$customer_name    = villa_get_meta( $booking_id, 'customer_name', 'N/A' );
	$customer_email   = villa_get_meta( $booking_id, 'customer_email', '' );
	$total_price      = (float) villa_get_meta( $booking_id, 'total_price', 0 );
	$received_payment = (float) villa_get_meta( $booking_id, '_received_payment', 0 );

	// Financial Calculations & Validation
	$remaining_balance = max( 0, $total_price - $received_payment );

	if ( $remaining_balance <= 0 ) {
		wp_send_json_error( __( 'This booking is already fully paid.', 'villa-booking' ) );
	}

	if ( 'full' === $payment_type ) {
		$booking_amount = $remaining_balance;
	}

	if ( $booking_amount <= 0 ) {
		wp_send_json_error( __( 'Invalid payment amount.', 'villa-booking' ) );
	}

	if ( $booking_amount > ( $remaining_balance + 0.01 ) ) { 
		wp_send_json_error( sprintf( __( 'Payment amount ($%s) exceeds remaining balance ($%s).', 'villa-booking' ), $booking_amount, $remaining_balance ) );
	}

	// Create WooCommerce Order
	try {
		$order = wc_create_order();

		// Add Fee Item
		$item = new WC_Order_Item_Fee();
		$item->set_name( sprintf( __( 'Villa Booking Payment #%d', 'villa-booking' ), $booking_id ) );
		$item->set_amount( $booking_amount );
		$item->set_total( $booking_amount );
		$order->add_item( $item );

		// Billing Info
		$order->set_billing_first_name( $customer_name );
		$order->set_billing_email( $customer_email );

		// Metadata Integration
		$order->update_meta_data( '_villa_booking_id', $booking_id );
		$order->update_meta_data( '_villa_payment_type', $payment_type );
		$order->update_meta_data( '_villa_payment_amount', $booking_amount );

		$order->calculate_totals();
		$order->save();

		// Link Order to Booking
		update_post_meta( $booking_id, '_last_order_id', $order->get_id() );
		update_post_meta( $booking_id, '_order_id', $order->get_id() );
		update_post_meta( $booking_id, '_booking_status', 'awaiting_payment' );

		// Finalize & Notify
		$payment_url = $order->get_checkout_payment_url();
		
		// Validate Customer Email
		if ( ! is_email( $customer_email ) ) {
			wp_send_json_error( __( 'Invalid or missing customer email address. Please update the booking.', 'villa-booking' ) );
		}

		// Variables for email template
		$no_of_guests            = villa_get_meta( $booking_id, 'no_of_guests', 0 );
		$check_in_out            = villa_get_meta( $booking_id, 'check_incheck_out', '' );
		$payable_amount          = $booking_amount;
		$remaining_balance_after = max( 0, $remaining_balance - $booking_amount );
		$payment_link            = $payment_url;

		// Include the template logic
		include get_stylesheet_directory() . '/templates/email.php';

		// Send Email and handle errors
		$mail_sent = wp_mail( $customer_email, $subject, $message, $headers );

		if ( $mail_sent ) {
			wp_send_json_success( __( 'Payment link successfully created and sent to customer.', 'villa-booking' ) );
		} else {			
			wp_send_json_error( __( 'Order created, but the email failed to send. Please check your server SMTP settings or contact support.', 'villa-booking' ) );
		}

	} catch ( Exception $e ) {
		wp_send_json_error( __( 'Failed to create order: ', 'villa-booking' ) . $e->getMessage() );
	}
}



// =========================================================
// Handle successful payment completion.
// =========================================================
function villa_booking_payment_complete( $order_id ) {
	$order = wc_get_order( $order_id );

	if ( ! $order ) {
		return;
	}

	// Retrieve Linked Booking
	$booking_id = $order->get_meta( '_villa_booking_id' );
	if ( ! $booking_id ) {
		return;
	}

	// Idempotency Check (Prevent duplicate processing)
	if ( $order->get_meta( '_villa_payment_processed' ) ) {
		return;
	}

	// Process Financials
	$payment_amount    = floatval( $order->get_meta( '_villa_payment_amount' ) );
	$previous_received = floatval( villa_get_meta( $booking_id, '_received_payment', 0 ) );
	$total_price       = floatval( villa_get_meta( $booking_id, 'total_price', 0 ) );

	$new_received = $previous_received + $payment_amount;
	update_post_meta( $booking_id, '_received_payment', $new_received );

	// Update Villa Booking Status
	$new_status = ( $new_received >= ( $total_price - 0.01 ) ) ? 'paid' : 'partial_paid';
	update_post_meta( $booking_id, '_booking_status', $new_status );


	// Mark as Processed (Prevent recursion before status update)
	$order->update_meta_data( '_villa_payment_processed', 'yes' );
	$order->save();

	// 7. AUTO-COMPLETE: WooCommerce Order
	if ( $order->has_status( 'processing' ) ) {
		$order->update_status( 'completed', __( 'Payment received, booking and status updated.', 'villa-booking' ) );
	}
}
