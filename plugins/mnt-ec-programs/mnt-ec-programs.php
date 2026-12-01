<?php
/**
 * Plugin Name: MNT EC Programs
 * Description: This is a simple WordPress plugin.
 * Version: 1.1.1
 * Author: Ifox Solutions
 */

defined('ABSPATH') || exit;
require_once __DIR__ . '/includes/community-of-practice.php';

/* Admin Form Design css */
function enqueue_admin_styles() {
    wp_enqueue_style('admin-custom-style', plugin_dir_url(__FILE__) . 'assets/css/custom-style.css');
}
add_action('admin_enqueue_scripts', 'enqueue_admin_styles');


/* Front-End Design css */
function enqueue_plugin_scripts() {
	wp_enqueue_style('shortcode-style', plugin_dir_url(__FILE__) . 'assets/css/shortcode.css', array(), '1.1.1');
}
add_action('wp_enqueue_scripts', 'enqueue_plugin_scripts');


/* Create New Custom Post Type "MNT EC Programs" */
function ifox_mnt_ec_programs() {
    $supports = array(
        'title',
        'editor',
        'author',
        'thumbnail',
        'custom-fields',
        'revisions',
    );

    $labels = array(
        'name' => _x('MNT EC Programs', 'plural'), // Fixed the label for the post type
        'singular_name' => _x('MNT EC Program', 'singular'),
        'menu_name' => _x('MNT EC Programs', 'admin menu'),
        'name_admin_bar' => _x('MNT EC Program', 'admin bar'),
        'add_new' => _x('Add New MNT EC Program', 'add new'),
        'add_new_item' => __('Add New MNT EC Program'),
        'new_item' => __('New MNT EC Program'),
        'edit_item' => __('Edit MNT EC Program'),
        'view_item' => __('View MNT EC Program'),
        'all_items' => __('All MNT EC Programs'),
        'search_items' => __('Search MNT EC Programs'),
        'not_found' => __('No MNT EC Programs found.'),
    );

    $args = array(
        'supports' => $supports,
        'labels' => $labels,
        'public' => true,
		'menu_position' => 5,
		'menu_icon' => 'dashicons-book',
        'publicly_queryable' => true,
        'rewrite' => array('slug' => 'mnt-ec-programs'),
        'has_archive' => true,
        'hierarchical' => false,
		'taxonomies' => array('program-type', 'industries', 'minority-designation', 'public-private', 'community-of-practice'),
		'show_ui' => true,
        'show_in_menu' => true,
        'show_in_nav_menus' => true,
        'show_in_admin_bar' => true,
    );

    register_post_type('mnt-ec-programs', $args);

    register_taxonomy('program-type', 'mnt-ec-programs', array(
        'hierarchical' => true,
        'labels' => array(
			'name' => _x( 'Program Type', 'taxonomy general name' ),
			'singular_name' => _x( 'Program Type', 'taxonomy singular name' ),
			'search_items' =>  __( 'Search Program Type' ),
			'all_items' => __( 'All Program Type' ),
			'parent_item' => __( 'Parent Program Type' ),
			'parent_item_colon' => __( 'Parent Program Type:' ),
			'edit_item' => __( 'Edit Program Type' ),
			'update_item' => __( 'Update Program Type' ),
			'add_new_item' => __( 'Add New Program Type' ),
			'new_item_name' => __( 'New Program Type Name' ),
			'menu_name' => __( 'Program Type' ),
		),
		'query_var' => true,
        'rewrite' => array('slug' => 'program-type')
    ));
	register_taxonomy('industries', 'mnt-ec-programs', array(
        'hierarchical' => true,
        'labels' => array(
			'name' => _x( 'Industries', 'taxonomy general name' ),
			'singular_name' => _x( 'Industries', 'taxonomy singular name' ),
			'search_items' =>  __( 'Search Industries' ),
			'all_items' => __( 'All Industries' ),
			'parent_item' => __( 'Parent Industries' ),
			'parent_item_colon' => __( 'Parent Industries:' ),
			'edit_item' => __( 'Edit Industries' ),
			'update_item' => __( 'Update Industries' ),
			'add_new_item' => __( 'Add New Industries' ),
			'new_item_name' => __( 'New Industries Name' ),
			'menu_name' => __( 'Industries' ),
		),
		'query_var' => true,
		'show_ui' => true,
		'show_in_rest' => true,
        'rewrite' => array('slug' => 'industries')
    ));
	register_taxonomy('minority-designation', 'mnt-ec-programs', array(
        'hierarchical' => true,
        'labels' => array(
			'name' => _x( 'Minority Designation', 'taxonomy general name' ),
			'singular_name' => _x( 'Minority Designation', 'taxonomy singular name' ),
			'search_items' =>  __( 'Search Minority Designation' ),
			'all_items' => __( 'All Minority Designation' ),
			'parent_item' => __( 'Parent Minority Designation' ),
			'parent_item_colon' => __( 'Parent Minority Designation:' ),
			'edit_item' => __( 'Edit Minority Designation' ),
			'update_item' => __( 'Update Minority Designation' ),
			'add_new_item' => __( 'Add New Minority Designation' ),
			'new_item_name' => __( 'New Minority Designation Name' ),
			'menu_name' => __( 'Minority Designation' ),
		),
		'query_var' => true,
        'rewrite' => array('slug' => 'minority-designation')
    ));
	register_taxonomy('public-private', 'mnt-ec-programs', array(
        'hierarchical' => true,
        'labels' => array(
			'name' => _x( 'Public v Private', 'taxonomy general name' ),
			'singular_name' => _x( 'Public v Private', 'taxonomy singular name' ),
			'search_items' =>  __( 'Search Public v Private' ),
			'all_items' => __( 'All Public v Private' ),
			'parent_item' => __( 'Parent Public v Private' ),
			'parent_item_colon' => __( 'Parent Public v Private:' ),
			'edit_item' => __( 'Edit Public v Private' ),
			'update_item' => __( 'Update Public v Private' ),
			'add_new_item' => __( 'Add New Public v Private' ),
			'new_item_name' => __( 'New Public v Private Name' ),
			'menu_name' => __( 'Public v Private' ),
		),
		'query_var' => true,
        'rewrite' => array('slug' => 'public-private')
    ));
}
add_action('init', 'ifox_mnt_ec_programs');

/* Custom Meta Box */
function wpse_add_custom_meta_box_2() {
	add_meta_box('Listing_meta_box', 'Listing', 'show_listing_meta_box', 'mnt-ec-programs', 'normal', 'default');
    add_meta_box('school_meta_box', 'School info', 'show_school_meta_box', 'mnt-ec-programs', 'normal', 'default');
    add_meta_box('location_meta_box', 'Location info', 'show_location_meta_box', 'mnt-ec-programs', 'normal', 'default');
}
add_action('add_meta_boxes', 'wpse_add_custom_meta_box_2');

/* show_listing_meta_box function */
function show_listing_meta_box($post) {

	$listing_options = array('Programs', 'Industry');
	$partner_options = array('Yes', 'No');

    /* Retrieve the existing listing meta value (if any) */
	$wpse_listing_value = get_post_meta($post->ID, 'wpse_listing_value', true);
	$wpse_partner_value = get_post_meta($post->ID, 'wpse_partner_value', true);
?>
    <!-- Output the HTML for the Listing meta box -->
	<div class="field-main-div">
		<div class="single-div">
            <div class="label-div">
				<label for="wpse_listing_value">Listing Type:</label>
			</div>
            <div class="field-div">
                <select name="wpse_listing_value" id="wpse_listing_value">
                    <?php
                    foreach ($listing_options as $option) {
                        $selected = ($wpse_listing_value == $option) ? 'selected' : '';
                        echo '<option value="' . esc_attr($option) . '" ' . $selected . '>' . esc_html($option) . '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>
		<div class="single-div">
			<div class="label-div">
				<label for="wpse_partner_value">Educational Partner or Industry Partner:</label>
			</div>
            <div class="field-div">
                <select name="wpse_partner_value" id="wpse_partner_value">
                    <?php
                    foreach ($partner_options as $option) {
                        $selected = ($wpse_partner_value == $option) ? 'selected' : '';
                        echo '<option value="' . esc_attr($option) . '" ' . $selected . '>' . esc_html($option) . '</option>';
                    }
                    ?>
                </select>
            </div>
		</div>
	</div>

<?php
}

/* show_school_meta_box function */
function show_school_meta_box($post) {

	/* Retrieve the existing school meta value (if any) */
	$wpse_campus_building_name = get_post_meta($post->ID, 'wpse_campus_building_name', true);
	$wpse_years = get_post_meta($post->ID, 'wpse_years', true);
    wp_nonce_field(basename(__FILE__), 'wpse_our_nonce');
?>
	<!-- Output the HTML for the school meta box -->
    <div class="field-main-div">
		<div class="single-div">
            <div class="label-div">
                <label for="wpse_campus_building_name">Campus/Building Name:</label>
            </div>
            <div class="field-div">
                <input type="text" name="wpse_campus_building_name" id="wpse_campus_building_name" value="<?php echo esc_attr($wpse_campus_building_name); ?>">
            </div>
        </div>
        <div class="single-div">
			<div class="label-div">
				<label for="wpse_years">Years:</label>
			</div>
			<div class="field-div">
				<input type="text" name="wpse_years" id="wpse_years" value="<?php echo esc_attr($wpse_years); ?>">
			</div>
		</div>
    </div>

<?php
}

/* show_location_meta_box function */
function show_location_meta_box($post) {

    /* Retrieve the existing location meta value (if any) */
    $wpse_address = get_post_meta($post->ID, 'wpse_address', true);
    $wpse_address_2 = get_post_meta($post->ID, 'wpse_address_2', true);
	$wpse_city = get_post_meta($post->ID, 'wpse_city', true);
	$wpse_state = get_post_meta($post->ID, 'wpse_state', true);
	$wpse_zip_code = get_post_meta($post->ID, 'wpse_zip_code', true);
	$wpse_phone_number = get_post_meta($post->ID, 'wpse_phone_number', true);
	$wpse_website = get_post_meta($post->ID, 'wpse_website', true);
	$wpse_lat = get_post_meta($post->ID, 'wpse_lat', true);
	$wpse_long = get_post_meta($post->ID, 'wpse_long', true);
?>
    <!-- Output the HTML for the Location meta box -->
	<div class="field-main-div">
		<div class="single-div">
            <div class="label-div">
                <label for="wpse_address">Address:</label>
            </div>
            <div class="field-div">
                <input type="text" name="wpse_address" id="wpse_address" value="<?php echo esc_attr($wpse_address); ?>">
            </div>
        </div>
        <div class="single-div">
            <div class="label-div">
                <label for="wpse_address_2">Address 2:</label>
            </div>
            <div class="field-div">
                <input type="text" name="wpse_address_2" id="wpse_address_2" value="<?php echo esc_attr($wpse_address_2); ?>">
            </div>
        </div>
		<div class="single-div">
			<div class="label-div">
				<label for="wpse_city">City:</label>
			</div>
			<div class="field-div">
				<input type="text" name="wpse_city" id="wpse_city" value="<?php echo esc_attr($wpse_city); ?>">
			</div>
		</div>
		<div class="single-div">
            <div class="label-div">
                <label for="wpse_state">State:</label>
            </div>
            <div class="field-div">
                <input type="text" name="wpse_state" id="wpse_state" value="<?php echo esc_attr($wpse_state); ?>">
            </div>
        </div>
		<div class="single-div">
			<div class="label-div">
				<label for="wpse_zip_code">Zip Code:</label>
			</div>
			<div class="field-div">
				<input type="text" name="wpse_zip_code" id="wpse_zip_code" value="<?php echo esc_attr($wpse_zip_code); ?>">
			</div>
		</div>
		<div class="single-div">
			<div class="label-div">
				<label for="wpse_phone_number">Phone Number:</label>
			</div>
			<div class="field-div">
				<input type="text" name="wpse_phone_number" id="wpse_phone_number" value="<?php echo esc_attr($wpse_phone_number); ?>">
			</div>
		</div>
		<div class="single-div">
			<div class="label-div">
				<label for="wpse_website">Website</label>
			</div>
			<div class="field-div">
				<input type="text" name="wpse_website" id="wpse_website" value="<?php echo esc_attr($wpse_website); ?>">
			</div>
		</div>
		<div class="single-div">
			<div class="label-div">
				<label for="wpse_lat">Lat</label>
			</div>
			<div class="field-div">
				<input type="text" name="wpse_lat" id="wpse_lat" value="<?php echo esc_attr($wpse_lat); ?>">
			</div>
		</div>
		<div class="single-div">
			<div class="label-div">
				<label for="wpse_long">Long</label>
			</div>
			<div class="field-div">
				<input type="text" name="wpse_long" id="wpse_long" value="<?php echo esc_attr($wpse_long); ?>">
			</div>
		</div>
	</div>

<?php
}

/* wpse_save_meta_fields function*/
function wpse_save_meta_fields($post_id) {

	if (defined('DOING_AUTOSAVE') || wp_is_post_revision($post_id)){
        return $post_id;
	}
    if (!isset($_POST['wpse_our_nonce']) || !wp_verify_nonce($_POST['wpse_our_nonce'], basename(__FILE__))){
        return $post_id;
	}
    if ('mnt-ec-programs' != $_POST['post_type']){
        return $post_id;
	}
    if (!current_user_can('edit_post', $post_id)){
        return $post_id;
	}

	/* Save the "School Info" fields */
	$school_fields = array(
		'wpse_campus_building_name',
		'wpse_years',
    );
    foreach ($school_fields as $field) {
        if (isset($_POST[$field])) {
			$wpse_campus_building_name = sanitize_text_field($_POST['wpse_campus_building_name']);
			update_post_meta($post_id, 'wpse_campus_building_name', $wpse_campus_building_name);

			$wpse_years = sanitize_text_field($_POST['wpse_years']);
			update_post_meta($post_id, 'wpse_years', $wpse_years);
        }
    }

	/* Save the "Location Info" fields */
    $location_fields = array(
		'wpse_address',
		'wpse_address_2',
		'wpse_city',
		'wpse_state',
		'wpse_zip_code',
		'wpse_phone_number',
		'wpse_website',
		'wpse_lat',
		'wpse_long',
    );
    foreach ($location_fields as $field) {
        if (isset($_POST[$field])) {
            $wpse_address = sanitize_text_field($_POST['wpse_address']);
			update_post_meta($post_id, 'wpse_address', $wpse_address);

			$wpse_address_2 = sanitize_text_field($_POST['wpse_address_2']);
			update_post_meta($post_id, 'wpse_address_2', $wpse_address_2);

			$wpse_city = sanitize_text_field($_POST['wpse_city']);
			update_post_meta($post_id, 'wpse_city', $wpse_city);

			$wpse_state = sanitize_text_field($_POST['wpse_state']);
			update_post_meta($post_id, 'wpse_state', $wpse_state);

			$wpse_zip_code = sanitize_text_field($_POST['wpse_zip_code']);
			update_post_meta($post_id, 'wpse_zip_code', $wpse_zip_code);

			$wpse_phone_number = sanitize_text_field($_POST['wpse_phone_number']);
			update_post_meta($post_id, 'wpse_phone_number', $wpse_phone_number);

			$wpse_website = sanitize_text_field($_POST['wpse_website']);
			update_post_meta($post_id, 'wpse_website', $wpse_website);

			$wpse_lat = sanitize_text_field($_POST['wpse_lat']);
			update_post_meta($post_id, 'wpse_lat', $wpse_lat);

			$wpse_long = sanitize_text_field($_POST['wpse_long']);
			update_post_meta($post_id, 'wpse_long', $wpse_long);
        }
    }

	/* Save the "Listing" fields */
    $listing_fields = array(
		'wpse_listing_value',
		'wpse_partner_value',
    );
    foreach ($listing_fields as $field) {
        if (isset($_POST[$field])) {
			$wpse_listing_value = sanitize_text_field($_POST['wpse_listing_value']);
			update_post_meta($post_id, 'wpse_listing_value', $wpse_listing_value);

			$wpse_partner_value = sanitize_text_field($_POST['wpse_partner_value']);
			update_post_meta($post_id, 'wpse_partner_value', $wpse_partner_value);
        }
    }
}
add_action('save_post', 'wpse_save_meta_fields');


/* MNT_EC_Programs shortcode */
function mnt_ec_programs_shortcode($atts) {

    $output = '<div class="main-title-div">';
	$output .= '<div class="main-title-div-left">';
    $output .= '<div class="listing-div">';
    $output .= '<h2>All Listings</h2>';
    $output .= '</div>';
    $output .= '<div class="industry">';
    $output .= '<div class="icon-div"><i class="fa fa-industry" aria-hidden="true"></i></div>';
    $output .= '<div class="industry-title"><p>Industry</p></div>';
    $output .= '</div>';
    $output .= '<div class="industry-partner">';
    $output .= '<div class="icon-div"> <i class="fa fa-industry" aria-hidden="true"> </i> </div>';
    $output .= '<div class="industry-title"><p>Industry Partner</p></div>';
    $output .= '</div>';
    $output .= '<div class="industry">';
    $output .= '<div class="icon-div"><i class="fa fa-graduation-cap" aria-hidden="true"></i></div>';
    $output .= '<div class="industry-title"><p>School</p></div>';
    $output .= '</div>';
    $output .= '<div class="industry-partner">';
    $output .= '<div class="icon-div"><i class="fa fa-graduation-cap" aria-hidden="true"></i></div>';
    $output .= '<div class="industry-title"><p>School Partner</p></div>';
    $output .= '</div>';
	$output .= '</div>';

    /* Output the search form without the "Search" button */
	$output .= '<div class="main-title-div-right">';
    $output .= '<div class="search-form">';
    $output .= '<div class="search-input">';
    $output .= '<input type="text" onkeyup="myListFunction()" name="search" id="autocomplete-search" title="Type in a Schools/Industry name" placeholder="Search Schools/ Industry…">';
    $output .= '<i class="fa fa-search" aria-hidden="true"></i>';
    $output .= '</div>';
    $output .= '</div>';
	$output .= '</div>';

    $output .= '</div>';

	$args = mnt_ec_program_query_args();

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        $output .= '<ul class="listing-ul" id="listing_UL">';
        while ($query->have_posts()) {
            $query->the_post();

            /* Your existing code to display program details */
			$post_id = get_the_ID();
            $wpse_address = get_post_meta(get_the_ID(), 'wpse_address', true);
			$wpse_address_2 = get_post_meta(get_the_ID(), 'wpse_address_2', true);
            $wpse_city = get_post_meta(get_the_ID(), 'wpse_city', true);
            $wpse_state = get_post_meta(get_the_ID(), 'wpse_state', true);
            $wpse_zip_code = get_post_meta(get_the_ID(), 'wpse_zip_code', true);
            $wpse_website = get_post_meta(get_the_ID(), 'wpse_website', true);
            $wpse_phone_number = get_post_meta(get_the_ID(), 'wpse_phone_number', true);

			$address = "";
			if ($wpse_address != '') {
                $address .= esc_html($wpse_address);
            }
			if ($wpse_address_2 != '') {
                $address .= ' '.esc_html($wpse_address_2);
            }
			if ($wpse_city != '') {
                $address .= '<br>'.esc_html($wpse_city);
            }
			if ($wpse_state != '') {
                $address .= ', '.esc_html($wpse_state);
            }
			if ($wpse_zip_code != '') {
                $address .= ', '.esc_html($wpse_zip_code);
            }

			$wpse_listing_value = get_post_meta(get_the_ID(), 'wpse_listing_value', true);
			$wpse_partner_value = get_post_meta(get_the_ID(), 'wpse_partner_value', true);

			$program_type_data = get_the_terms(get_the_ID(), 'program-type');
			$program_type = array();
			if ($program_type_data && !is_wp_error($program_type_data)) {
				foreach ($program_type_data as $term_single) {
					$program_type[] = $term_single->name;
				}
			}
			$minority_designation_data = get_the_terms(get_the_ID(), 'minority-designation');
			$minority_designation = array();
			if ($minority_designation_data && !is_wp_error($minority_designation_data)) {
				foreach ($minority_designation_data as $term_single) {
					$minority_designation[] = $term_single->name;
				}
			}
			$industries_data = get_the_terms(get_the_ID(), 'industries');
			$industries = array();
			if ($industries_data && !is_wp_error($industries_data)) {
				foreach ($industries_data as $term_single) {
					$industries[] = $term_single->name;
				}
			}
			$public_private_data = get_the_terms(get_the_ID(), 'public-private');
			$public_private = array();
			if ($public_private_data && !is_wp_error($public_private_data)) {
				foreach ($public_private_data as $term_single) {
					$public_private[] = $term_single->name;
				}
			}

			$output .= '<li class="listing-li">';
			$output .= '<a class="accordion-toggle" href="#" id="list_map_'.$post_id.'"><span class="accordion-title">';

			if (!empty($wpse_listing_value) && $wpse_listing_value === 'Programs') {
				if ($wpse_partner_value === 'Yes') {
					$output .= '<i class="fa fa-graduation-cap partner" aria-hidden="true"></i>';
				} else {
					$output .= '<i class="fa fa-graduation-cap not-partner" aria-hidden="true"></i>';
				}
			}
			elseif ($wpse_listing_value === 'Industry') {
				if ($wpse_partner_value === 'Yes') {
					$output .= '<i class="fa fa-industry partner" aria-hidden="true"></i>';
				} else {
					$output .= '<i class="fa fa-industry not-partner" aria-hidden="true"></i>';
				}
			}

			$output .= get_the_title();
			$output .= '</span>';

			$content = '';
			if (!empty($wpse_listing_value) && $wpse_listing_value === 'Programs') {
				if (is_array($program_type) && !empty($program_type)) {
					$content .= implode(', ', $program_type);
				}
			}
			elseif ($wpse_listing_value === 'Industry') {
				if (is_array($industries) && !empty($industries)) {
					$content .= implode(', ', $industries);
				}
			}

			$output .= '<span class="mnt-ec-listing-labels">';
			$output .= mnt_ec_community_labels($post_id);
			if (!empty($content)) {
				$output .= '<span class="additional-label">' . esc_html($content) . '</span>';
			}
			$output .= '</span>';

			$output .= '</a>';

            $output .= '<div class="accordion-content">';

            if ($address != '') {
                $output .= ' <div class="icon-div"> <i class="fa fa-map-marker" aria-hidden="true"> </i> <p class="address"> '.$address.'</p> </div>';
            }

            if ($wpse_website != '') {
                $output .= '<p class="address"> <i class="fa fa-globe" aria-hidden="true"></i><a href="'.esc_html($wpse_website).'" target="_blank" style="display: inline; padding: 0;">'.esc_html($wpse_website).'</a></p>';
            }

            if ($wpse_phone_number != '') {
                $output .= '<p class="address"> <i class="fa fa-phone" aria-hidden="true"></i>'.esc_html($wpse_phone_number).'</p>';
            }

            if (is_array($minority_designation) && !empty($minority_designation)) {
                $output .= '<p class="address"> <i class="fa fa-star" aria-hidden="true"></i>'.esc_html(implode(', ', $minority_designation)).'</p>';
            }

            $output .= '</div>';
            $output .= '</li>';
        }
        $output .= '</ul>';

    } else {
        $output .= 'No posts found.';
    }

    wp_reset_postdata();

    /* JavaScript for the accordion effect */
    $output .= '<script>
        jQuery(document).ready(function($) {
            $(".accordion-toggle").click(function(event) {
				event.preventDefault();
                $(this).toggleClass("active");
                $(this).next(".accordion-content").slideToggle("fast");
            });
        });
		function myListFunction() {
			var input, filter, ul, li, a, i, txtValue;
			input = document.getElementById("autocomplete-search");
			filter = input.value.toUpperCase();
			ul = document.getElementById("listing_UL");
			if (!ul) { return; }
			li = ul.getElementsByTagName("li");
			for (i = 0; i < li.length; i++) {
				a = li[i].getElementsByTagName("a")[0];
				txtValue = a.textContent || a.innerText;
				if (txtValue.toUpperCase().indexOf(filter) > -1) {
					li[i].style.display = "";
				} else {
					li[i].style.display = "none";
				}
			}
		}
    </script>';

    return $output;
}
add_shortcode('MNT_EC_Programs', 'mnt_ec_programs_shortcode');



/* MNT_EC_MAPS shortcode */
function MNT_EC_MAPS_shortcode( $atts ) {

	$args = shortcode_atts( array(
        'width' => '100%',
        'height' => '600px'
	), $atts );

	$width = $args['width'];
	$height = $args['height'];
	$output = '';
	$search_program_type = mnt_ec_program_filter_value('search-program-type');
	$search_hide_industry = mnt_ec_program_filter_value('search-hide-industry');
	$search_location = mnt_ec_program_filter_value('search-location');
	$args = mnt_ec_program_query_args();
	$locations = new WP_Query( $args );

	$style= '
	{
        "featureType": "water",
        "elementType": "geometry.fill",
        "stylers": [
            {
                "color": "#d3d3d3"
            }
        ]
    },
    {
        "featureType": "transit",
        "stylers": [
            {
                "color": "#808080"
            },
            {
                "visibility": "off"
            }
        ]
    },
    {
        "featureType": "road.highway",
        "elementType": "geometry.stroke",
        "stylers": [
            {
                "visibility": "on"
            },
            {
                "color": "#b3b3b3"
            }
        ]
    },
    {
        "featureType": "road.highway",
        "elementType": "geometry.fill",
        "stylers": [
            {
                "color": "#ffffff"
            }
        ]
    },
    {
        "featureType": "road.local",
        "elementType": "geometry.fill",
        "stylers": [
            {
                "visibility": "on"
            },
            {
                "color": "#ffffff"
            },
            {
                "weight": 1.8
            }
        ]
    },
    {
        "featureType": "road.local",
        "elementType": "geometry.stroke",
        "stylers": [
            {
                "color": "#d7d7d7"
            }
        ]
    },
    {
        "featureType": "poi",
        "elementType": "geometry.fill",
        "stylers": [
            {
                "visibility": "on"
            },
            {
                "color": "#ebebeb"
            }
        ]
    },
    {
        "featureType": "administrative",
        "elementType": "geometry",
        "stylers": [
            {
                "color": "#a7a7a7"
            }
        ]
    },
    {
        "featureType": "road.arterial",
        "elementType": "geometry.fill",
        "stylers": [
            {
                "color": "#ffffff"
            }
        ]
    },
    {
        "featureType": "road.arterial",
        "elementType": "geometry.fill",
        "stylers": [
            {
                "color": "#ffffff"
            }
        ]
    },
    {
        "featureType": "landscape",
        "elementType": "geometry.fill",
        "stylers": [
            {
                "visibility": "on"
            },
            {
                "color": "#efefef"
            }
        ]
    },
    {
        "featureType": "road",
        "elementType": "labels.text.fill",
        "stylers": [
            {
                "color": "#696969"
            }
        ]
    },
    {
        "featureType": "administrative",
        "elementType": "labels.text.fill",
        "stylers": [
            {
                "visibility": "on"
            },
            {
                "color": "#737373"
            }
        ]
    },
    {
        "featureType": "poi",
        "elementType": "labels.icon",
        "stylers": [
            {
                "visibility": "off"
            }
        ]
    },
    {
        "featureType": "poi",
        "elementType": "labels",
        "stylers": [
            {
                "visibility": "off"
            }
        ]
    },
    {
        "featureType": "road.arterial",
        "elementType": "geometry.stroke",
        "stylers": [
            {
                "color": "#d6d6d6"
            }
        ]
    },
    {
        "featureType": "road",
        "elementType": "labels.icon",
        "stylers": [
            {
                "visibility": "off"
            }
        ]
    },
    {},
    {
        "featureType": "poi",
        "elementType": "geometry.fill",
        "stylers": [
            {
                "color": "#dadada"
            }
        ]
    }
	';
    if ( $locations->have_posts() ) {
        $output .= '<div id="custom-map" style="width: ' . esc_attr( $width ) . '; height: ' . esc_attr( $height ) . '"></div>';
        $output .= '<script>';
        $output .= 'function initCustomMap() {';
		$output .= 'const bounds = new google.maps.LatLngBounds();';
		$output .= 'var markers = [];';

        $output .= '
		const DEFAULT_CENTER = { lat: 39.8283, lng: -98.5795 }; // geographic center of the contiguous US
		const DEFAULT_ZOOM   = 4;

		var customMap = new google.maps.Map(document.getElementById("custom-map"), {
		  center: DEFAULT_CENTER,
		  zoom: DEFAULT_ZOOM,

		  // UI controls (see #3)
		  zoomControl: true,
		  mapTypeControl: false,
		  streetViewControl: false,
		  fullscreenControl: true
		});
		';
		while ( $locations->have_posts() ) {
            $locations->the_post();

            $title = get_the_title();
            $latitude = get_post_meta( get_the_ID(), 'wpse_lat', true );
            $longitude = get_post_meta( get_the_ID(), 'wpse_long', true );

			$wpse_address = get_post_meta(get_the_ID(), 'wpse_address', true);
			$wpse_address_2 = get_post_meta(get_the_ID(), 'wpse_address_2', true);
            $wpse_city = get_post_meta(get_the_ID(), 'wpse_city', true);
            $wpse_state = get_post_meta(get_the_ID(), 'wpse_state', true);
            $wpse_zip_code = get_post_meta(get_the_ID(), 'wpse_zip_code', true);
            $wpse_website = get_post_meta(get_the_ID(), 'wpse_website', true);
            $wpse_phone_number = get_post_meta(get_the_ID(), 'wpse_phone_number', true);
			$address = "";
			if ($wpse_address != '') {
                $address .= esc_html($wpse_address);
            }
			if ($wpse_address_2 != '') {
                $address .= ' '.esc_html($wpse_address_2);
            }
			if ($wpse_city != '') {
                $address .= '<br>'.esc_html($wpse_city);
            }
			if ($wpse_state != '') {
                $address .= ', '.esc_html($wpse_state);
            }
			if ($wpse_zip_code != '') {
                $address .= ', '.esc_html($wpse_zip_code);
            }


			$wpse_listing_value = get_post_meta(get_the_ID(), 'wpse_listing_value', true);
			$wpse_partner_value = get_post_meta(get_the_ID(), 'wpse_partner_value', true);

			$minority_designation_data = get_the_terms(get_the_ID(), 'minority-designation');
			$minority_designation = array();
			if ($minority_designation_data && !is_wp_error($minority_designation_data)) {
				foreach ($minority_designation_data as $term_single) {
					$minority_designation[] = $term_single->name;
				}
			}

			$url = "";

			if($wpse_listing_value == 'Programs'){
				if ($wpse_partner_value === 'Yes') {
					$url = plugin_dir_url(__FILE__) . 'assets/img/School-Partner.png';
				} else {
					$url = plugin_dir_url(__FILE__) . 'assets/img/School.png';
				}
			}
			else{
				if ($wpse_partner_value === 'Yes') {
					$url = plugin_dir_url(__FILE__) . 'assets/img/Industry-Partner.png';
				} else {
					$url = plugin_dir_url(__FILE__) . 'assets/img/Industry.png';
				}
			}

            if ( $latitude && $longitude ) {
					$output .= '
						var lastOpenedInfoWindow;
						var MarkerIcon = {
							url: "'.$url.'",
							scaledSize: new google.maps.Size(28, 28),
							origin: new google.maps.Point(0, 0),
							anchor: new google.maps.Point(15, 30)
						};
						var marker'.get_the_ID().' = new google.maps.Marker({position: new google.maps.LatLng(' . $latitude . ', ' . $longitude . '), map: customMap,post_id : '.get_the_ID().',icon: MarkerIcon, title: "' . esc_js( $title ) . '"});
						markers.push(marker'.get_the_ID().');
						bounds.extend(marker'.get_the_ID().'.getPosition());
						marker'.get_the_ID().'.addListener("click", function() {
							if (lastOpenedInfoWindow) {
								lastOpenedInfoWindow.close();
							}
							var postID = marker'.get_the_ID().'.get("postID");
							/* Create an InfoWindow and display the post data */
							var infoWindow = new google.maps.InfoWindow({
								content: `<div class="map_info_main"><div class="map_info_main_inner" style="background:#fff"><div class="title_div_white"><h5>'.ucwords($title).'</h5></div><div class="contact_info" style="background:#fff">'.($address != '' ? '<div class="icon-div"><i class="fa fa-map-marker" aria-hidden="true"></i><p class="address">'.$address.'</p></div>' : '').($wpse_website != '' ? '<div class="icon-div"><i class="fa fa-globe" aria-hidden="true"></i><p class="website"><a href="'.$wpse_website.'" target="_blank">'.$wpse_website.'</a></p></div>' : '').($wpse_phone_number != '' ? '<div class="icon-div"><i class="fa fa-phone" aria-hidden="true"></i><p class="phone-number">'.$wpse_phone_number.'</p></div>' : '').(is_array($minority_designation) && !empty($minority_designation) ? '<div class="icon-div"><i class="fa fa-star" aria-hidden="true"></i><p class="minority_designation">'.implode(', ', $minority_designation).'</p></div>' : '').'</div></div></div>`
							});
							infoWindow.open(customMap, marker'.get_the_ID().');
							lastOpenedInfoWindow = infoWindow;
							infoWindow.addListener("closeclick", ()=>{

							});
						});
						var listItem = document.getElementById("list_map_'.get_the_ID().'");
						if (listItem) {
							listItem.addEventListener("click", function () {
								customMap.setCenter(marker'.get_the_ID().'.getPosition());
								customMap.setZoom(9);
								google.maps.event.trigger(marker'.get_the_ID().', "click");
							});
						}

					';
            }
        }

        wp_reset_postdata();
		$output .= '
		 const markerCluster = new markerClusterer.MarkerClusterer({
		   map: customMap,
		   markers: markers,
		 });
		 const styledMapType = new google.maps.StyledMapType(['.$style.'],{ name: "Styled Map" });
		 customMap.mapTypes.set("styled_map", styledMapType);
		 customMap.setMapTypeId("styled_map");
		 const urlParams = new URLSearchParams(window.location.search);
		 let search_location = (urlParams.get("search-location") || "").trim();

		 if (search_location) {
		   const geocoder = new google.maps.Geocoder();
		   const query = /usa$/i.test(search_location) ? search_location : `${search_location}, USA`;

		   geocoder.geocode(
			 { address: query, componentRestrictions: { country: "US" } },
			 function(results, status) {
			   console.log("Geocode status:", status, results?.[0]); // <-- keep for debugging
			   if (status === "OK" && results && results[0]) {
				 if (results[0].geometry.viewport) {
				   customMap.fitBounds(results[0].geometry.viewport);
				 } else {
				   customMap.setCenter(results[0].geometry.location);
				   customMap.setZoom(8);
				 }
			   } else {
				 // fallback: show all markers if geocode fails
				 customMap.fitBounds(bounds);
			   }
			 }
		   );

		 } else {
		   // default behavior when no search: show all markers
		   customMap.fitBounds(bounds);
		 }

		 function getMarkersWithinBounds(map, markers) {
			const bounds = map.getBounds();
			const markersWithinBounds = [];
			for (const marker of markers) {
				if (bounds && bounds.contains(new google.maps.LatLng(marker.position))) {
				markersWithinBounds.push(marker);
				}
			}
			return markersWithinBounds;
		 }
		 function displayListDetails(markers) {
			var ValidList = [];
			for (const marker of markers) {
				var list = `list_map_${marker.post_id}`;
				ValidList.push(list);
			}
			var ul, li, a, i;
			ul = document.getElementById("listing_UL");
			if (!ul) { return; }
			li = ul.getElementsByTagName("li");
			for (i = 0; i < li.length; i++) {
				a = li[i].getElementsByTagName("a")[0];
				var anchorId = a.id;
				if (ValidList.includes(anchorId)) {
					a.style.display = "";
				} else {
					a.style.display = "none";
				}
			}
		 }

		}';
		$output .= '</script>';
		$output .= '<script src="https://cdn.jsdelivr.net/npm/@googlemaps/markerclusterer/dist/index.min.js"></script>';
        $output .= '<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCUh1qNyeVoKDCsjE2SG5tilbvfSq0eK68&callback=initCustomMap" async defer></script>';
    }
	else{
		$output .= '<div id="custom-map" style="width: ' . esc_attr( $width ) . '; height: ' . esc_attr( $height ) . '"></div>';
        $output .= '<script>';
        $output .= 'function initCustomMap() {
					const DEFAULT_CENTER = { lat: 39.8283, lng: -98.5795 }; // geographic center of the contiguous US
					const DEFAULT_ZOOM   = 4;

					var customMap = new google.maps.Map(document.getElementById("custom-map"), {
					  center: DEFAULT_CENTER,
					  zoom: DEFAULT_ZOOM,

					  // UI controls (see #3)
					  zoomControl: true,
					  mapTypeControl: false,
					  streetViewControl: false,
					  fullscreenControl: true
					});
					const styledMapType = new google.maps.StyledMapType(['.$style.'],{ name: "Styled Map" });
					customMap.mapTypes.set("styled_map", styledMapType);
					customMap.setMapTypeId("styled_map");

					// --- after markers are created and pushed into `markers` and `bounds` is extended ---

					const urlParams = new URLSearchParams(window.location.search);
					let search_location = urlParams.get("search-location") || "";
					search_location = search_location.trim();

					if (search_location) {
					  const geocoder = new google.maps.Geocoder();

					  // Add a US hint so ZIPs + state names resolve more reliably
					  const query = /usa$/i.test(search_location) ? search_location : `${search_location}, USA`;

					  geocoder.geocode(
						{
						  address: query,
						  componentRestrictions: { country: "US" }
						},
						function(results, status) {
						  if (status === "OK" && results && results[0]) {
							// Use viewport when available (best for states/regions)
							if (results[0].geometry.viewport) {
							  customMap.fitBounds(results[0].geometry.viewport);
							} else if (results[0].geometry.location) {
							  customMap.setCenter(results[0].geometry.location);
							  customMap.setZoom(8);
							}
						  } else {
							// Fallback: keep US default if geocode fails
							console.warn("Geocode failed:", status, search_location);
							customMap.setCenter(DEFAULT_CENTER);
							customMap.setZoom(DEFAULT_ZOOM);
						  }
						}
					  );

					} else {
					  // No search-location: show the contiguous US by default (your desired behavior)
					  customMap.setCenter(DEFAULT_CENTER);
					  customMap.setZoom(DEFAULT_ZOOM);

					  // Optional: if you still want to automatically frame markers sometimes,
					  // you can do it behind a flag. If you ALWAYS want continental US, leave this off.
					  // if (markers.length) customMap.fitBounds(bounds);
					}
				}
			</script>';
		$output .= '<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCUh1qNyeVoKDCsjE2SG5tilbvfSq0eK68&callback=initCustomMap" async defer></script>';
	}

	$output .= '<div class="map-search-form">';
	$output .= '<div class="map-search-form-container">';
    $output .= '<form role="search" method="get" id="searchformmap">';
	$output .= '<div class="search-item">';
	$output .= '<label class="search-item-label" for="search-location">Search Map</label>';
    $output .= '<div class="search-input">';
    $output .= '<input type="text" value="'.esc_attr($search_location).'" name="search-location" id="search-location" placeholder="Your Location">';
    $output .= '<i class="fa fa-search" aria-hidden="true"></i>';
    $output .= '</div>';
	$output .= '</div>';
	$output .= '<div class="search-item">';
	$output .= '<label class="search-item-label">Filter Results</label>';
    $output .= '<div class="search-input">';
    $output .= '<select name="search-program-type" id="search-program-type" aria-label="Program Type" onchange="this.form.submit()">';
	$output .= '<option value="">Program Type (all)</option>';


	$terms = get_terms(array(
		'taxonomy' => 'program-type',
		'hide_empty' => false,
	));
	if ($terms && !is_wp_error($terms)) {
		foreach ($terms as $term) {
			$selected = ($term->term_id == $search_program_type) ? 'selected' : '';
			$output .= '<option value="'.esc_attr($term->term_id).'" '.$selected.' >'.esc_html($term->name).'</option>';
		}
	}

    $output .= '</select>';
    $output .= '</div>';
    $output .= '<div class="search-input community-filter">';
    $community_dropdown = wp_dropdown_categories(array(
        'taxonomy' => 'community-of-practice', 'name' => 'search-community-of-practice',
        'id' => 'search-community-of-practice', 'show_option_all' => 'Community of Practice (all)',
        'hide_empty' => false, 'hierarchical' => true, 'orderby' => 'name',
        'selected' => absint(mnt_ec_program_filter_value('search-community-of-practice')),
        'echo' => false,
    ));
    $output .= str_replace('<select ', '<select aria-label="Community of Practice" onchange="this.form.submit()" ', $community_dropdown);
    $output .= '</div>';

	$output .= '</div>';
	$output .= '<div class="search-item">';
    $output .= '<div class="search-input checkbox">';
	$checked = ($search_hide_industry) ? 'checked' : '';
    $output .= '<input type="checkbox" value="yes" name="search-hide-industry" id="search-hide-industry" onchange="this.form.submit()" '.$checked.'>';
    $output .= '<label class="checkbox-label" for="search-hide-industry">Hide Industry Listings</label>';
    $output .= '</div>';
	$output .= '</div>';
    $output .= '</form>';
    $output .= '</div>';
	$output .= '</div>';

	wp_reset_postdata();
	return $output;
}
add_shortcode( 'MNT_EC_MAPS', 'MNT_EC_MAPS_shortcode' );

?>
