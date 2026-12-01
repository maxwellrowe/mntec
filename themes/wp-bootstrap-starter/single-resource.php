<?php
/** Resource details, public metadata, files, and audience-related resources. */
get_header(); ?>
<section id="primary" class="content-area col-sm-12">
    <main id="main" class="site-main mntec-resource-single">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="mntec-resource-single-layout">
                <aside aria-label="Resource details">
                    <?php if (has_post_thumbnail()) { the_post_thumbnail('resource_feat', array('class' => 'mntec-resource-single-image')); } ?>
                    <div class="mntec-resource-dates">
                        <div>Published <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date(get_option('date_format'))); ?></time></div>
                        <div>Updated <time datetime="<?php echo esc_attr(get_the_modified_date('c')); ?>"><?php echo esc_html(get_the_modified_date(get_option('date_format'))); ?></time></div>
                    </div>
                    <?php if (function_exists('mntec_resource_taxonomies')) : ?>
                    <dl class="mntec-resource-metadata">
                        <?php foreach (mntec_resource_taxonomies() as $taxonomy => $label) :
                            if (!mntec_resource_terms(get_the_ID(), $taxonomy)) { continue; } ?>
                            <dt><?php echo esc_html($label); ?></dt>
                            <dd><?php mntec_resource_term_links(get_the_ID(), $taxonomy); ?></dd>
                        <?php endforeach; ?>
                    </dl>
                    <?php endif; ?>
                    <?php
                    $files = function_exists('get_field') ? get_field('resource_files') : array();
                    $links = array();
                    foreach ((array) $files as $file) {
                        if (!is_array($file)) { continue; }
                        $upload = isset($file['file_upload']) ? $file['file_upload'] : '';
                        if (is_array($upload)) { $upload = isset($upload['url']) ? $upload['url'] : ''; }
                        $url = $upload ? $upload : (isset($file['link_to_external_file']) ? $file['link_to_external_file'] : '');
                        if (!is_string($url) || !preg_match('#^https?://#i', $url) || !esc_url($url)) { continue; }
                        $links[] = array('url' => $url, 'label' => !empty($file['file_name']) ? $file['file_name'] : ($upload ? 'Download file' : 'Visit resource'), 'type' => $upload ? 'File' : 'External link');
                    }
                    if ($links) : ?>
                        <h2 class="h5">Resource Files &amp; Links</h2>
                        <ul class="mntec-resource-files">
                            <?php foreach ($links as $link) : ?>
                                <li><a href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['label']); ?></a><small><?php echo esc_html($link['type']); ?></small></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </aside>
                <div class="mntec-resource-summary">
                    <?php if (function_exists('get_field')) { echo wp_kses_post(get_field('resource_introduction_and_summary')); } ?>
                </div>
            </div>
        </article>
        <?php if (function_exists('mntec_resources_related')) { mntec_resources_related(get_the_ID()); } ?>
    <?php endwhile; ?>
    </main>
</section>
<?php get_footer(); ?>
