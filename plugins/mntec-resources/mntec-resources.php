<?php
/**
 * Plugin Name: MNT-EC Resources
 * Description: Resource content, taxonomies, fields, and shared resource listings.
 * Version: 1.1.0
 * Text Domain: mntec-resources
 */
defined('ABSPATH') || exit;

function mntec_resource_taxonomies() {
    return array(
        'audience' => 'Audience', 'resource_type' => 'Resource Type',
        'grade_level' => 'Grade Level', 'resource_category' => 'Category',
        'resource_access' => 'Access', 'resource_language' => 'Language',
        'resource_source' => 'Source',
    );
}

function mntec_resources_register() {
    register_post_type('resource', array(
        'label' => 'Resources', 'labels' => array('name' => 'Resources', 'singular_name' => 'Resource'),
        'public' => true, 'publicly_queryable' => true, 'show_ui' => true,
        'show_in_rest' => true, 'rest_base' => '', 'rest_controller_class' => 'WP_REST_Posts_Controller',
        'rest_namespace' => 'wp/v2', 'has_archive' => false, 'show_in_menu' => true,
        'show_in_nav_menus' => true, 'delete_with_user' => false, 'exclude_from_search' => false,
        'capability_type' => 'post', 'map_meta_cap' => true, 'hierarchical' => false,
        'can_export' => true, 'rewrite' => array('slug' => 'resource', 'with_front' => true),
        'query_var' => true, 'supports' => array('title', 'thumbnail'), 'show_in_graphql' => false,
    ));
    $plural = array('audience' => 'Audiences', 'resource_type' => 'Resource Types', 'grade_level' => 'Grade Levels', 'resource_category' => 'Categories', 'resource_access' => 'Access', 'resource_language' => 'Languages', 'resource_source' => 'Sources');
    foreach (mntec_resource_taxonomies() as $taxonomy => $label) {
        $types = $taxonomy === 'audience'
            ? array('post', 'resource', 'scholarship', 'grant', 'research-opportunity', 'tribe_events')
            : array('resource');
        // Retain any additional associations supplied by other integrations.
        if ($taxonomy === 'audience' && taxonomy_exists($taxonomy)) {
            $types = array_unique(array_merge($types, get_taxonomy($taxonomy)->object_type));
        }
        register_taxonomy($taxonomy, $types, array(
            'label' => $plural[$taxonomy], 'labels' => array('name' => $plural[$taxonomy], 'singular_name' => $label),
            'public' => true, 'publicly_queryable' => true, 'hierarchical' => true,
            'show_ui' => true, 'show_in_menu' => true, 'show_in_nav_menus' => true,
            'query_var' => true, 'rewrite' => array('slug' => $taxonomy, 'with_front' => true),
            'show_admin_column' => false, 'show_in_rest' => true, 'show_tagcloud' => true,
            'rest_base' => $taxonomy, 'rest_controller_class' => 'WP_REST_Terms_Controller',
            'rest_namespace' => 'wp/v2', 'show_in_quick_edit' => false, 'sort' => false,
            'show_in_graphql' => false,
        ));
    }
}
// Own these registrations even during the short CPT UI migration overlap.
add_action('init', 'mntec_resources_register', 20);

/** Refresh source archive routes once on existing installations as well as activation. */
function mntec_resources_update_rewrites() {
    if (get_option('mntec_resources_rewrite_version') !== '1.1.0') {
        flush_rewrite_rules(false);
        update_option('mntec_resources_rewrite_version', '1.1.0');
    }
}
add_action('init', 'mntec_resources_update_rewrites', 99);

function mntec_resources_activate() {
    mntec_resources_register();
    foreach (array('resource_access' => array('Free', 'Free with Registration', 'Paid'), 'resource_language' => array('English', 'Spanish')) as $taxonomy => $names) {
        foreach ($names as $name) {
            if (!term_exists($name, $taxonomy)) {
                wp_insert_term($name, $taxonomy);
            }
        }
    }
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'mntec_resources_activate');

function mntec_resources_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    $groups = json_decode(file_get_contents(__DIR__ . '/fields/resource-fields.json'), true);
    foreach ((array) $groups as $group) {
        acf_add_local_field_group($group);
    }
    acf_add_local_field_group(array(
        'key' => 'group_mntec_resource_category_icon', 'title' => 'Resource Category Icon',
        'fields' => array(array(
            'key' => 'field_mntec_resource_category_icon', 'label' => 'Font Awesome Icon',
            'name' => 'resource_category_icon', 'type' => 'text', 'required' => 0,
            'instructions' => 'Optional Font Awesome 5 classes, e.g. fas fa-book. Store classes only, not HTML. Reserved for future front-end display.',
        )),
        'location' => array(array(array('param' => 'taxonomy', 'operator' => '==', 'value' => 'resource_category'))),
    ));
}
add_action('acf/init', 'mntec_resources_fields');
add_filter('acf/validate_value/key=field_mntec_resource_category_icon', function ($valid, $value) {
    if ($valid !== true || $value === '') { return $valid; }
    return is_string($value) && preg_match('/^fa[srbl] fa-[a-z0-9-]+$/D', $value)
        ? true : 'Enter Font Awesome 5 classes such as fas fa-book, or leave blank.';
}, 10, 2);

function mntec_resources_assets() {
    wp_enqueue_style('mntec-resources', plugins_url('assets/resources.css', __FILE__), array(), '1.0.15');
    wp_enqueue_script('mntec-resources-client', plugins_url('assets/resources-client.js', __FILE__), array(), '1.0.1', true);
    wp_enqueue_script('mntec-resources', plugins_url('assets/resources.js', __FILE__), array('mntec-resources-client'), '1.0.5', true);
}
add_action('wp_enqueue_scripts', 'mntec_resources_assets');
require_once __DIR__ . '/includes/listings.php';
