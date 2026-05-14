# Villa Booking System - Elementor Child Theme Integration

A professional and optimized booking payment system designed to bridge **Custom Villa Bookings**, **WooCommerce**, and **Crocoblock JetBooking**.

## 🚀 Overview

This system allows administrators to generate custom WooCommerce payment links for bookings. When a customer pays, the system automatically synchronizes the status across three layers:
1.  **Villa Booking Post**: Updates payment metadata and status (`paid`, `partial_paid`).
2.  **WooCommerce Order**: Automatically transitions from `processing` to `completed` (Confirmation).
3.  **Crocoblock JetBooking**: Synchronizes the booking status to `confirmed` in the JetBooking database.

---

## 🛠 Features

-   **Custom Payment Links**: Generate full or partial payment links directly from the booking admin page.
-   **Automated Status Sync**: Seamless integration with JetBooking's custom database tables.
-   **WC Auto-Confirmation**: Orders are automatically marked as `completed` upon successful payment, reducing manual work.
-   **Security First**: Uses WordPress nonces, capability checks, and robust data sanitization.
-   **Professional Codebase**: Optimized for performance and readability with detailed documentation.

---

## 📂 File Structure

-   `init/actions.php`: Core logic for AJAX handlers and payment completion.
-   `init/hook.php`: Registration of all WordPress and WooCommerce hooks.
-   `helper/`: Configuration files for statuses and meta-field helpers.
-   `includes/`: Custom columns and meta-box UI logic.
-   `templates/`: HTML templates for admin info and emails.

---

## 🔄 Workflow

1.  **Admin Action**: The admin opens a `villa-bookings` post and uses the "Create Payment Link" meta box.
2.  **Order Creation**: A WooCommerce order is created as a "Fee" with the specified amount and linked to the booking via metadata.
3.  **Customer Payment**: The customer receives an email (or link) and completes the payment on the WooCommerce checkout page.
4.  **Automatic Processing**:
    -   WooCommerce triggers the `payment_complete` hook.
    -   The system calculates the new "Received Payment" total.
    -   The `villa-bookings` status is updated.
    -   The **JetBooking** status is updated to `confirmed`.
    -   The **WooCommerce Order** status is updated to `completed`.

---

## 💻 Developer Notes

### Meta Fields Used:
-   `_villa_booking_id`: Linked booking ID on the WooCommerce order.
-   `_received_payment`: Total amount paid so far for the booking.
-   `_booking_status`: Current payment status (`pending`, `awaiting_payment`, `partial_paid`, `paid`).
-   `_jet_booking_id`: (Optional) Custom meta field to explicitly link to a JetBooking ID. If missing, it defaults to the Post ID.

### Hooks:
-   `wp_ajax_villa_send_payment_link`: Handles the link generation.
-   `woocommerce_order_status_processing`: Triggers the synchronization logic.

---

## 🔧 Setup & Customization

1.  **Installation**: Simply upload this child theme to your WordPress site.
2.  **JetBooking Sync**: Ensure Crocoblock JetBooking is active. If your JetBooking IDs differ from your Post IDs, store the JetBooking ID in the `_jet_booking_id` meta field.
3.  **Status Colors**: Modify `helper/status-color-config.php` to change status labels or colors.


![booking system](productimage.png)

---

**Developed with ❤️ for Sarah Ela**
