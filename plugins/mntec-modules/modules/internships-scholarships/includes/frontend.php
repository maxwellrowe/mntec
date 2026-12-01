<?php

/**
 * This file should be used to render each module instance.
 * You have access to two variables in this file:
 *
 * $module An instance of your module class.
 * $settings The module's settings.
 *
 * Example:
 */

?>

<?php
// Filtering
$status_terms = get_terms([
	'taxonomy' => 'opportunity_status',
	'hide_empty' => true,
]);
$type_terms = get_terms([
	'taxonomy' => 'opportunity_type',
	'hide_empty' => true,
]);
?>
	<?php if($settings->mntec_posts_show_types == 'true' || $settings->mntec_posts_show_status == 'true') {
?>	
		<div class="inter-schol-filters mb-3">
			<div class="mntec-section-title mntec-section-title-font-size-small text-left mb-2">
				<h2><span class="p-0">Filter Internships &amp; Scholarships</span></h2>
			</div>
			<div class="d-flex align-items-center justify-content-start">
				<?php if($settings->mntec_posts_show_types == 'true' && !empty($type_terms) ) { ?>
					<div class="inter-schol-filters-types border-right pr-1 mr-3">
						<?php foreach($type_terms as $term) { ?>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="type-<?php echo $term->slug; ?>" value="type-<?php echo $term->slug; ?>" />
								<label class="form-check-label" for="type-<?php echo $term->slug; ?>"><?php echo $term->name; ?></label>
							</div>
						<?php } ?>
					</div>
				<?php } ?>
				<?php if($settings->mntec_posts_show_status == 'true' && !empty($status_terms) ) { ?>
					<div class="inter-schol-filters-statuses">
						<?php foreach($status_terms as $term) { ?>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="checkbox" id="status-<?php echo $term->slug; ?>" value="status-<?php echo $term->slug; ?>" />
								<label class="form-check-label" for="status-<?php echo $term->slug; ?>"><?php echo $term->name; ?></label>
							</div>
						<?php } ?>
					</div>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
<?php
?>

<?php

	// Setup the taxonomy query if exists
	$tax_query = array('relation' => 'AND');
	if(!empty($settings->mntec_posts_types)) {
		$tax_query[] = array(
			'taxonomy' => 'opportunity_type',
			'field' => 'term_id',
			'terms' => array($settings->mntec_posts_types)
		);
	}
	if(!empty($settings->mntec_posts_status)) {
		$tax_query[] = array(
			'taxonomy' => 'opportunity_status',
			'field' => 'term_id',
			'terms' => array($settings->mntec_posts_status)
		);
	}

	// Set up the Query using WP Query
	$args = array(
		'post_type' => 'opportunity',
		'tax_query' => $tax_query,
		'order' => $settings->mntec_posts_order,
		'orderby' => $settings->mntec_posts_order_by,
		'posts_per_page' => $settings->mntec_posts_count
	);
	$the_query = new WP_Query( $args );
	?>
	<div class='inter-schol-card-group post-card-group events-card-group card-group'>
		<?php 
		// The Loop
		if ( $the_query->have_posts() ) :
			$counter = 0;
			while ( $the_query->have_posts() ) : $the_query->the_post();
				
				/*if ($counter % 4 == 0) :
					echo $counter > 0 ? "</div>" : ""; // close div if it's not the first
					echo "<div class='inter-schol-card-group post-card-group events-card-group card-group'>";
				endif;*/
				
				// vars for terms assigned to post
				$types = get_the_terms(get_the_ID(), 'opportunity_type'); 
				$statuses = get_the_terms(get_the_ID(), 'opportunity_status');
				
				$statuses_slug_array = array();
				foreach($statuses as $status) {
					array_push($statuses_slug_array, 'status-' . $status->slug);	
				}
				
				$types_slug_array = array();
				foreach($types as $type) {
					array_push($types_slug_array, 'type-' . $type->slug);	
				}
				
				?>
				<a href="<?php the_permalink(); ?>" class="card rounded-0 border-dark <?php echo implode(' ', $statuses_slug_array); ?> <?php echo implode(' ', $types_slug_array); ?>" target="_blank">
					<div class="card-body position-relative">
						<h2 class="h5 font-weight-bold"><?php the_title(); ?></h2>
						<?php if($types) { ?>
							<div class="inter-schol-labels">
								<?php foreach($types as $type) { ?>
									<span class="badge badge-light"><?php echo esc_html($type->name); ?></span>
								<?php } ?>
							</div>
						<?php } ?>
						<div class="inter-schol-footer d-flex justify-content-between align-items-end">
							<div>
								<?php if($statuses) { ?>
									<div class="inter-school-status d-flex align-items-center justify-content-start">
										<?php foreach($statuses as $status) { ?>
											<?php if($status->name) { ?>
												<span class="inter-school-status-color <?php echo esc_html($status->slug); ?>"></span>
												<span><?php echo esc_html($status->name); ?></span>
											<?php } ?>
										<?php } ?>
									</div>
								<?php } ?>	
								<div class="inter-school-updated">
									<?php
										if (get_the_modified_time() != get_the_time()) {
											echo 'Updated ' . get_the_modified_time('m/j/Y');
										} else { 
											echo 'Published ' . get_the_time('m/j/Y');
										}
									?>
								</div>
							</div>
							<?php
								$permalink = get_permalink();
								if (strpos($permalink, 'micronanoeducation.org') == false) {
									echo '<span class="far fa-external-link"></span>';	
								}
							?>
						</div>
					</div>
				</a>
				<?php $counter++;
			endwhile;
		endif;
		?>
	</div>
	<?php
		wp_reset_postdata();
?>