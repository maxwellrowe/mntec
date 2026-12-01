<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLBasicCard extends FLBuilderModule {

    /** 
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */  
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('Card', 'fl-builder'),
            'description'   => __('Card with or without image. Linked or not linked.', 'fl-builder'),
            'category'		=> __('MNTEC', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/card/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/card/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLBasicCard', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Card Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
                    'card_heading' => array(
                        'type'          => 'text',
                        'label'         => __('Heading', 'fl-builder'),
                    ),
                    'card_content' => array(
					    'type'          => 'editor',
					    'label'         => __('Content', 'fl-builder'),
					    'media_buttons' => true,
					    'wpautop'       => true
					),
                    'card_link' => array(
                        'type'          => 'link',
                        'label'         => __('Link Card', 'fl-builder'),
                        'show_target'   => true,
                    ),
                    'card_cta' => array(
                        'type'          => 'text',
                        'label'         => __('Call to Action', 'fl-builder'),
                        'description'   => __( 'If you want to display a call to action. Requires a link added above.', 'fl-builder' ),
                    ),
					'card_image' => array(
					    'type'          => 'photo',
					    'label'         => __('Photo', 'fl-builder'),
					    'show_remove'   => true,
					),
                    'card_image_size' => array(
                        'type'          => 'photo-sizes',
                        'label'         => __('Image Size', 'fl-builder'),
                        'default'       => 'card'
                    ),
					'card_bg_color' => array(
					    'type'          => 'color',
					    'label'         => __( 'Card Background Color', 'fl-builder' ),
					    'default'       => 'ffffff',
					    'show_reset'    => true,
					    'show_alpha'    => true
					),
                    'card_text_color' => array(
                        'type'          => 'color',
                        'label'         => __( 'Text Color', 'fl-builder' ),
                        'default'       => '071711',
                        'show_reset'    => true,
                        'show_alpha'    => true
                    ),
                    'card_border_color' => array(
                        'type'          => 'color',
                        'label'         => __( 'Border Color', 'fl-builder' ),
                        'default'       => '343a40',
                        'show_reset'    => true,
                        'show_alpha'    => true
                    ),
                    'card_border_size' => array(
                        'type'          => 'text',
                        'label'         => __('Border Size', 'fl-builder'),
                        'default'       => '0',
                        'help'          => __( 'To hide the border enter 0, otherwise choose a width (only numbers).', 'fl-builder' ),
                    ),
                    'card_accent_color' => array(
                        'type'          => 'color',
                        'label'         => __( 'Card Accent Color', 'fl-builder' ),
                        'default'       => '',
                        'show_reset'    => true,
                        'show_alpha'    => true
                    ),
                    'card_match_height' => array (
                        'type'          => 'select',
                        'label'         => __( 'Match Height', 'fl-builder' ),
                        'default'       => 'card-no-match-height',
                        'options'       => array(
                            'card-match-height'      => __( 'Yes', 'fl-builder' ),
                            'card-no-match-height'      => __( 'No', 'fl-builder' )
                        ),
                    ),
                    'card_custom_class' => array(
                        'type'          => 'text',
                        'label'         => __('Custom Class', 'fl-builder'),
                    ),
                )
            )
        )
    )
));