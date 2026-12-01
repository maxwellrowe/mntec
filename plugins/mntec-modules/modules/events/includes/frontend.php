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
	// Setup the taxonomy query if exists
	$tax_query = array('relation' => 'AND');
	if(!empty($settings->mntec_events_category)) {
		$tax_query[] = array(
			'taxonomy' => 'tribe_events_cat',
			'field' => 'term_id',
			'terms' => array($settings->mntec_events_category)
		);
	}
	if(!empty($settings->mntec_events_audience)) {
		$tax_query[] = array(
			'taxonomy' => 'audience',
			'field' => 'term_id',
			'terms' => array($settings->mntec_events_audience)
		);
	}

	// Set up the Query using Tribe Events
	global $post;
	$events = tribe_get_events([
		'posts_per_page' => $settings->mntec_events_count,
		'start_date' => 'now',
		'tax_query' => $tax_query,
	]);

	// If is Card View
	if($settings->mntec_events_style == 'mntec-events-cards') { ?>

		<div class="events-card-group card-group">
			<?php foreach ( $events as $post ) {
				setup_postdata( $post ); ?>
				<div class="card rounded-0 border-dark">
					<a href="<?php echo get_permalink( $post ) ?>" class="card-body d-block">
						<span class="events-card-date d-block mb-2"><small><?php echo tribe_get_start_date( $post ) ?> — <?php echo tribe_get_end_date( $post ) ?></small></span>
						<h2 class="h5 card-title"><?php echo $post->post_title ?></h2>
						<span class="fal fa-arrow-right"></span>
					</a>
					<div class="card-footer bg-transparent border-0">
						<?php $audience_terms = get_the_terms($post->ID,'audience'); ?>
						<?php
							if(!empty($audience_terms)) {
								foreach($audience_terms as $audience_term) {
									$audience_term_id = $audience_term->term_id;
									$audience_term_name = $audience_term->name;
									$audience_color = get_field('color','term_' . $audience_term_id);
									$audience_link = get_field('audience_landing_page','term_' . $audience_term_id); ?>
									<a href="<?php echo $audience_link ?>" class="event-card-audience-color" data-toggle="tooltip" data-placement="top" title="<?php echo $audience_term_name ?>" style="background-color: <?php echo $audience_color ?>;"><span class="sr-only"><?php echo $audience_term_name ?></span></a>
								<?php }
							}
						?>
					</div>
				</div>
			<?php } ?>
		</div>
	<?php wp_reset_postdata(); }
	// If is List View
	if($settings->mntec_events_style == 'mntec-events-list') { ?>
		<div class="list-group events-list-group">
			<?php foreach ( $events as $post ) {
				setup_postdata( $post ); ?>
				<a class="list-group-item list-group-item-action text-dark border-dark rounded-0" href="<?php echo get_permalink( $post ) ?>">
					<span class="h5"><?php echo $post->post_title ?></span>
					<span class="events-card-date d-block mb-2"><small><?php echo tribe_get_start_date( $post ) ?> — <?php echo tribe_get_end_date( $post ) ?></small></span>
				</a>
			<?php } ?>
		</div>
	<?php wp_reset_postdata(); }
?>