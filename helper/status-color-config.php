<?php
/**
 * ===========================================================================================
 * Villa Booking System - Status Config Color
 * ===========================================================================================
 */

function villa_booking_status_map()
{
    return [
        'pending' => [
            'label' => 'Pending',
            'color' => '#999',
        ],
        'awaiting_payment' => [
            'label' => 'Awaiting Payment',
            'color' => '#f39c12',
        ],
        'partial_paid' => [
            'label' => 'Partial Paid',
            'color' => '#3498db',
        ],
        'paid' => [
            'label' => 'Paid',
            'color' => '#27ae60',
        ],
        'confirmed' => [
            'label' => 'Confirmed',
            'color' => '#2ecc71',
        ],
        'cancelled' => [
            'label' => 'Cancelled',
            'color' => '#e74c3c',
        ],
    ];
}