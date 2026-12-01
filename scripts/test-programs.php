<?php
/** MNTEC_TEST_WP_ROOT=/path/to/disposable/wordpress php scripts/test-programs.php */
$root = getenv('MNTEC_TEST_WP_ROOT');
if (!$root || !is_file($root . '/wp-load.php')) { exit("Set MNTEC_TEST_WP_ROOT to a disposable WordPress installation.\n"); }
require $root . '/wp-load.php';
if (!defined('MNTEC_RESOURCE_TEST') || !MNTEC_RESOURCE_TEST || !function_exists('mnt_ec_program_query_args')) { exit("Requires the disposable test flag and active Programs plugin.\n"); }
$checks = 0; $posts = array(); $terms = array();
function programs_check($ok, $label) { global $checks; if (!$ok) { throw new RuntimeException($label); } $checks++; echo "PASS: $label\n"; }
function programs_term($tax, $parent = 0) {
    global $terms;
    $term = wp_insert_term('QA ' . uniqid(), $tax, array('parent' => $parent));
    if (is_wp_error($term)) { throw new RuntimeException($term->get_error_message()); }
    $terms[] = array((int) $term['term_id'], $tax); return (int) $term['term_id'];
}
function programs_ids() { return wp_list_pluck((new WP_Query(mnt_ec_program_query_args()))->posts, 'ID'); }
try {
    programs_check(get_taxonomy('community-of-practice')->hierarchical && is_object_in_taxonomy('mnt-ec-programs', 'community-of-practice'), 'Hierarchical taxonomy associated with Programs');
    $parent = programs_term('community-of-practice'); $child = programs_term('community-of-practice', $parent); $other = programs_term('community-of-practice');
    $type = programs_term('program-type'); $other_type = programs_term('program-type');
    for ($i = 0; $i < 4; $i++) {
        $id = wp_insert_post(array('post_type' => 'mnt-ec-programs', 'post_status' => 'publish', 'post_title' => 'QA Program ' . $i)); $posts[] = $id;
        wp_set_object_terms($id, array($i < 3 ? $child : $other), 'community-of-practice');
        wp_set_object_terms($id, array($i === 1 ? $other_type : $type), 'program-type');
        update_post_meta($id, 'wpse_listing_value', $i === 2 ? 'Industry' : 'Programs');
        update_post_meta($id, 'wpse_lat', '40.0'); update_post_meta($id, 'wpse_long', '-100.0');
    }
    $_GET = array('search-community-of-practice' => (string) $parent);
    programs_check(count(programs_ids()) === 3, 'Parent community includes children');
    $_GET['search-program-type'] = (string) $type;
    programs_check(count(programs_ids()) === 2, 'Community and Program Type combine with AND');
    $_GET['search-hide-industry'] = 'yes';
    programs_check(programs_ids() === array($posts[0]), 'Hide Industry composes with both taxonomy filters');
    $list = mnt_ec_programs_shortcode(array()); $map = MNT_EC_MAPS_shortcode(array());
    programs_check(strpos($list, 'list_map_' . $posts[0]) !== false && strpos($list, 'list_map_' . $posts[1]) === false, 'List uses combined filters');
    programs_check(strpos($map, 'var marker' . $posts[0] . ' =') !== false && strpos($map, 'var marker' . $posts[1] . ' =') === false, 'Map uses the same combined filters');
    programs_check(strpos($map, 'aria-label="Community of Practice"') !== false, 'New filter has an accessible name');
    $doc = new DOMDocument(); @$doc->loadHTML($map); $xpath = new DOMXPath($doc);
    $select = $xpath->query('//select[@name="search-community-of-practice"]')->item(0);
    programs_check($select && $select->getAttribute('onchange') === 'this.form.submit()', 'Community dropdown submits the shared form');
    $selected = $xpath->query('//select[@name="search-community-of-practice"]/option[@selected]')->item(0);
    programs_check($selected && (int) $selected->getAttribute('value') === $parent, 'Community selection persists');
    programs_check($xpath->query('//select[@name="search-community-of-practice"]/option[contains(@class,"level-1")]')->length > 0, 'Dropdown shows child hierarchy');
    wp_set_current_user(1);
    $_POST = array('mnt_ec_community_color_nonce' => wp_create_nonce('mnt_ec_community_color'), 'mnt_ec_community_color' => '#123456');
    mnt_ec_save_community_color($child);
    programs_check(get_term_meta($child, 'mnt_ec_community_color', true) === '#123456', 'Authorized color save');
    $_POST['mnt_ec_community_color'] = 'red; background:url(bad)'; mnt_ec_save_community_color($child);
    programs_check(get_term_meta($child, 'mnt_ec_community_color', true) === '#123456', 'Invalid CSS color rejected');
    $_POST['mnt_ec_community_color'] = '#ffffff'; $_POST['mnt_ec_community_color_nonce'] = 'invalid'; mnt_ec_save_community_color($child);
    programs_check(get_term_meta($child, 'mnt_ec_community_color', true) === '#123456', 'Invalid nonce cannot change color');
    $_POST['mnt_ec_community_color_nonce'] = wp_create_nonce('mnt_ec_community_color'); wp_set_current_user(0); mnt_ec_save_community_color($child);
    programs_check(get_term_meta($child, 'mnt_ec_community_color', true) === '#123456', 'Unauthorized user cannot change color');
    $labels = mnt_ec_community_labels($posts[0]);
    programs_check(strpos($labels, 'background-color:#123456;color:#ffffff') !== false, 'Saved color and contrasting text render');
    programs_check(mnt_ec_community_text_color('#fff') === '#000000' && mnt_ec_community_text_color('#000') === '#ffffff', 'Short hex colors choose contrasting text');
    wp_set_object_terms($posts[0], array($child, $other), 'community-of-practice');
    programs_check(substr_count(mnt_ec_community_labels($posts[0]), 'community-of-practice-label') === 2, 'Multiple communities render separate labels');
    $list = mnt_ec_programs_shortcode(array());
    programs_check(strpos($list, 'mnt-ec-listing-labels') !== false && strpos($list, 'community-of-practice-label') !== false, 'Community badges render beside existing label');
    wp_set_current_user(1); $_POST = array('mnt_ec_community_color_nonce' => wp_create_nonce('mnt_ec_community_color'), 'mnt_ec_community_color' => ''); mnt_ec_save_community_color($child);
    programs_check(get_term_meta($child, 'mnt_ec_community_color', true) === '' && strpos(mnt_ec_community_labels($posts[0]), '#E3E3E3') !== false, 'Cleared color uses neutral fallback');
    $_GET = array('search-community-of-practice' => array('malformed'), 'search-program-type' => '-1');
    programs_check(!isset(mnt_ec_program_query_args()['tax_query']), 'Malformed filter values ignored safely');
    $_GET = array('search-community-of-practice' => (string) $parent, 'search-location' => '"><script>alert(1)</script>');
    $map = MNT_EC_MAPS_shortcode(array());
    programs_check(strpos($map, 'value=""><script>') === false, 'Location value escaped in shared form');
    $empty = programs_term('community-of-practice'); $_GET = array('search-community-of-practice' => (string) $empty);
    programs_check(strpos(mnt_ec_programs_shortcode(array()), 'No posts found.') !== false, 'Empty community has a usable empty state');
    programs_check(strpos(MNT_EC_MAPS_shortcode(array()), 'search-community-of-practice') !== false, 'Filter remains available on empty results');
    echo "SUCCESS: $checks checks passed.\n";
} finally {
    $_POST = array();
    foreach ($posts as $id) { wp_delete_post($id, true); }
    foreach (array_reverse($terms) as $term) { wp_delete_term($term[0], $term[1]); }
}
