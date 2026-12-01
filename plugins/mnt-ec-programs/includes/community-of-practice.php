<?php
defined('ABSPATH') || exit;

function mnt_ec_register_community_taxonomy() {
    register_taxonomy('community-of-practice', array('mnt-ec-programs'), array(
        'labels' => array(
            'name' => 'Communities of Practice', 'singular_name' => 'Community of Practice',
            'menu_name' => 'Community of Practice', 'add_new_item' => 'Add Community of Practice',
            'edit_item' => 'Edit Community of Practice', 'parent_item' => 'Parent Community of Practice',
        ),
        'public' => true, 'hierarchical' => true, 'show_ui' => true,
        'show_admin_column' => true, 'show_in_rest' => true,
        'rewrite' => array('slug' => 'community-of-practice'),
    ));
    register_term_meta('community-of-practice', 'mnt_ec_community_color', array(
        'type' => 'string', 'single' => true, 'show_in_rest' => true,
        'sanitize_callback' => 'sanitize_hex_color',
        'auth_callback' => function () { return current_user_can('manage_categories'); },
    ));
}
add_action('init', 'mnt_ec_register_community_taxonomy');

function mnt_ec_community_color_input($color = '') {
    wp_nonce_field('mnt_ec_community_color', 'mnt_ec_community_color_nonce');
    echo '<input type="text" id="mnt-ec-community-color" name="mnt_ec_community_color" class="mnt-ec-color-picker" value="' . esc_attr($color) . '" placeholder="#E3E3E3">';
    echo '<p class="description">Choose the label background color. Leave blank for neutral gray; text contrast is automatic.</p>';
}
add_action('community-of-practice_add_form_fields', function () {
    echo '<div class="form-field"><label for="mnt-ec-community-color">Label color</label>';
    mnt_ec_community_color_input();
    echo '</div>';
});
add_action('community-of-practice_edit_form_fields', function ($term) {
    echo '<tr class="form-field"><th scope="row"><label for="mnt-ec-community-color">Label color</label></th><td>';
    mnt_ec_community_color_input(get_term_meta($term->term_id, 'mnt_ec_community_color', true));
    echo '</td></tr>';
});
function mnt_ec_save_community_color($term_id) {
    $nonce = isset($_POST['mnt_ec_community_color_nonce']) && is_string($_POST['mnt_ec_community_color_nonce']) ? wp_unslash($_POST['mnt_ec_community_color_nonce']) : '';
    $taxonomy = get_taxonomy('community-of-practice');
    if (!$taxonomy || !current_user_can($taxonomy->cap->manage_terms) || !wp_verify_nonce($nonce, 'mnt_ec_community_color')) { return; }
    if (!isset($_POST['mnt_ec_community_color']) || !is_string($_POST['mnt_ec_community_color'])) { return; }
    $value = trim(wp_unslash($_POST['mnt_ec_community_color']));
    if ($value === '') { delete_term_meta($term_id, 'mnt_ec_community_color'); return; }
    $color = sanitize_hex_color($value);
    if ($color) { update_term_meta($term_id, 'mnt_ec_community_color', $color); }
}
add_action('created_community-of-practice', 'mnt_ec_save_community_color');
add_action('edited_community-of-practice', 'mnt_ec_save_community_color');
add_action('admin_enqueue_scripts', function () {
    $screen = get_current_screen();
    if (!$screen || $screen->taxonomy !== 'community-of-practice') { return; }
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('mnt-ec-community-colors', plugins_url('../assets/js/community-colors.js', __FILE__), array('wp-color-picker'), '1.1.0', true);
});

/** Refresh routes once for both new activations and already-active SFTP updates. */
function mnt_ec_community_upgrade() {
    if (get_option('mnt_ec_community_schema') !== '1') {
        mnt_ec_register_community_taxonomy();
        flush_rewrite_rules(false);
        update_option('mnt_ec_community_schema', '1');
    }
}
add_action('admin_init', 'mnt_ec_community_upgrade');

function mnt_ec_program_filter_value($key) {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : '';
}

/** Shared by the map and list so their results cannot drift apart. */
function mnt_ec_program_query_args() {
    $args = array('post_type' => 'mnt-ec-programs', 'post_status' => 'publish', 'orderby' => array('title' => 'ASC', 'ID' => 'ASC'), 'posts_per_page' => -1);
    $tax_query = array('relation' => 'AND');
    foreach (array('search-program-type' => 'program-type') as $key => $taxonomy) {
        $value = mnt_ec_program_filter_value($key);
        if (ctype_digit($value) && (int) $value > 0) {
            $tax_query[] = array('taxonomy' => $taxonomy, 'field' => 'term_id', 'terms' => array((int) $value), 'include_children' => true);
        }
    }
    if (mnt_ec_program_filter_value('search-cop-member') === 'yes') {
        $tax_query[] = array('taxonomy' => 'community-of-practice', 'field' => 'slug', 'terms' => array('cop-member'), 'include_children' => false);
    }
    if (count($tax_query) > 1) { $args['tax_query'] = $tax_query; }
    if (mnt_ec_program_filter_value('search-hide-industry') !== '') {
        $args['meta_key'] = 'wpse_listing_value'; $args['meta_value'] = 'Programs';
    }
    return $args;
}

function mnt_ec_community_text_color($background) {
    $hex = ltrim($background, '#');
    if (strlen($hex) === 3) { $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2]; }
    $rgb = array_map(function ($channel) {
        $value = hexdec($channel) / 255;
        return $value <= 0.04045 ? $value / 12.92 : pow(($value + 0.055) / 1.055, 2.4);
    }, str_split($hex, 2));
    $luminance = 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2];
    return ($luminance + 0.05) / 0.05 >= 1.05 / ($luminance + 0.05) ? '#000000' : '#ffffff';
}
function mnt_ec_community_labels($post_id) {
    $terms = get_the_terms($post_id, 'community-of-practice');
    if (!$terms || is_wp_error($terms)) { return ''; }
    $html = '';
    foreach ($terms as $term) {
        if ($term->slug !== 'cop-member') { continue; }
        $color = sanitize_hex_color(get_term_meta($term->term_id, 'mnt_ec_community_color', true)) ?: '#E3E3E3';
        $html .= '<span class="additional-label community-of-practice-label" style="background-color:' . esc_attr($color) . ';color:' . esc_attr(mnt_ec_community_text_color($color)) . '"><span class="screen-reader-text">Community of Practice: </span>' . esc_html($term->name) . '</span>';
    }
    return $html;
}
