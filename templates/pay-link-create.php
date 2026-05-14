<?php
if (!defined('ABSPATH')) exit;



/**
 * ===========================================================================================
 * Villa Booking System - Payment link create for booking
 * ===========================================================================================
 */
?>

<!-- Check the remaining balance. if has the remaining balance to form a show in the meta box -->
<?php if ($data['remaining'] > 0): ?>

    <div id="villa-payment-link-form">

        <!-- for security -->
        <?php wp_nonce_field(
            'villa_send_payment_link_action',
            'villa_payment_nonce'
        ); ?>

        <!-- order id -->
        <input type="hidden"
            name="booking_id"
            value="<?php echo esc_attr($post_id); ?>">

        <!-- payment type -->
        <div style="margin-bottom:15px;">

            <strong>Payment Type</strong>

            <p>
                <label>
                    <input type="radio"
                        name="payment_type"
                        value="full"
                        checked>

                    Full Payment
                </label>
            </p>

            <p>
                <label>
                    <input type="radio"
                        name="payment_type"
                        value="partial">

                    Partial Payment
                </label>
            </p>

        </div>

        <!-- An input box for the amount to create the payment link  -->
        <div style="margin-bottom:15px;">

            <label>
                <strong>Payment Amount ($)</strong>
            </label>

            <input type="number"
                id="custom_amount"
                name="custom_amount"
                step="0.01"
                min="1"
                value="<?php echo esc_attr($data['remaining']); ?>"
                data-total="<?php echo esc_attr($data['remaining']); ?>"
                style="width:100%; margin-top:8px;"
                readonly>

        </div>

        <button type="button"
            id="villa-send-payment-link-btn"
            class="button button-primary"
            style="width:100%;">

            Send Payment Link

        </button>

        <div id="villa-payment-response" style="margin-top:10px;"></div>

    </div>

<?php else: ?>

    <div style="background:#d4edda; color:#155724; padding:10px; border-radius:5px; text-align:center; font-weight:bold;">
        Booking Fully Paid
    </div>

<?php endif; ?>
