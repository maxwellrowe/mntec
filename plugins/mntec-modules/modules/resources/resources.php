<?php
/** Resource-only listing with permanent editor scope and optional visitor filters. */
class FLMntecResources extends FLBuilderModule {
    public function __construct() {
        parent::__construct(array(
            'name' => __('Resources', 'fl-builder'),
            'description' => __('Resource cards with taxonomy filters and pagination.', 'fl-builder'),
            'category' => __('MNTEC', 'fl-builder'),
            'dir' => FL_MODULE_EXAMPLES_DIR . 'modules/resources/',
            'url' => FL_MODULE_EXAMPLES_URL . 'modules/resources/',
            'editor_export' => true, 'enabled' => true,
        ));
    }
}
$resource_labels = array('audience' => 'Audience', 'resource_type' => 'Resource Type', 'grade_level' => 'Grade Level', 'resource_category' => 'Category', 'resource_access' => 'Access', 'resource_language' => 'Language', 'resource_source' => 'Source');
$resource_fields = array(
    'show_filters' => array('type' => 'select', 'label' => 'Show visitor filters', 'default' => 'yes', 'options' => array('yes' => 'Yes', 'no' => 'No')),
    'per_page' => array('type' => 'unit', 'label' => 'Resources per page', 'default' => '12', 'description' => '1–48. Sorted by last modified, newest first.'),
    'show_image' => array('type' => 'select', 'label' => 'Show featured images', 'default' => 'no', 'options' => array('yes' => 'Yes', 'no' => 'No')),
);
$scope_fields = array();
foreach ($resource_labels as $taxonomy => $label) {
    $resource_fields['show_' . $taxonomy] = array('type' => 'select', 'label' => 'Show ' . $label . ' filter', 'default' => 'yes', 'options' => array('yes' => 'Yes', 'no' => 'No'));
    $scope_fields['scope_' . $taxonomy] = array(
        'type' => 'suggest', 'label' => $label, 'action' => 'fl_as_terms', 'data' => $taxonomy,
        'description' => 'Permanent restriction. Any selected term in this group; all configured groups must match. Child terms are included. Leave empty for all.',
    );
}
FLBuilder::register_module('FLMntecResources', array('general' => array(
    'title' => 'Resources', 'sections' => array(
        'display' => array('title' => 'Display and visitor filters', 'fields' => $resource_fields),
        'scope' => array('title' => 'Restrict resources shown', 'fields' => $scope_fields),
    ),
)));
