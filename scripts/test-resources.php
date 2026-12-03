<?php
/** Run only against a disposable WP install with MNTEC_RESOURCE_TEST=true in wp-config.php.
 * MNTEC_TEST_WP_ROOT=/path/to/disposable/wordpress php scripts/test-resources.php
 */
$root = getenv('MNTEC_TEST_WP_ROOT');
if (!$root || !is_file($root . '/wp-load.php')) { fwrite(STDERR, "Set MNTEC_TEST_WP_ROOT to a disposable WordPress install.\n"); exit(1); }
require $root . '/wp-load.php';
if (!defined('MNTEC_RESOURCE_TEST') || MNTEC_RESOURCE_TEST !== true || !function_exists('mntec_resources_listing')) {
    fwrite(STDERR, "Requires MNTEC_RESOURCE_TEST=true and the activated resource plugin.\n"); exit(1);
}
$checks = 0;
function resource_check($condition, $message) {
    global $checks;
    if (!$condition) { throw new RuntimeException($message); }
    $checks++;
    echo "PASS: $message\n";
}
function resource_render($options) {
    ob_start(); mntec_resources_listing($options); return ob_get_clean();
}
$posts = array(); $terms = array();
function resource_test_term($name, $taxonomy, $parent = 0) {
    global $terms;
    $result = wp_insert_term($name . '-' . uniqid(), $taxonomy, array('parent' => $parent));
    if (is_wp_error($result)) { throw new RuntimeException($result->get_error_message()); }
    $terms[] = array($result['term_id'], $taxonomy);
    return (int) $result['term_id'];
}
try {
    resource_check(get_post_type_object('resource')->has_archive === false, 'Resource archive setting preserved');
    resource_check(get_post_type_object('resource')->rewrite['slug'] === 'resource', 'Resource permalink slug preserved');
    foreach (mntec_resource_taxonomies() as $taxonomy => $label) {
        resource_check(get_taxonomy($taxonomy)->hierarchical && get_taxonomy($taxonomy)->show_in_rest, "$taxonomy supports hierarchy and REST");
    }
    resource_check(in_array('tribe_events', get_taxonomy('audience')->object_type, true) && in_array('post', get_taxonomy('audience')->object_type, true), 'Audience shared associations preserved');
    resource_check(term_exists('Free with Registration', 'resource_access') && term_exists('Spanish', 'resource_language'), 'Starter terms seeded');
    resource_check(function_exists('acf_get_field') && acf_get_field('field_6011dfa15e24d')['name'] === 'resource_introduction_and_summary', 'Original ACF field keys retained');
    resource_check(acf_get_field('field_mntec_resource_category_icon')['name'] === 'resource_category_icon', 'Category icon field registered');
    resource_check(apply_filters('acf/validate_value/key=field_mntec_resource_category_icon', true, '<script>alert(1)</script>') !== true, 'Icon field rejects HTML');
    resource_check(apply_filters('acf/validate_value/key=field_mntec_resource_category_icon', true, 'fas fa-book') === true, 'Icon field accepts FA5 classes');
    resource_check(isset(FLBuilderModel::$modules['resources']), 'Resources module registered in Beaver Builder');
    $audience = resource_test_term('QA Audience', 'audience');
    $child = resource_test_term('QA Child', 'audience', $audience);
    $other = resource_test_term('QA Other', 'audience');
    $english = resource_test_term('QA English', 'resource_language');
    $spanish = resource_test_term('QA Spanish', 'resource_language');
    $free = resource_test_term('QA Free', 'resource_access');
    $paid = resource_test_term('QA Paid', 'resource_access');
    $source = resource_test_term('QA Source', 'resource_source');
    $source_child = resource_test_term('QA Source Child', 'resource_source', $source);
    global $wpdb;
    for ($i = 0; $i < 16; $i++) {
        $id = wp_insert_post(array('post_type' => 'resource', 'post_status' => 'publish', 'post_title' => 'QA Resource ' . $i));
        $posts[] = $id;
        wp_set_object_terms($id, array($i < 14 ? $child : $other), 'audience');
        wp_set_object_terms($id, array($i % 2 ? $english : $spanish), 'resource_language');
        wp_set_object_terms($id, array($i % 3 ? $free : $paid), 'resource_access');
        if ($i < 4) { wp_set_object_terms($id, array($source_child), 'resource_source'); }
        $wpdb->update($wpdb->posts, array('post_modified' => sprintf('2026-01-%02d 12:00:00', $i + 1), 'post_modified_gmt' => sprintf('2026-01-%02d 12:00:00', $i + 1)), array('ID' => $id));
        clean_post_cache($id);
    }
    $fixed = array('audience' => array($audience));
    $query = new WP_Query(mntec_resources_query_args($fixed, array(), 1, 12));
    resource_check((int) $query->found_posts === 14 && count($query->posts) === 12 && (int) $query->max_num_pages === 2, 'Parent scope includes descendants with full-collection pagination');
    resource_check($query->posts[0]->ID === $posts[13], 'Newest modified resource sorts first');
    $query = new WP_Query(mntec_resources_query_args($fixed, array('resource_language' => array($english, $spanish)), 1, 48));
    resource_check((int) $query->found_posts === 14, 'OR within a taxonomy');
    $query = new WP_Query(mntec_resources_query_args($fixed, array('resource_language' => array($english), 'resource_access' => array($paid)), 1, 48));
    resource_check((int) $query->found_posts === 2, 'AND across taxonomy groups');
    $query = new WP_Query(mntec_resources_query_args($fixed, array('audience' => array($other)), 1, 48));
    resource_check((int) $query->found_posts === 0, 'Visitor audience cannot escape permanent audience scope');
    $query = new WP_Query(mntec_resources_query_args($fixed, array('resource_source' => array($source)), 1, 48));
    resource_check((int) $query->found_posts === 4, 'Source filter includes child sources');
    $query = new WP_Query(mntec_resources_query_args(array('resource_source' => array($source)), array('resource_language' => array($english)), 1, 48));
    resource_check((int) $query->found_posts === 2, 'Permanent source scope combines with visitor language filter');
    $_GET = array('mr_source_test' => array('resource_source' => array($source)));
    $html = resource_render(array('id' => 'source_test', 'fixed' => $fixed));
    resource_check(strpos($html, '4 results') !== false && strpos($html, 'mr_source_test[resource_source][]') !== false, 'Source appears in default filters and filters results');
    preg_match('/<script type="application\/json" class="mntec-resource-client-data">(.*?)<\/script>/s', $html, $client_match);
    $client_data = json_decode($client_match[1], true);
    resource_check(count($client_data['items']) === 14, 'Browser dataset contains the whole fixed scope despite active visitor filters');
    resource_check(!in_array($posts[15], array_column($client_data['items'], 'id'), true), 'Browser dataset cannot escape the permanent audience scope');
    $client_item = array_values(array_filter($client_data['items'], function ($item) use ($posts) { return $item['id'] === $posts[0]; }))[0];
    resource_check(in_array($audience, $client_item['terms']['audience'], true) && in_array($source, $client_item['terms']['resource_source'], true), 'Browser dataset includes ancestor IDs for hierarchical filtering');
    resource_check(!in_array($audience, $client_data['allowed']['audience'], true) && !in_array($other, $client_data['allowed']['audience'], true), 'Filter options exclude permanent restrictions and terms outside the listing');
    resource_check(in_array($child, $client_data['allowed']['audience'], true), 'Used child terms remain available inside a parent-scoped listing');


    ob_start(); mntec_resource_card($posts[0]); $html = ob_get_clean();
    resource_check(strpos($html, esc_html(get_term($source_child, 'resource_source')->name)) !== false, 'Resource cards display source');
    $_SERVER['HTTP_HOST'] = '127.0.0.1:8097'; $_SERVER['REQUEST_URI'] = '/?mr_first%5Bpage%5D=1';
    $_GET = array('mr_first' => array('page' => 1), 'mr_second' => array('page' => 3));
    $html = resource_render(array('id' => 'first', 'fixed' => $fixed, 'visible' => array('resource_language'), 'per_page' => 12));
    resource_check(strpos($html, 'name="mr_second[page]" value="3"') !== false, 'Filter form preserves other module state');
    $doc = new DOMDocument(); @$doc->loadHTML($html);
    $xpath = new DOMXPath($doc);
    $next = $xpath->query('//a[contains(@class,"next")]')->item(0);
    resource_check($next !== null, 'Next-page link rendered');
    parse_str(parse_url($next->getAttribute('href'), PHP_URL_QUERY), $next_args);
    resource_check((int) $next_args['mr_first']['page'] === 2, 'Pagination link advances this module');
    $_GET = array('mr_first' => array('resource_language' => array($english)), 'mr_second' => array('page' => 3));
    $_SERVER['REQUEST_URI'] = '/?' . http_build_query($_GET);
    $html = resource_render(array('id' => 'first', 'fixed' => $fixed, 'visible' => array('resource_language'), 'per_page' => 3));
    $doc = new DOMDocument(); @$doc->loadHTML($html); $xpath = new DOMXPath($doc);
    $next = $xpath->query('//a[contains(@class,"next")]')->item(0);
    parse_str(parse_url($next->getAttribute('href'), PHP_URL_QUERY), $next_args);
    resource_check((int) $next_args['mr_first']['page'] === 2 && (int) $next_args['mr_first']['resource_language'][0] === $english && (int) $next_args['mr_second']['page'] === 3, 'Pagination preserves active filters and independent module state');
    $_SERVER['REQUEST_URI'] = '/';
    $_GET = array('mr_first' => array('page' => 2));
    $html = resource_render(array('id' => 'first', 'fixed' => $fixed, 'visible' => array(), 'per_page' => 12));
    resource_check(substr_count($html, 'class="card rounded-0 border-dark mntec-resource-card"') === 2, 'Second page contains remaining results');
    resource_check(strpos($html, 'class="mntec-resource-filters"') === false, 'Master filter switch hides form');
    $_GET = array('mr_first' => array('audience' => array($other), 'page' => 999999));
    $html = resource_render(array('id' => 'first', 'fixed' => $fixed, 'visible' => array(), 'per_page' => 12));
    resource_check(strpos($html, 'QA Resource 15') === false && substr_count($html, 'class="card rounded-0 border-dark mntec-resource-card"') === 2, 'Hidden visitor filters ignored and stale page clamped without escaping scope');
    $_GET = array('mr_first' => array('audience' => array($other)));
    $html = resource_render(array('id' => 'first', 'fixed' => $fixed, 'visible' => array('audience')));
    resource_check(strpos($html, '14 results') !== false, 'Unavailable visitor terms are ignored instead of creating an invisible active filter');
    $_GET = array('mr_first' => array('resource_language' => array(array('bad'), '-1', 'oops')));
    $html = resource_render(array('id' => 'first', 'fixed' => $fixed));
    resource_check(strpos($html, '14 results') !== false, 'Malformed term selections safely ignored');
    ob_start(); mntec_resources_related($posts[0]); $html = ob_get_clean();
    resource_check(substr_count($html, 'class="card rounded-0 border-dark mntec-resource-card"') === 4 && strpos($html, '>QA Resource 0</h2>') === false && strpos($html, '>QA Resource 15</h2>') === false, 'Related resources share audience, exclude current, and limit to four');
    update_field('field_5ff7753d76920', '#123456', 'term_' . $child);
    update_field('field_60131f5c86ddc', $posts[0], 'term_' . $child);
    ob_start(); mntec_resource_term_links($posts[0], 'audience'); $html = ob_get_clean();
    resource_check(strpos($html, 'background-color:#123456;color:#fff;') !== false, 'Audience badges use ACF color and contrasting text');
    resource_check(strpos($html, 'href="' . esc_url(get_permalink($posts[0])) . '"') !== false, 'Audience badges link to the ACF resources landing page');
    delete_field('field_60131f5c86ddc', 'term_' . $child);
    ob_start(); mntec_resource_term_links($posts[0], 'audience'); $html = ob_get_clean();
    resource_check(strpos($html, 'href="' . esc_url(get_term_link($child, 'audience')) . '"') !== false, 'Audience badges fall back to the term archive without a landing page');
    ob_start(); mntec_resource_card($posts[0]); $html = ob_get_clean();
    resource_check(substr_count($html, '<a ') === 1 && strpos($html, 'background-color:#123456') !== false, 'Cards are single links with colored, unlinked audience badges');
    $_GET = array('mr_sort_test' => array('sort' => 'title_desc', 'view' => 'list'));
    $html = resource_render(array('id' => 'sort_test', 'fixed' => $fixed, 'visible' => array(), 'per_page' => 48));
    resource_check(strpos($html, 'mntec-resource-grid mntec-resource-list') !== false && strpos($html, 'mntec-resource-controls') !== false, 'List and sort controls work with filters hidden');
    resource_check(strpos($html, '>QA Resource 9</h2>') < strpos($html, '>QA Resource 0</h2>'), 'Descending title sort orders the full collection');
    $_GET = array();
    $html = resource_render(array('id' => 'sort_test', 'fixed' => $fixed, 'per_page' => 48));
    resource_check(strpos($html, 'mntec-resource-grid mntec-resource-list') === false && strpos($html, '>QA Resource 0</h2>') < strpos($html, '>QA Resource 9</h2>'), 'Listings default to A–Z and grid view');
    $unassigned = wp_insert_post(array('post_type' => 'resource', 'post_status' => 'publish', 'post_title' => 'QA Untagged'));
    $posts[] = $unassigned;
    ob_start(); mntec_resource_card($unassigned); mntec_resources_related($unassigned); $html = ob_get_clean();
    resource_check(strpos($html, 'QA Untagged') !== false && strpos($html, 'Related Resources') === false, 'Untagged cards render without empty related heading');
    $news = wp_insert_post(array('post_type' => 'post', 'post_status' => 'publish', 'post_title' => 'QA Audience News'));
    $posts[] = $news; wp_set_object_terms($news, array($child), 'audience');
    $query = new WP_Query(mntec_resources_query_args($fixed, array(), 1, 48, array('resource', 'post')));
    resource_check(in_array($news, wp_list_pluck($query->posts, 'ID'), true) && (int) $query->found_posts === 15, 'Audience query includes resources and other content');
    echo "SUCCESS: $checks checks passed.\n";
} finally {
    foreach ($posts as $id) { wp_delete_post($id, true); }
    foreach (array_reverse($terms) as $term) { wp_delete_term($term[0], $term[1]); }
}
