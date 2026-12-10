<?php
/**
 * Plugin Name: Reviewed Information Shortcode
 * Description: Displays the bundled plain-text information in the bob_info shortcode.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) { exit; }
function bob_reviewed_info_shortcode() {
    $raw = file_get_contents(__DIR__ . '/content.json');
    $items = json_decode($raw, true);
    if (!is_array($items)) { return ''; }
    $html = '<div class="bob-reviewed-info">';
    foreach ($items as $item) {
        $html .= '<h2>' . esc_html($item['heading']) . '</h2>';
        foreach ($item['paragraphs'] as $text) {
            $html .= '<p>' . esc_html($text) . '</p>';
        }
    }
    return $html . '</div>';
}
add_shortcode('bob_info', 'bob_reviewed_info_shortcode');
