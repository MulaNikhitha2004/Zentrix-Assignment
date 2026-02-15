<?php

/**
 * Additional helper functions for the application
 */

if (!function_exists('formatDate')) {
    /**
     * Format a date string
     *
     * @param string $date
     * @param string $format
     * @return string
     */
    function formatDate($date, $format = 'Y-m-d') {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (!function_exists('getStatusBadge')) {
    /**
     * Get a status badge HTML
     *
     * @param string $status
     * @return string
     */
    function getStatusBadge($status) {
        $colors = [
            'active' => 'success',
            'inactive' => 'danger',
            'pending' => 'warning',
        ];
        
        $color = $colors[$status] ?? 'secondary';
        return "<span class='badge badge-{$color}'>{$status}</span>";
    }
}