<?php

/**
 * This is an example module with only the basic
 * setup necessary to get it working.
 *
 * @class FLBasicExampleModule
 */
class FLJournal extends FLBuilderModule {

    /** 
     * Constructor function for the module. You must pass the
     * name, description, dir and url in an array to the parent class.
     *
     * @method __construct
     */  
    public function __construct()
    {
        parent::__construct(array(
            'name'          => __('Journal', 'fl-builder'),
            'description'   => __('Display a list of journal articles.', 'fl-builder'),
            'category'		=> __('MNTEC', 'fl-builder'),
            'dir'           => FL_MODULE_EXAMPLES_DIR . 'modules/journal/',
            'url'           => FL_MODULE_EXAMPLES_URL . 'modules/journal/',
            'editor_export' => true, // Defaults to true and can be omitted.
            'enabled'       => true, // Defaults to true and can be omitted.
        ));
    }
}

/**
 * Register the module and its form settings.
 */
FLBuilder::register_module('FLJoural', array(
    'general'       => array( // Tab
        'title'         => __('General', 'fl-builder'), // Tab title
        'sections'      => array( // Tab Sections
            'general'       => array( // Section
                'title'         => __('Post Setup', 'fl-builder'), // Section Title
                'fields'        => array( // Section Fields
                    'mntec_posts_type' => array(
                        'type'        => 'post-type',
                        'label'       => __('Select Post Type', 'fl-builder'),
                        'default'     => 'post'
                    ),
                    'mntec_posts_order' => array (
                        'type'          => 'select',
                        'label'         => __( 'Posts Order', 'fl-builder' ),
                        'default'       => 'DESC',
                        'options'       => array(
                            'DESC'      => __( 'Descending', 'fl-builder' ),
                            'ASC'      => __( 'Ascending', 'fl-builder' )
                        ),
                    ),
                    'mntec_posts_order_by' => array (
                        'type'          => 'select',
                        'label'         => __( 'Order By', 'fl-builder' ),
                        'default'       => 'date',
                        'options'       => array(
                            'date'      => __( 'Date', 'fl-builder' ),
                            'title'      => __( 'Title', 'fl-builder' ),
                            'rand'      => __( 'Random', 'fl-builder' )
                        ),
                    ),
                    'mntec_posts_style' => array (
                        'type'          => 'select',
                        'label'         => __( 'Posts Display Style', 'fl-builder' ),
                        'default'       => 'mntec-posts-cards',
                        'options'       => array(
                            'mntec-posts-carousel'      => __( 'Slider', 'fl-builder' ),
                            'mntec-posts-cards'      => __( 'Cards', 'fl-builder' ),
                            'mntec-posts-list'      => __( 'List', 'fl-builder' )
                        ),
                    ),
                    'mntec_posts_thumbnail' => array (
                        'type'          => 'select',
                        'label'         => __( 'Show Thumbnail?', 'fl-builder' ),
                        'default'       => 'mntec-posts-thumb-no',
                        'options'       => array(
                            'mntec-posts-thumb-yes'      => __( 'Yes', 'fl-builder' ),
                            'mntec-posts-thumb-no'      => __( 'No', 'fl-builder' )
                        ),
                    ),
                    'mntec_posts_thumbnail_size' => array (
                        'type'        => 'photo-sizes',
                        'label'       => __('Thumbnail Size', 'fl-builder'),
                        'default'     => 'card'  
                    ),
                    'mntec_posts_thumbnail_padding' => array (
                        'type'          => 'select',
                        'label'         => __( 'Thumbnail Padding', 'fl-builder' ),
                        'default'       => 'p-0',
                        'options'       => array(
                            'p-0'      => __( 'None', 'fl-builder' ),
                            'p-3'      => __( 'Small', 'fl-builder' ),
                            'p-5'      => __( 'Large', 'fl-builder' ),
                        ),
                    ),
                    'mntec_posts_content' => array (
                        'type'          => 'select',
                        'label'         => __( 'Content?', 'fl-builder' ),
                        'default'       => 'mntec-posts-thumb-no',
                        'options'       => array(
                            'mntec-posts-content-none'      => __( 'None', 'fl-builder' ),
                            'mntec-posts-content-excerpt'      => __( 'Excerpt', 'fl-builder' ),
                            'mntec-posts-content-full'      => __( 'Full Content', 'fl-builder' )
                        ),
                    ),
                    'mntec_posts_count' => array (
                        'type'         => 'unit',
                        'label'        => 'Number of Posts to Include',
                        'default'      => '4',
                    ),
                    'mntec_posts_audience' => array (
                        'type'        => 'suggest',
                        'label'       => __('Filter by Audiences', 'fl-builder'),
                        'action'      => 'fl_as_terms',
                        'data'        => 'audience',
                    ),
                    'mntec_posts_category' => array (
                        'type'        => 'suggest',
                        'label'       => __('Filter by Categories', 'fl-builder'),
                        'action'      => 'fl_as_terms',
                        'data'        => 'category',
                    ),
                    'mntec_posts_partner_type' => array (
                        'type'        => 'suggest',
                        'label'       => __('Filter by Partner Type', 'fl-builder'),
                        'action'      => 'fl_as_terms',
                        'data'        => 'partner_type',
                    ),
                    'mntec_posts_class_field' => array (
                        'type'        => 'text',
                        'label'       => __( 'Class', 'fl-builder'),
                        'default'     => '',
                        'description' => __('Add a class that is added to the wrapper of each item.', 'fl-builder') 
                    ),
                    'mntec_posts_id_field' => array (
                        'type'        => 'text',
                        'label'       => __( 'Unique ID', 'fl-builder'),
                        'default'     => '',
                        'description' => __('Only use if using a slider.', 'fl-builder') 
                    ),
                )
            )
        )
    )
));