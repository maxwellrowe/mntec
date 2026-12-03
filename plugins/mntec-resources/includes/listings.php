<?php
defined('ABSPATH') || exit;

/** Normalize Beaver Builder comma-separated IDs and request arrays. */
function mntec_resource_ids($value) {
    if (is_string($value)) { $value = explode(',', $value); }
    if (!is_array($value)) { return array(); }
    return array_values(array_unique(array_filter(array_map(function ($id) {
        return is_scalar($id) && ctype_digit((string) $id) ? absint($id) : 0;
    }, array_slice($value, 0, 100)))));
}

/** Fixed clauses and visitor clauses deliberately remain separate, even for the same taxonomy. */
function mntec_resources_query_args($fixed, $selected, $page = 1, $per_page = 12, $post_types = 'resource') {
    $tax_query = array('relation' => 'AND');
    foreach (array($fixed, $selected) as $filters) {
        foreach (mntec_resource_taxonomies() as $taxonomy => $label) {
            $ids = mntec_resource_ids(isset($filters[$taxonomy]) ? $filters[$taxonomy] : array());
            if ($ids) {
                $tax_query[] = array('taxonomy' => $taxonomy, 'field' => 'term_id', 'terms' => $ids, 'operator' => 'IN', 'include_children' => true);
            }
        }
    }
    return array(
        'post_type' => $post_types, 'post_status' => 'publish',
        'orderby' => array('modified' => 'DESC', 'ID' => 'DESC'),
        'posts_per_page' => max(1, min(48, (int) $per_page)), 'paged' => max(1, (int) $page),
        'ignore_sticky_posts' => true, 'tax_query' => count($tax_query) > 1 ? $tax_query : array(),
    );
}

function mntec_resource_terms($post_id, $taxonomy) {
    $terms = get_the_terms($post_id, $taxonomy);
    return is_array($terms) ? $terms : array();
}

function mntec_resource_term_links($post_id, $taxonomy, $linked = true) {
    $icons = array(
        'resource_category' => 'fa-hashtag', 'resource_type' => 'fa-tag',
        'grade_level' => 'fa-school', 'resource_source' => 'fa-file',
    );
    $icon = isset($icons[$taxonomy])
        ? '<span class="fas ' . esc_attr($icons[$taxonomy]) . ' mr-1" aria-hidden="true"></span>'
        : '';
    foreach (mntec_resource_terms($post_id, $taxonomy) as $term) {
        $style = '';
        $url = $linked ? get_term_link($term) : '';
        if ($taxonomy === 'audience' && function_exists('get_field')) {
            $color = get_field('color', 'term_' . $term->term_id);
            $color = is_string($color) ? sanitize_hex_color($color) : '';
            if ($color) {
                $hex = ltrim($color, '#');
                if (strlen($hex) === 3) { $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2]; }
                $channels = array_map(function ($channel) {
                    $value = hexdec($channel) / 255;
                    return $value <= 0.04045 ? $value / 12.92 : pow(($value + 0.055) / 1.055, 2.4);
                }, str_split($hex, 2));
                $luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
                $style = ' style="background-color:' . esc_attr($color) . ';color:' . ($luminance > 0.179 ? '#000' : '#fff') . ';--resource-audience-color:' . esc_attr($color) . ';"';
            }
            $landing = get_field('resources_landing_page', 'term_' . $term->term_id);
            if ($linked && is_string($landing) && esc_url($landing)) { $url = $landing; }
        }
        if ($linked && !is_wp_error($url) && $url) {
            echo '<a class="badge badge-light" href="' . esc_url($url) . '"' . $style . '>' . $icon . esc_html($term->name) . '</a> ';
        } else {
            echo '<span class="badge badge-light"' . $style . '>' . $icon . esc_html($term->name) . '</span> ';
        }
    }
}

function mntec_resource_card($post_id, $show_image = false) {
    $is_resource = get_post_type($post_id) === 'resource';
    $summary = $is_resource && function_exists('get_field') ? get_field('resource_introduction_and_summary', $post_id) : get_the_excerpt($post_id);
    ?>
    <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="card rounded-0 border-dark mntec-resource-card">
        <?php if ($show_image && has_post_thumbnail($post_id)) : ?>
            <div class="mntec-resource-image"><?php echo get_the_post_thumbnail($post_id, 'resource_feat', array('alt' => '', 'loading' => 'lazy')); ?></div>
        <?php endif; ?>
        <div class="card-body mntec-resource-card-body">
            <h2 class="h5 font-weight-bold"><?php echo esc_html(get_the_title($post_id)); ?></h2>
            <div class="mntec-resource-badges">
                <?php if ($is_resource) { mntec_resource_term_links($post_id, 'resource_category', false); mntec_resource_term_links($post_id, 'resource_type', false); mntec_resource_term_links($post_id, 'grade_level', false); }
                else { $type = get_post_type_object(get_post_type($post_id)); if ($type) { echo '<span class="badge badge-light">' . esc_html($type->labels->singular_name) . '</span>'; } } ?>
            </div>
            <?php if ($summary) : ?><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(strip_shortcodes($summary)), 24)); ?></p><?php endif; ?>
            <div class="mntec-resource-card-footer">
                <?php if ($is_resource) : ?><div class="mntec-resource-badges"><?php mntec_resource_term_links($post_id, 'resource_access', false); mntec_resource_term_links($post_id, 'resource_language', false); mntec_resource_term_links($post_id, 'resource_source', false); ?></div><?php endif; ?>
                <div class="mntec-resource-audiences"><?php mntec_resource_term_links($post_id, 'audience', false); ?></div>
                <time datetime="<?php echo esc_attr(get_post_modified_time('c', false, $post_id)); ?>">Updated <?php echo esc_html(get_the_modified_date(get_option('date_format'), $post_id)); ?></time>
            </div>
        </div>
    </a>
    <?php
}

/** Preserve other modules' GET state when submitting this module's form. */
function mntec_resources_hidden_inputs($values, $prefix = '', $depth = 0) {
    if ($depth > 4) { return; }
    foreach (array_slice($values, 0, 100, true) as $key => $value) {
        $name = $prefix === '' ? (string) $key : $prefix . '[' . $key . ']';
        if (is_array($value)) { mntec_resources_hidden_inputs($value, $name, $depth + 1); }
        elseif (is_scalar($value)) { echo '<input type="hidden" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '">'; }
    }
}

/** Preload the published, editor-scoped collection, independent of visitor filters. */
function mntec_resources_client_items($options) {
    $args = mntec_resources_query_args($options['fixed'], array(), 1, 12, 'resource');
    $args['posts_per_page'] = -1;
    $args['no_found_rows'] = true;
    $collection = new WP_Query($args);
    $items = array();
    foreach ($collection->posts as $resource) {
        $terms = array();
        foreach (mntec_resource_taxonomies() as $taxonomy => $label) {
            $ids = array();
            foreach (mntec_resource_terms($resource->ID, $taxonomy) as $term) {
                $ids[] = (int) $term->term_id;
                // Match WP's include_children behavior when a parent is selected.
                $ids = array_merge($ids, array_map('intval', get_ancestors($term->term_id, $taxonomy, 'taxonomy')));
            }
            $terms[$taxonomy] = array_values(array_unique($ids));
        }
        ob_start();
        mntec_resource_card($resource->ID, $options['show_image']);
        $html = ob_get_clean();
        $items[] = array(
            'id' => (int) $resource->ID,
            'title' => html_entity_decode(wp_strip_all_tags(get_the_title($resource->ID)), ENT_QUOTES, 'UTF-8'),
            'modified' => get_post_modified_time('U', true, $resource->ID),
            'terms' => $terms, 'html' => $html,
        );
    }
    return $items;
}

function mntec_resources_listing($options = array()) {
    $options = wp_parse_args($options, array('id' => 'resources', 'fixed' => array(), 'visible' => array_keys(mntec_resource_taxonomies()), 'per_page' => 12, 'show_image' => false, 'post_types' => 'resource', 'sort' => 'title'));
    $id = 'mntec-resources-' . sanitize_key($options['id']);
    $key = 'mr_' . sanitize_key($options['id']);
    $request = isset($_GET[$key]) && is_array($_GET[$key]) ? wp_unslash($_GET[$key]) : array();
    $client_items = $options['post_types'] === 'resource' ? mntec_resources_client_items($options) : null;
    $filter_terms = array();
    $allowed = array();
    $selected = array();
    foreach (array_intersect($options['visible'], array_keys(mntec_resource_taxonomies())) as $taxonomy) {
        $term_args = array('taxonomy' => $taxonomy, 'hide_empty' => true, 'orderby' => 'name', 'order' => 'ASC');
        if ($client_items !== null) {
            $used = array();
            foreach ($client_items as $item) { $used = array_merge($used, $item['terms'][$taxonomy]); }
            $fixed_ids = mntec_resource_ids(isset($options['fixed'][$taxonomy]) ? $options['fixed'][$taxonomy] : array());
            $used = array_values(array_diff(array_unique($used), $fixed_ids));
            // An empty include list means "all terms" in WP, so skip the query instead.
            $term_args['include'] = $used;
            $term_args['hide_empty'] = false;
            $terms = $used ? get_terms($term_args) : array();
        } else {
            $terms = get_terms($term_args);
        }
        if (is_wp_error($terms)) { $terms = array(); }
        $allowed[$taxonomy] = array_map('intval', wp_list_pluck($terms, 'term_id'));
        $selected[$taxonomy] = array_values(array_intersect(
            mntec_resource_ids(isset($request[$taxonomy]) ? $request[$taxonomy] : array()), $allowed[$taxonomy]
        ));
        if ($terms) { $filter_terms[$taxonomy] = $terms; }
    }
    $page = isset($request['page']) && is_scalar($request['page']) ? max(1, absint($request['page'])) : 1;
    $args = mntec_resources_query_args($options['fixed'], $selected, $page, $options['per_page'], $options['post_types']);
    $sorts = array('title' => 'Title: A–Z', 'title_desc' => 'Title: Z–A', 'modified' => 'Recently updated');
    $sort = isset($request['sort']) && is_string($request['sort']) && isset($sorts[$request['sort']]) ? $request['sort'] : 'title';
    $view = isset($request['view']) && $request['view'] === 'list' ? 'list' : 'grid';
    $orders = array('title' => array('title' => 'ASC', 'ID' => 'ASC'), 'title_desc' => array('title' => 'DESC', 'ID' => 'DESC'), 'modified' => array('modified' => 'DESC', 'ID' => 'DESC'));
    $args['orderby'] = $orders[$sort];
    $query = new WP_Query($args);
    // Clamp stale bookmarks after content removal, without dropping their filters.
    // WP_Query does not populate found_posts for an empty page, so count from page one.
    if ($page > 1 && !$query->post_count) {
        $args['paged'] = 1;
        $query = new WP_Query($args);
        $page = max(1, (int) $query->max_num_pages);
        if ($page > 1) {
            $args['paged'] = $page;
            $query = new WP_Query($args);
        }
    }
    $base_url = remove_query_arg($key);
    ?>
    <section class="mntec-resources" id="<?php echo esc_attr($id); ?>" data-filter-key="<?php echo esc_attr($key); ?>" aria-label="<?php echo esc_attr($options['post_types'] === 'resource' ? 'Resources' : 'Audience content'); ?>">
        <?php if ($filter_terms) : ?>
        <form method="get" action="<?php echo esc_url($base_url . '#' . $id); ?>" class="mntec-resource-filters">
            <div class="mntec-section-title mntec-section-title-font-size-small text-left mb-2">
                <h2><span class="p-0">Filter</span></h2>
            </div>
            <?php $other = wp_unslash($_GET); unset($other[$key]); mntec_resources_hidden_inputs($other); ?>
            <input type="hidden" name="<?php echo esc_attr($key . '[sort]'); ?>" value="<?php echo esc_attr($sort); ?>">
            <input type="hidden" name="<?php echo esc_attr($key . '[view]'); ?>" value="<?php echo esc_attr($view); ?>">
            <div class="mntec-resource-filter-groups">
            <?php foreach (mntec_resource_taxonomies() as $taxonomy => $label) :
                if (empty($filter_terms[$taxonomy])) { continue; }
                $terms = $filter_terms[$taxonomy];
                ?>
                <details class="mntec-resource-filter" data-taxonomy="<?php echo esc_attr($taxonomy); ?>" data-label="<?php echo esc_attr($label); ?>" <?php echo !empty($selected[$taxonomy]) ? 'open' : ''; ?>>
                    <summary><?php echo esc_html($label); ?><?php if (!empty($selected[$taxonomy])) { echo ' (' . count($selected[$taxonomy]) . ')'; } ?></summary>
                    <fieldset><legend class="screen-reader-text"><?php echo esc_html($label); ?></legend>
                    <?php foreach ($terms as $term) :
                        $input_id = $id . '-' . $taxonomy . '-' . $term->term_id;
                        $term_label = $term->name;
                        foreach ($taxonomy === 'resource_type' ? array() : get_ancestors($term->term_id, $taxonomy, 'taxonomy') as $parent_id) {
                            $parent = get_term($parent_id, $taxonomy);
                            if ($parent && !is_wp_error($parent)) { $term_label = $parent->name . ' / ' . $term_label; }
                        }
                        ?>
                        <label for="<?php echo esc_attr($input_id); ?>"><input id="<?php echo esc_attr($input_id); ?>" type="checkbox" name="<?php echo esc_attr($key . '[' . $taxonomy . '][]'); ?>" value="<?php echo esc_attr($term->term_id); ?>" <?php checked(in_array((int) $term->term_id, $selected[$taxonomy], true)); ?>> <?php echo esc_html($term_label); ?></label>
                    <?php endforeach; ?>
                    </fieldset>
                </details>
            <?php endforeach; ?>
            </div>
            <div class="mntec-resource-filter-actions"><noscript><button type="submit" class="btn btn-dark">Update results</button></noscript><a class="mntec-resource-reset" href="<?php echo esc_url($base_url . '#' . $id); ?>">Reset filters</a></div>
        </form>
        <?php endif; ?>
        <div class="mntec-resource-results" aria-busy="false">
        <div class="mntec-resource-loading" role="status" hidden><img class="mntec-resource-loading-icon" src="<?php echo esc_url(plugins_url('assets/resources-loading.svg', dirname(__DIR__) . '/mntec-resources.php')); ?>" width="40" height="42" alt="" aria-hidden="true"><span>Updating resources…</span></div>
        <div class="mntec-resource-results-content">
        <div class="mntec-resource-toolbar">
        <p class="mntec-resource-count" role="status"><?php echo esc_html(sprintf(_n('%s result', '%s results', $query->found_posts, 'mntec-resources'), number_format_i18n($query->found_posts))); ?></p>
        <form method="get" action="<?php echo esc_url($base_url . '#' . $id); ?>" class="mntec-resource-controls">
            <?php
            $control_state = wp_unslash($_GET); unset($control_state[$key]);
            $control_state[$key] = $selected;
            mntec_resources_hidden_inputs($control_state);
            ?>
            <label class="mb-0" for="<?php echo esc_attr($id . '-sort'); ?>">Sort</label>
            <select id="<?php echo esc_attr($id . '-sort'); ?>" name="<?php echo esc_attr($key . '[sort]'); ?>" class="custom-select custom-select-sm mntec-resource-sort">
                <?php foreach ($sorts as $value => $label) : ?>
                <option value="<?php echo esc_attr($value); ?>" <?php selected($sort, $value); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
            <div class="btn-group" role="group" aria-label="Results view">
                <?php foreach (array('grid' => 'fa-th-large', 'list' => 'fa-list') as $mode => $icon) : ?>
                <button type="submit" class="btn btn-sm btn-outline-dark mntec-resource-view" name="<?php echo esc_attr($key . '[view]'); ?>" value="<?php echo esc_attr($mode); ?>" aria-label="<?php echo esc_attr(ucfirst($mode) . ' view'); ?>" aria-pressed="<?php echo $view === $mode ? 'true' : 'false'; ?>"><span class="fas <?php echo esc_attr($icon); ?>" aria-hidden="true"></span></button>
                <?php endforeach; ?>
            </div>
        </form>
        </div>
        <?php if ($query->have_posts()) : ?>
            <div class="mntec-resource-grid<?php echo $view === 'list' ? ' mntec-resource-list' : ''; ?>"><?php while ($query->have_posts()) { $query->the_post(); mntec_resource_card(get_the_ID(), $options['show_image']); } ?></div>
        <?php else : ?><p class="mntec-resource-empty">No results match these filters. Try changing your selections.</p><?php endif; ?>
        <?php if ($query->max_num_pages > 1) : ?>
            <nav class="mntec-resource-pagination" aria-label="Results pages">
            <?php
                $pagination_state = $selected;
                $pagination_state['sort'] = $sort;
                $pagination_state['view'] = $view;
                $pagination_state['page'] = 999999999;
                $pagination_url = add_query_arg($key, $pagination_state, $base_url);
                echo wp_kses_post(paginate_links(array(
                    'base' => str_replace('999999999', '%#%', $pagination_url), 'format' => '',
                    'current' => $page, 'total' => $query->max_num_pages, 'add_args' => false,
                    'add_fragment' => '#' . $id, 'prev_text' => 'Previous', 'next_text' => 'Next',
                )));
            ?>
            </nav>
        <?php endif; wp_reset_postdata(); ?>
        </div>
        </div>
        <?php if ($options['post_types'] === 'resource') : ?>
        <script type="application/json" class="mntec-resource-client-data"><?php
            echo wp_json_encode(array(
                'items' => $client_items,
                'allowed' => $allowed,
                'perPage' => $args['posts_per_page'],
                'visible' => array_keys($selected),
                'selected' => $selected, 'sort' => $sort, 'view' => $view, 'page' => $page,
            ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        ?></script>
        <?php endif; ?>
    </section>
    <?php
}

function mntec_resources_related($post_id) {
    $audiences = wp_list_pluck(mntec_resource_terms($post_id, 'audience'), 'term_id');
    if (!$audiences) { return; }
    $args = mntec_resources_query_args(array('audience' => $audiences), array(), 1, 4);
    $args['post__not_in'] = array($post_id);
    $args['no_found_rows'] = true;
    $query = new WP_Query($args);
    if ($query->have_posts()) {
        echo '<section class="mntec-resource-related"><h2>Related Resources</h2><div class="mntec-resource-grid">';
        while ($query->have_posts()) { $query->the_post(); mntec_resource_card(get_the_ID()); }
        echo '</div></section>';
    }
    wp_reset_postdata();
}
