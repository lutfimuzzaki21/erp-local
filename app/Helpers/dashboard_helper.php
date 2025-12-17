<?php
if (!function_exists('format_currency_short')) {
    /**
     * Format currency with K/M suffix
     */
    function format_currency_short($amount)
    {
        if ($amount >= 1000000) {
            return 'Rp ' . number_format($amount / 1000000, 1) . 'M';
        } else if ($amount >= 1000) {
            return 'Rp ' . number_format($amount / 1000, 0) . 'K';
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('get_percentage_change')) {
    /**
     * Calculate percentage change between two values
     */
    function get_percentage_change($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
}

if (!function_exists('get_trend_icon')) {
    /**
     * Get trend icon based on percentage change
     */
    function get_trend_icon($percentage)
    {
        if ($percentage > 0) {
            return '<i class="bi bi-arrow-up text-success"></i>';
        } else if ($percentage < 0) {
            return '<i class="bi bi-arrow-down text-danger"></i>';
        }
        return '<i class="bi bi-dash text-muted"></i>';
    }
}

if (!function_exists('get_stock_status_class')) {
    /**
     * Get CSS class based on stock level
     */
    function get_stock_status_class($stock, $min_stock = 10)
    {
        if ($stock == 0) {
            return 'danger';
        } else if ($stock <= $min_stock) {
            return 'warning';
        }
        return 'success';
    }
}

if (!function_exists('format_time_ago')) {
    /**
     * Format time ago in Indonesian
     */
    function format_time_ago($datetime)
    {
        $time = time() - strtotime($datetime);

        if ($time < 60) {
            return 'baru saja';
        } else if ($time < 3600) {
            $minutes = floor($time / 60);
            return $minutes . ' menit lalu';
        } else if ($time < 86400) {
            $hours = floor($time / 3600);
            return $hours . ' jam lalu';
        } else if ($time < 2592000) {
            $days = floor($time / 86400);
            return $days . ' hari lalu';
        } else {
            return date('d/m/Y', strtotime($datetime));
        }
    }
}

if (!function_exists('get_activity_icon')) {
    /**
     * Get activity icon based on action type
     */
    function get_activity_icon($action)
    {
        $icons = [
            'add' => 'bi-plus-circle text-success',
            'tambah' => 'bi-plus-circle text-success',
            'create' => 'bi-plus-circle text-success',
            'update' => 'bi-pencil-square text-warning',
            'edit' => 'bi-pencil-square text-warning',
            'ubah' => 'bi-pencil-square text-warning',
            'delete' => 'bi-trash text-danger',
            'hapus' => 'bi-trash text-danger',
            'restore' => 'bi-arrow-counterclockwise text-info',
            'pulih' => 'bi-arrow-counterclockwise text-info'
        ];

        $action_lower = strtolower($action);
        foreach ($icons as $key => $icon) {
            if (strpos($action_lower, $key) !== false) {
                return $icon;
            }
        }
        
        return 'bi-activity text-primary';
    }
}

if (!function_exists('generate_chart_colors')) {
    /**
     * Generate array of colors for charts
     */
    function generate_chart_colors($count = 10)
    {
        $colors = [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
            '#FF9F40', '#C9CBCF', '#FF6384', '#4BC0C0', '#FF6384',
            '#36A2EB', '#FFCE56', '#FF9F40', '#9966FF', '#C9CBCF'
        ];
        
        return array_slice($colors, 0, $count);
    }
}
