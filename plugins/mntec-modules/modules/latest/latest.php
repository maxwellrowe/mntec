<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLLatest extends FLBuilderModule {

    /**
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('The Latest', 'fl-builder'),
            'description'   => __('Used for homepage to display latest "news and announcements"', 'fl-builder'),
            'category'		=> __('MNTEC', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/latest/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/latest/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLLatest', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Post Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
				            'think_small_weekly_blog' => array(
					            'type'          => 'select',
					            'label'         => __( 'Do you want to include the latest post from This Week in Small?', 'fl-builder' ),
					            'default'       => 'option-2',
					            'options'       => array(
						            'option-1'      => __( 'Yes', 'fl-builder' ),
						            'option-2'      => __( 'No', 'fl-builder' )
					            ),
				            ),
                    'items' => array(
                        'type'         => 'form',
                        'label'        => __( 'Item', 'fl-builder' ),
                        'form'         => 'latest_items_form', // ID from registered form below
                        'preview_text' => 'label', // Name of a field to use for the preview text
                        'multiple'     => true,
                    ),
                )
            )
        )
    )
));

/**
 * Register a settings form to use in the "form" field type above.
 */
FLBuilder::register_settings_form('latest_items_form', array(
    'title' => __( 'Add Item', 'fl-builder' ),
    'tabs'  => array(
        'general' => array(
            'title'    => __( 'General', 'fl-builder' ),
            'sections' => array(
                'general' => array(
                    'title'  => '',
                    'fields' => array(
                        'label' => array(
                            'type'        => 'text',
                            'label'       => __( 'Label', 'fl-builder' ),
                            'connections' => array( 'string' ),
                        ),
                        // Link Field
                        'link' => array(
                          'type'          => 'link',
                          'label'         => 'Link',
                          'placeholder'   => __( 'http://www.example.com', 'fl-builder' ),
                          'show_target'   => true,
                          'show_nofollow' => true,
                          'show_download' => true,
                        ),
                        'photo' => array(
                          'type'          => 'photo',
                          'label'         => __('Image', 'fl-builder'),
                          'show_remove'   => false,
                          'description'   => __( 'The image should be 600px (W) X 450px (H) and will be cropped if not.', 'fl-builder' ),
                        ),
                    ),
                ),
            ),
        ),
    ),
));
