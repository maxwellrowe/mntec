<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLBasicTestimonial extends FLBuilderModule {

    /** 
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */  
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('YH Testimonial', 'fl-builder'),
            'description'   => __('Testimonial for YH.', 'fl-builder'),
            'category'		=> __('YH Custom', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/yh-testimonial/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/yh-testimonial/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLBasicTestimonial', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Testimonial Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
					'testimonial_color' => array(
					    'type'          => 'color',
					    'label'         => __( 'Testimonial Color', 'fl-builder' ),
					    'default'       => '024F69',
					    'show_reset'    => true,
					    'show_alpha'    => true
					),
					'testimonial_quote' => array(
					    'type'          => 'textarea',
					    'label'         => __( 'Testimonial', 'fl-builder' ),
					    'default'       => '',
					    'placeholder'   => __( 'Enter testimonial quote here...', 'fl-builder' ),
					    'rows'          => '6'
					),
					'testimonial_author' => array(
					    'type'          => 'text',
					    'label'         => __( 'Testimonial Author', 'fl-builder' ),
					    'default'       => '',
					    'maxlength'     => '140',
					    'size'          => '100',
					    'placeholder'   => __( 'Author name', 'fl-builder' )
					),
					'testimonial_author_title' => array(
					    'type'          => 'text',
					    'label'         => __( 'Testimonial Author Title', 'fl-builder' ),
					    'default'       => '',
					    'maxlength'     => '140',
					    'size'          => '100',
					    'placeholder'   => __( 'Author title', 'fl-builder' )
					),
                )
            )
        )
    )
));