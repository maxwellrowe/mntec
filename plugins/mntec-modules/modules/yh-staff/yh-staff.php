<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLStaff extends FLBuilderModule {

    /** 
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */  
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('YH Staff', 'fl-builder'),
            'description'   => __('Staff card, stackable.', 'fl-builder'),
            'category'		=> __('YH Custom', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/yh-staff/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/yh-staff/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLStaff', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Staff Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
                    'staff_name' => array(
					    'type'          => 'text',
					    'label'         => __( 'Full Name', 'fl-builder' ),
					    'default'       => '',
					    'maxlength'     => '140',
					    'size'          => '100',
					    'placeholder'   => __( 'Staff name here', 'fl-builder' )
					),
					'staff_title' => array(
					    'type'          => 'text',
					    'label'         => __( 'Title', 'fl-builder' ),
					    'default'       => '',
					    'maxlength'     => '140',
					    'size'          => '100',
					    'placeholder'   => __( 'Staff title here', 'fl-builder' )
					),
					'staff_email' => array(
					    'type'          => 'text',
					    'label'         => __( 'Email', 'fl-builder' ),
					    'default'       => '',
					    'maxlength'     => '140',
					    'size'          => '100',
					    'placeholder'   => __( 'Staff email here', 'fl-builder' )
					),
                )
            )
        )
    )
));