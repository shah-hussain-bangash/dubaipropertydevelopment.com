<?php
// INACTIVE experiment; do not deploy without reviewing source availability.
// Phase 108: single-asset, administrator-only derivative preparation.
add_action('admin_notices', function () {
    if (!current_user_can('manage_options') || !isset($_GET['page']) ||
        !in_array($_GET['page'], array('snippets', 'edit-snippet'), true)) { return; }
    $key = 'dpd_phase108_hero_result';
    $result = get_transient($key);
    if ($result === false) {
        $result = 'Unable to prepare the separate hero copy.';
        set_transient($key, $result, DAY_IN_SECONDS);
        $id = 46497;
        $source = wp_get_original_image_path($id);
        $current = get_attached_file($id);
        $url = wp_get_attachment_url($id);
        if ($source && $current && $url &&
            basename($source) === 'dubai-waterfront-cinematic.png' &&
            basename($current) === 'dubai-waterfront-cinematic.avif' &&
            is_readable($source) && is_readable($current)) {
            $name = 'dubai-waterfront-cinematic-phase108.webp';
            $destination = trailingslashit(dirname($current)) . $name;
            if (!file_exists($destination)) {
                $editor = wp_get_image_editor($source, array('mime_type' => 'image/webp'));
                if (!is_wp_error($editor)) {
                    $size = $editor->get_size();
                    if ($size['width'] === 1774 && $size['height'] === 887) {
                        $quality = $editor->set_quality(76);
                        if (!is_wp_error($quality)) {
                            $saved = $editor->save($destination, 'image/webp');
                        }
                    }
                }
            }
            clearstatcache(true, $destination);
            if (is_readable($destination)) {
                $dimensions = wp_getimagesize($destination);
                $bytes = filesize($destination);
                $original_bytes = filesize($current);
                if ($dimensions && $dimensions[0] === 1774 && $dimensions[1] === 887 &&
                    $dimensions['mime'] === 'image/webp' && $bytes > 0 && $bytes < $original_bytes) {
                    $result = 'Verified derivative: ' . trailingslashit(dirname($url)) . $name .
                        ' | 1774 x 887 | ' . $bytes . ' bytes vs ' . $original_bytes . ' bytes.';
                } else {
                    $result = 'Derivative failed dimension, format or size validation; do not deploy.';
                }
            }
        }
        set_transient($key, $result, DAY_IN_SECONDS);
    }
    echo '<div class="notice notice-info"><p>' . esc_html($result) . '</p></div>';
});
