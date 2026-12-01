<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLEvents extends FLBuilderModule {

    /** 
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */  
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('Events', 'fl-builder'),
            'description'   => __('Display upcoming events by audience or category.', 'fl-builder'),
            'category'		=> __('MNTEC', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/events/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/events/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLEvents', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Events Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
                    'mntec_events_audience' => array (
                        'type'        => 'suggest',
                        'label'       => __('Filter by Audiences', 'fl-builder'),
                        'action'      => 'fl_as_terms',
                        'data'        => 'audience',
                    ),
                    'mntec_events_category' => array (
                        'type'        => 'suggest',
                        'label'       => __('Filter by Categories', 'fl-builder'),
                        'action'      => 'fl_as_terms',
                        'data'        => 'tribe_events_cat',
                    ),
                    'mntec_events_count' => array (
                        'type'         => 'unit',
                        'label'        => 'Number of Events',
                        'default'      => '4',
                    ),
                    'mntec_events_style' => array (
                        'type'          => 'select',
                        'label'         => __( 'Events Display Style', 'fl-builder' ),
                        'default'       => 'mntec-events-cards',
                        'options'       => array(
                            'mntec-events-cards'      => __( 'Cards', 'fl-builder' ),
                            'mntec-events-list'      => __( 'List', 'fl-builder' )
                        ),
                    ),
                    'mntec_events_no_events_text' => array (
                        'type'        => 'text',
                        'label'       => __( 'Text if no events', 'fl-builder' ),
                        'default'     => 'Sorry, no upcoming events.',
                    ),
                )
            )
        )
    )
));