<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLYHColumns extends FLBuilderModule {

    /** 
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */  
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('YH Columns Plus', 'fl-builder'),
            'description'   => __('Create additional columns within columns.', 'fl-builder'),
            'category'		=> __('YH Custom', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/yh-columns/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/yh-columns/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLYHColumns', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('YH Columns Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
                	'num_columns' => array(
					    'type'          => 'select',
					    'label'         => __( 'Number of Columns', 'fl-builder' ),
					    'default'       => 'columns-2',
					    'options'       => array(
					        'column-2'      => __( '2 Columns', 'fl-builder' ),
					        'column-3'      => __( '3 Columns', 'fl-builder' ),
					        'column-4'      => __( '4 Columns', 'fl-builder' )
					    ),
					    'toggle'        => array(
					        'column-2'      => array(
					            'fields'        => array( 'column_one_content', 'column_two_content' )
					        ),
					        'column-3'      => array(
					            'fields'        => array( 'column_one_content', 'column_two_content', 'column_three_content' )
					        ),
					        'column-4'      => array(
					            'fields'        => array( 'column_one_content', 'column_two_content', 'column_three_content', 'column_four_content' )
					        )
					    )
					),
					'column_one_content' => array(
					    'type'          => 'editor',
					    'media_buttons' => true,
					    'wpautop'       => true
					),
					'column_two_content' => array(
					    'type'          => 'editor',
					    'media_buttons' => true,
					    'wpautop'       => true
					),
					'column_three_content' => array(
					    'type'          => 'editor',
					    'media_buttons' => true,
					    'wpautop'       => true
					),
					'column_four_content' => array(
					    'type'          => 'editor',
					    'media_buttons' => true,
					    'wpautop'       => true
					),
                )
            )
        )
    )
));