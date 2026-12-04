<?php
/** Listing-type visibility and filtering in the Programs admin table. */
defined('ABSPATH') || exit;

function mnt_ec_admin_listing_type() {
    $value = isset($_GET['mnt_ec_listing_type']) ? wp_unslash($_GET['mnt_ec_listing_type']) : '';
    return is_string($value) && in_array($value, array('programs', 'industry'), true) ? $value : '';
}

add_action('restrict_manage_posts', function ($post_type, $which) {
    if ($post_type !== 'mnt-ec-programs' || $which !== 'top') { return; }
    ?>
    <label class="screen-reader-text" for="mnt-ec-listing-type">Listing type</label>
    <select name="mnt_ec_listing_type" id="mnt-ec-listing-type">
        <option value="">All listing types</option>
        <option value="programs" <?php selected(mnt_ec_admin_listing_type(), 'programs'); ?>>Programs (including Program)</option>
        <option value="industry" <?php selected(mnt_ec_admin_listing_type(), 'industry'); ?>>Industry</option>
    </select>
    <?php
}, 10, 2);

add_action('pre_get_posts', function ($query) {
    global $pagenow;
    if (!is_admin() || $pagenow !== 'edit.php' || !$query->is_main_query() || $query->get('post_type') !== 'mnt-ec-programs') { return; }
    $type = mnt_ec_admin_listing_type();
    if (!$type) { return; }
    $clause = array(
        'key' => 'wpse_listing_value',
        'value' => $type === 'programs' ? array('Programs', 'Program', 'programs', 'program') : array('Industry'),
        'compare' => 'IN',
    );
    $existing = $query->get('meta_query');
    $query->set('meta_query', $existing ? array('relation' => 'AND', $existing, $clause) : array($clause));
});

add_filter('manage_mnt-ec-programs_posts_columns', function ($columns) {
    $columns['mnt_ec_listing_type'] = 'Listing type';
    return $columns;
});

add_action('manage_mnt-ec-programs_posts_custom_column', function ($column, $post_id) {
    if ($column !== 'mnt_ec_listing_type') { return; }
    $value = get_post_meta($post_id, 'wpse_listing_value', true);
    echo is_scalar($value) && (string) $value !== '' ? esc_html($value) : '&mdash;';
}, 10, 2);
