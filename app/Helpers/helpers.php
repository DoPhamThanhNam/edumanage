<?php

if (!function_exists('sortLink')) {
    function sortLink($field, $label)
    {
        $sortBy = request('sort_by');
        $sortOrder = request('sort_order', 'asc');
        $newOrder = ($sortBy == $field && $sortOrder == 'asc') ? 'desc' : 'asc';
        $icon = '';
        if ($sortBy == $field) {
            $icon = $sortOrder == 'asc' ? '<i class="bi bi-arrow-up"></i>' : '<i class="bi bi-arrow-down"></i>';
        }
        $params = array_merge(request()->query(), ['sort_by' => $field, 'sort_order' => $newOrder]);
        return '<a href="' . request()->url() . '?' . http_build_query($params) . '" class="text-decoration-none text-muted">' . $label . ' ' . $icon . '</a>';
    }
}
