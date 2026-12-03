<?php
if (!function_exists('mntec_resources_listing')) {
    if (current_user_can('manage_options')) {
        echo '<p>Activate the MNT-EC Resources plugin to display this module.</p>';
    }
    return;
}
$fixed = array();
$visible = array();
foreach (mntec_resource_taxonomies() as $taxonomy => $label) {
    $scope_name = 'scope_' . $taxonomy;
    $show_name = 'show_' . $taxonomy;
    $fixed[$taxonomy] = isset($settings->$scope_name) ? $settings->$scope_name : array();
    if ((!isset($settings->show_filters) || $settings->show_filters === 'yes') && (!isset($settings->$show_name) || $settings->$show_name === 'yes')) {
        $visible[] = $taxonomy;
    }
}
mntec_resources_listing(array(
    'id' => 'module-' . $module->node,
    'sort' => 'title',
    'fixed' => $fixed, 'visible' => $visible,
    'per_page' => isset($settings->per_page) ? $settings->per_page : 12,
    'show_image' => isset($settings->show_image) && $settings->show_image === 'yes',
));
