<?php
// Prevent redefinition of the function
if (!function_exists('formatTimeAgo')) {
    function formatTimeAgo($timestamp) {
        $current_time = time(); // Current time in UTC
        $order_time = strtotime($timestamp); // Convert database timestamp to Unix timestamp
        $diff = $current_time - $order_time; // Time difference in seconds

        if ($diff < 60) {
            return "Just now";
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . " minute" . ($minutes > 1 ? "s" : "") . " ago";
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
        } else {
            $days = floor($diff / 86400);
            return $days . " day" . ($days > 1 ? "s" : "") . " ago";
        }
    }
}
?>