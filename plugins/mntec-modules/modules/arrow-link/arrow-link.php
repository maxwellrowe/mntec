<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLArrowLink extends FLBuilderModule {

    /** 
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */  
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('Arrow Link', 'fl-builder'),
            'description'   => __('Link with arrow for CTA', 'fl-builder'),
            'category'		=> __('MNTEC', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/arrow-link/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/arrow-link/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLArrowLink', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Link Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
					'arrow_link_one' => array(
                        'type'          => 'link',
                        'label'         => __('Link One', 'fl-builder')
                    ),
                    'arrow_link_one_text' => array(
                        'type'          => 'text',
                        'label'         => __( 'Link One Text', 'fl-builder' ),
                        'help'          => __( 'Text for Link One', 'fl-builder' )
                    ),
                    'arrow_link_two' => array(
                        'type'          => 'link',
                        'label'         => __('Link Two', 'fl-builder')
                    ),
                    'arrow_link_two_text' => array(
                        'type'          => 'text',
                        'label'         => __( 'Link Two Text', 'fl-builder' ),
                        'help'          => __( 'Text for Link Two', 'fl-builder' )
                    ),
                    'arrow_link_font_size' => array(
                        'type'        => 'unit',
                        'label'       => 'Font Size',
                        'description' => 'rem (1 rem = 16px)',
                    ),
                    'arrow_link_align' => array (
                        'type'          => 'select',
                        'label'         => __( 'Text Align', 'fl-builder' ),
                        'default'       => 'left',
                        'options'       => array(
                            'left'      => __( 'Left', 'fl-builder' ),
                            'center'    => __( 'Center', 'fl-builder' ),
                            'right'     => __( 'Right', 'fl-builder')
                        ),
                    ),
                    'arrow_link_align_mobile' => array (
                        'type'          => 'select',
                        'label'         => __( 'Text Align Mobile', 'fl-builder' ),
                        'default'       => 'left',
                        'options'       => array(
                            'left'      => __( 'Left', 'fl-builder' ),
                            'center'    => __( 'Center', 'fl-builder' ),
                            'right'     => __( 'Right', 'fl-builder')
                        ),
                    ),
                )
            )
        )
    )
));