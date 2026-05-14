<?php
/**
 * ===========================================================================================
 * Villa Booking System - Safe Meta Getter
 * ===========================================================================================
 */


function villa_get_meta($post_id, $key, $default = '')
{
    $value = get_post_meta($post_id, $key, true);

    if ($value === '' || $value === null) {
        return $default;
    }

    return is_string($value) ? sanitize_text_field($value) : $value;
}