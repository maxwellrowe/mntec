<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLModuleHero extends FLBuilderModule {

    /** 
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */  
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('YH Hero', 'fl-builder'),
            'description'   => __('Hero module for top of page.', 'fl-builder'),
            'category'		=> __('YH Custom', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/yh-hero/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/yh-hero/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLModuleHero', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Hero Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
                    'hero_content' => array(
					    'type'          => 'editor',
					    'label'         => __('Hero Content', 'fl-builder'),
					    'media_buttons' => true,
					    'wpautop'       => true
					),
					'hero_content_alignment' => array(
					    'type'          => 'select',
					    'label'         => __( 'Align Content', 'fl-builder' ),
					    'default'       => 'center',
					    'options'       => array(
					        'left'      => __( 'Left', 'fl-builder' ),
					        'right'      => __( 'Right', 'fl-builder' ),
					        'center'      => __( 'Center', 'fl-builder' )
					    )
					),
					'hero_mobile_image' => array(
					    'type'          => 'photo',
					    'label'         => __('Mobile Image', 'fl-builder'),
					    'show_remove'   => true,
					),
					'hero_learn_more_text' => array(
					    'type'          => 'text',
					    'label'         => __( 'Hero Learn More Text', 'fl-builder' ),
					    'default'       => '',
					    'maxlength'     => '400',
					    'size'          => '50',
					    'placeholder'   => __( 'Optional. Enter content for learn more text.', 'fl-builder' ),
					    'class'         => 'my-css-class'
					),
					'hero_padding_top' => array(
					    'type'          => 'text',
					    'label'         => __( 'Padding Top', 'fl-builder' ),
					    'default'       => '',
					    'maxlength'     => '400',
					    'size'          => '50',
					    'placeholder'   => __( 'Optional. A value using REM', 'fl-builder' )
					),
					'hero_padding_bottom' => array(
					    'type'          => 'text',
					    'label'         => __( 'Padding Bottom', 'fl-builder' ),
					    'default'       => '',
					    'maxlength'     => '400',
					    'size'          => '50',
					    'placeholder'   => __( 'Optional. A value using REM', 'fl-builder' )
					),
                )
            )
        )
    )
));