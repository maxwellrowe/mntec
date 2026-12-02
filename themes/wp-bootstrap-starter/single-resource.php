<?php
/** Resource links and summary, grouped metadata, and related resources. */
get_header(); ?>
<section id="primary" class="content-area col-sm-12">
    <main id="main" class="site-main mntec-resource-single container py-4 py-lg-5">
    <?php while (have_posts()) : the_post();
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
        $summary = function_exists('get_field') ? get_field('resource_introduction_and_summary') : '';
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="row">
                <div class="col-12 mb-4">
                    <?php if ($links) : ?>
                    <section class="mntec-resource-downloads mb-4" aria-labelledby="resource-links-title">
                        <h2 id="resource-links-title" class="h4 font-weight-bold mb-3">Resource Files &amp; Links</h2>
                        <div class="list-group">
                            <?php foreach ($links as $link) : ?>
                            <a href="<?php echo esc_url($link['url']); ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3 p-md-4">
                                <span class="mr-3">
                                    <span class="d-block font-weight-bold"><?php echo esc_html($link['label']); ?></span>
                                    <small class="d-block text-muted mt-1"><?php echo esc_html($link['type'] === 'File' ? 'Open file' : 'Visit resource'); ?></small>
                                </span>
                                <span class="mntec-resource-link-arrow" aria-hidden="true">&rarr;</span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    <?php if ($summary) : ?>
                    <section aria-labelledby="resource-about-title">
                        <h2 id="resource-about-title" class="h4 font-weight-bold mb-3">About this resource</h2>
                        <div class="mntec-resource-summary"><?php echo wp_kses_post($summary); ?></div>
                    </section>
                    <?php endif; ?>
                </div>
                <aside class="col-12" aria-labelledby="resource-details-title">
                    <div class="mntec-resource-details p-3 p-md-4">
                        <?php if (has_post_thumbnail()) { the_post_thumbnail('resource_feat', array('class' => 'mntec-resource-single-image img-fluid')); } ?>
                        <h2 id="resource-details-title" class="h5 font-weight-bold mb-3">Resource details</h2>
                        <p class="mntec-resource-dates mb-3">Updated <time datetime="<?php echo esc_attr(get_the_modified_date('c')); ?>"><?php echo esc_html(get_the_modified_date(get_option('date_format'))); ?></time></p>
                        <?php if (function_exists('mntec_resource_taxonomies')) : ?>
                        <dl class="mntec-resource-metadata row mb-0">
                            <?php foreach (mntec_resource_taxonomies() as $taxonomy => $label) :
                                if (!mntec_resource_terms(get_the_ID(), $taxonomy)) { continue; } ?>
                                <div class="col-12 col-sm-6 col-lg-3 mb-3">
                                    <dt><?php echo esc_html($label); ?></dt>
                                    <dd><?php mntec_resource_term_links(get_the_ID(), $taxonomy); ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                        <?php endif; ?>
                    </div>
                </aside>
            </div>
        </article>
        <?php if (function_exists('mntec_resources_related')) { mntec_resources_related(get_the_ID()); } ?>
    <?php endwhile; ?>
    </main>
</section>
<?php get_footer(); ?>
