<?php
/** Legacy Resources page template uses the same collection as the new module. */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="entry-content">
        <?php
        the_content();
        if (function_exists('mntec_resources_listing')) {
            mntec_resources_listing(array('id' => 'page-' . get_the_ID(), 'sort' => 'title'));
        } else {
            $resources = new WP_Query(array('post_type' => 'resource', 'posts_per_page' => 12, 'orderby' => array('title' => 'ASC', 'ID' => 'ASC'), 'paged' => max(1, get_query_var('paged'))));
            echo '<div class="row">';
            while ($resources->have_posts()) { $resources->the_post(); get_template_part('template-parts/resource', 'card'); }
            echo '</div>';
            echo wp_kses_post(paginate_links(array('total' => $resources->max_num_pages)));
            wp_reset_postdata();
        }
        ?>
    </div>
</article>
