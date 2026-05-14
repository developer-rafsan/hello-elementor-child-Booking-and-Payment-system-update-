<?php
if (!defined('ABSPATH')) exit;

/**
 * ===========================================================================================
 * Villa Booking System - Advanced Email Template
 * ===========================================================================================
 */

$subject = 'Booking Payment Request - Villa Booking #' . $booking_id;

$headers = [
    'Content-Type: text/html; charset=UTF-8',
];

// Message Content
$message = '
<!DOCTYPE html>
<html>
<head>
    <style>
        .email-container { 
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; 
            background-color: #f4f7f6; 
            padding: 40px 20px; 
            color: #333; 
        }
        .email-content { 
            max-width: 600px; 
            margin: 0 auto; 
            background: #ffffff; 
            border-radius: 8px; 
            overflow: hidden; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
        }
        .header { 
            background: #0073aa; 
            padding: 30px; 
            text-align: center; 
            color: #ffffff; 
        }
        .header h1 { 
            margin: 0; 
            font-size: 24px; 
            color: #ffffff;
        }
        .body { 
            padding: 40px; 
        }
        .body h2 { 
            color: #0073aa; 
            margin-top: 0; 
            font-size: 20px;
        }
        .info-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0; 
        }
        .info-table td { 
            padding: 12px 0; 
            border-bottom: 1px solid #eee; 
            font-size: 14px;
        }
        .info-table td.label { 
            font-weight: bold; 
            width: 40%; 
            color: #666; 
        }
        .info-table td.value { 
            text-align: right; 
            font-weight: 600; 
            color: #333;
        }
        .payment-box { 
            background: #f9f9f9; 
            padding: 25px; 
            border-radius: 8px; 
            text-align: center; 
            margin-top: 30px; 
            border: 1px solid #eee;
        }
        .payment-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        .payment-amount { 
            font-size: 36px; 
            font-weight: bold; 
            color: #0073aa; 
            margin: 10px 0; 
        }
        .balance-info {
            font-size: 13px;
            color: #888;
            margin-bottom: 20px;
        }
        .button { 
            display: inline-block; 
            background: #0073aa; 
            color: #ffffff !important; 
            text-decoration: none; 
            padding: 15px 35px; 
            border-radius: 5px; 
            font-weight: bold; 
            font-size: 16px;
        }
        .footer { 
            padding: 20px; 
            text-align: center; 
            font-size: 12px; 
            color: #999; 
            background: #f4f7f6; 
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-content">
            <div class="header">
                <h1>Villa Booking</h1>
            </div>
            <div class="body">
                <h2>Hello ' . esc_html($customer_name) . ',</h2>
                <p style="line-height:1.6; color:#555;">
                    Please complete your payment to confirm your booking. Below are your booking details for reference:
                </p>
                
                <table class="info-table">
                    <tr>
                        <td class="label">Booking ID</td>
                        <td class="value">#' . esc_html($booking_id) . '</td>
                    </tr>
                    <tr>
                        <td class="label">Check-in / Out</td>
                        <td class="value">' . esc_html($check_in_out) . '</td>
                    </tr>
                    <tr>
                        <td class="label">Guests</td>
                        <td class="value">' . esc_html($no_of_guests) . '</td>
                    </tr>
                    <tr>
                        <td class="label">Total Price</td>
                        <td class="value">$' . number_format($total_price, 2) . '</td>
                    </tr>
                    <tr>
                        <td class="label">Received Payment</td>
                        <td class="value">$' . number_format($received_payment, 2) . '</td>
                    </tr>
                </table>

                <div class="payment-box">
                    <div class="payment-label">Amount to Pay</div>
                    <div class="payment-amount">$' . number_format($payable_amount, 2) . '</div>
                    <div class="balance-info">
                        Remaining Balance after this payment: <strong>$' . number_format($remaining_balance_after, 2) . '</strong>
                    </div>
                    <a href="' . esc_url($payment_link) . '" class="button">Complete Payment</a>
                </div>
                
                <p style="margin-top:30px; font-size:13px; color:#888; text-align:center;">
                    If you have any questions, please feel free to contact us.
                </p>
            </div>
            <div class="footer">
                &copy; ' . date('Y') . ' Sarahela Villa. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>
';

// Footer inclusion removed as it is now part of the $message string above.
