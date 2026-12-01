<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLMNTECTitle extends FLBuilderModule {

	/** 
	 * Constructor function for the module. You must pass the
	 * name, description, dir and url in an array to the parent class.
	 *
	 * @method __construct
	 */  
	public function __construct()
	{
		parent::__construct(array(
			'name'          => __('Section Title', 'fl-builder'),
			'description'   => __('Section title or break. Includes horizontal rule.', 'fl-builder'),
			'category'		=> __('MNTEC', 'fl-builder'),
			'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/title/',
			'url'           => FL_MODULE_EXAMPLES_URL . 'modules/title/',
			'editor_export' => true, // Defaults to true and can be omitted.
			'enabled'       => true, // Defaults to true and can be omitted.
		));
	}
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLMNTECTitle', array(
	'general'       => array( // Tab
		'title'         => __('General', 'fl-builder'), // Tab title
		'sections'      => array( // Tab Sections
			'general'       => array( // Section
				'title'         => __('Link Setup', 'fl-builder'), // Section Title
				'fields'        => array( // Section Fields
					'mntec_title_text' => array(
						'type'          => 'text',
						'label'         => __( 'Title', 'fl-builder' ),
						'help'          => __( 'NOTE: This will insert an H2 tag.', 'fl-builder' )
					),
					'mntec_title_text_align' => array (
						'type'          => 'select',
						'label'         => __( 'Text Align', 'fl-builder' ),
						'default'       => 'left',
						'options'       => array(
							'left'      => __( 'Left', 'fl-builder' ),
							'center'    => __( 'Center', 'fl-builder' ),
							'right'     => __( 'Right', 'fl-builder')
						),
					),
					'mntec_title_font_size' => array (
						'type'          => 'select',
						'label'         => __( 'Title Font Size', 'fl-builder' ),
						'default'       => 'small',
						'options'       => array(
							'small'      => __( 'Small', 'fl-builder' ),
							'medium'    => __( 'Medium', 'fl-builder' ),
							'large'     => __( 'Large', 'fl-builder')
						),
					),
					'mntec_title_size' => array (
						'type'          => 'select',
						'label'         => __( 'Title Font Size', 'fl-builder' ),
						'default'       => 'full-width',
						'options'       => array(
							'full-width'      => __( 'Full Width', 'fl-builder' ),
							'fit-to-container'    => __( 'Fit to Container', 'fl-builder' )
						),
					),
					'mntec_title_text_color' => array(
						'type'          => 'color',
						'label'         => __( 'Text Color', 'fl-builder' ),
						'default'       => '24292e',
						'show_reset'    => true,
						'show_alpha'    => true
					),
					'mntec_title_bg_color' => array(
						'type'          => 'color',
						'label'         => __( 'Title Background Color', 'fl-builder' ),
						'default'       => 'ffffff',
						'show_reset'    => true,
						'show_alpha'    => true
					),
					'mntec_title_border_color' => array(
						'type'          => 'color',
						'label'         => __( 'Border Color', 'fl-builder' ),
						'default'       => '24292e',
						'show_reset'    => true,
						'show_alpha'    => true
					),
				)
			)
		)
	)
));