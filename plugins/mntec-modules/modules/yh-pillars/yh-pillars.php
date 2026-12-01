<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLBasicExampleModule extends FLBuilderModule {

    /** 
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */  
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('YH Pillars', 'fl-builder'),
            'description'   => __('Pillar style overlay with image.', 'fl-builder'),
            'category'		=> __('YH Custom', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/yh-pillars/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/yh-pillars/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLBasicExampleModule', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Pillar Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
                    'pillar_title' => array(
					    'type'          => 'text',
					    'label'         => __( 'Pillar Title', 'fl-builder' ),
					    'default'       => '',
					    'maxlength'     => '400',
					    'size'          => '50',
					    'placeholder'   => __( 'Enter your title for the pillar', 'fl-builder' ),
					    'class'         => 'my-css-class'
					),
                    'pillar_hover_content' => array(
					    'type'          => 'editor',
					    'label'         => __('Hover Content', 'fl-builder'),
					    'media_buttons' => true,
					    'wpautop'       => true
					),
					'pillar_icon_image' => array(
					    'type'          => 'photo',
					    'label'         => __('Icon Image', 'fl-builder'),
					    'show_remove'   => true,
					),
					'pillar_bg_image' => array(
					    'type'          => 'photo',
					    'label'         => __('Background Photo', 'fl-builder'),
					    'show_remove'   => true,
					),
                    'pillar_link' => array(
					    'type'	=> 'link',
					    'label'	=> __('Link', 'fl-builder')
					),
                )
            )
        )
    )
));