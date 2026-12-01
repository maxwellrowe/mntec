<?php
/** Shared layout for resource taxonomy archives and mixed-content audiences. */
get_header();
$term = get_queried_object();
?>
<section id="primary" class="content-area col-sm-12">
    <main id="main" class="site-main mntec-resource-archive">
        <?php if (term_description()) : ?><div class="mb-4"><?php echo wp_kses_post(term_description()); ?></div><?php endif; ?>
        <?php if (function_exists('mntec_resources_listing') && $term instanceof WP_Term) :
            $audience = $term->taxonomy === 'audience';
            $types = 'resource';
            if ($audience) {
                $types = array_values(array_filter(get_taxonomy('audience')->object_type, function ($type) {
                    $object = get_post_type_object($type);
                    return $object && $object->publicly_queryable;
                }));
                // Preserve curated audience destinations alongside the aggregate archive.
                if (function_exists('get_field')) {
                    foreach (array('audience_landing_page' => 'Audience overview', 'resources_landing_page' => 'Resources for this audience') as $field => $label) {
                        $link = get_field($field, 'term_' . $term->term_id);
                        if (is_string($link) && $link && untrailingslashit($link) !== untrailingslashit(get_term_link($term))) {
                            echo '<p><a href="' . esc_url($link) . '">' . esc_html($label) . '</a></p>';
                        }
                    }
                }
            }
            mntec_resources_listing(array(
                'id' => 'archive-' . $term->term_id,
                'fixed' => array($term->taxonomy => array($term->term_id)),
                'visible' => $audience ? array() : array_values(array_diff(array_keys(mntec_resource_taxonomies()), array($term->taxonomy))),
                'post_types' => $types, 'per_page' => 12,
            ));
        else :
            // A usable archive remains if the functionality plugin is temporarily inactive.
            while (have_posts()) { the_post(); get_template_part('template-parts/content', get_post_format()); }
            the_posts_navigation();
        endif; ?>
    </main>
</section>
<?php get_footer(); ?>
