<?php
function wc_ps_find_product_slider()
{
    global $wpdb;
    $table = $wpdb->prefix . 'wc_product_slider';
    $stmt = $wpdb->get_results("SELECT * FROM {$table} ORDER BY id DESC");
    if ($stmt) {
        return $stmt;
    }
    return false;
}



