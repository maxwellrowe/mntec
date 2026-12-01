<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLInternSchol extends FLBuilderModule {

    /**
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('Internships & Scholarships', 'fl-builder'),
            'description'   => __('Filter and Display Internships and Scholarships', 'fl-builder'),
            'category'		=> __('MNTEC', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/internships-scholarships/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/internships-scholarships/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLInternSchol', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Post Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
                    'mntec_posts_order' => array (
                        'type'          => 'select',
                        'label'         => __( 'Posts Order', 'fl-builder' ),
                        'default'       => 'DESC',
                        'options'       => array(
                            'DESC'      => __( 'Descending', 'fl-builder' ),
                            'ASC'      => __( 'Ascending', 'fl-builder' )
                        ),
                    ),
                    'mntec_posts_order_by' => array (
                        'type'          => 'select',
                        'label'         => __( 'Order By', 'fl-builder' ),
                        'default'       => 'date',
                        'options'       => array(
                            'date'      => __( 'Date', 'fl-builder' ),
                            'title'      => __( 'Title', 'fl-builder' ),
                            'rand'      => __( 'Random', 'fl-builder' )
                        ),
                    ),
                    'mntec_posts_show_types' => array (
                        'type'          => 'select',
                        'label'         => __( 'Show Types filter?', 'fl-builder' ),
                        'default'       => 'true',
                        'options'       => array(
                            'true'      => __( 'Yes', 'fl-builder' ),
                            'false'      => __( 'No', 'fl-builder' )
                        ),
                    ),
                    'mntec_posts_show_status' => array (
                        'type'          => 'select',
                        'label'         => __( 'Show Status filter?', 'fl-builder' ),
                        'default'       => 'true',
                        'options'       => array(
                            'true'      => __( 'Yes', 'fl-builder' ),
                            'false'      => __( 'No', 'fl-builder' )
                        ),
                    ),
                    'mntec_posts_count' => array (
                        'type'         => 'unit',
                        'label'        => 'Number of Posts to Include',
                        'default'      => '4',
                    ),
                    'mntec_posts_types' => array (
                        'type'        => 'suggest',
                        'label'       => __('Filter by Type', 'fl-builder'),
                        'action'      => 'fl_as_terms',
                        'data'        => 'opportunity_type',
                    ),
                    'mntec_posts_status' => array (
                        'type'        => 'suggest',
                        'label'       => __('Filter by Status', 'fl-builder'),
                        'action'      => 'fl_as_terms',
                        'data'        => 'opportunity_status',
                    ),
                )
            )
        )
    )
));