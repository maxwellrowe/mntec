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

	// Set up This Week in Small
	$this_week_args = array(
		'post_type'	=> 'this-week-in-small',
		'post_status'	=> 'publish',
		'orderby'	=> 'date',
		'order'	=> 'DESC',
		'posts_per_page'	=> 1,

	);

	$this_week_small_query = new WP_Query($this_week_args);

	// Setup the taxonomy query if exists
	$tax_query = array('relation' => 'AND');
	if(!empty($settings->mntec_posts_category)) {
		$tax_query[] = array(
			'taxonomy' => 'category',
			'field' => 'term_id',
			'terms' => array($settings->mntec_posts_category)
		);
	}
	if(!empty($settings->mntec_posts_audience)) {
		$tax_query[] = array(
			'taxonomy' => 'audience',
			'field' => 'term_id',
			'terms' => array($settings->mntec_posts_audience)
		);
	}
	if(!empty($settings->mntec_posts_partner_type)) {
		$tax_query[] = array(
			'taxonomy' => 'partner_type',
			'field' => 'term_id',
			'terms' => array($settings->mntec_posts_partner_type)
		);
	}
	if(!empty($settings->mntec_posts_poster_type)) {
		$tax_query[] = array(
			'taxonomy' => 'poster_type',
			'field' => 'term_id',
			'terms' => array($settings->mntec_posts_poster_type)
		);
	}
	if(!empty($settings->mntec_opportunity_type)) {
		$tax_query[] = array(
			'taxonomy' => 'opportunity_type',
			'field' => 'term_id',
			'terms' => array($settings->mntec_opportunity_type)
		);
	}
	if(!empty($settings->mntec_opportunity_status)) {
		$tax_query[] = array(
			'taxonomy' => 'opportunity_status',
			'field' => 'term_id',
			'terms' => array($settings->mntec_opportunity_status)
		);
	}

	// Set up the Query using WP Query
	$args = array(
		'post_type' => $settings->mntec_posts_type,
		'tax_query' => $tax_query,
		'order' => $settings->mntec_posts_order,
		'orderby' => $settings->mntec_posts_order_by,
		'posts_per_page' => $settings->mntec_posts_count
	);
	$the_query = new WP_Query( $args );

	// The Loop
	if ( $the_query->have_posts() ) :

		//Card View
		if($settings->mntec_posts_style == 'mntec-posts-cards') { ?>
			<?php $counter = 0; ?>

			<?php // Check if this week in small should be included ?>
			<?php if($settings->think_small_weekly_blog == 'option-1') { ?>
				<?php if($this_week_small_query->posts) { ?>
					<?php foreach($this_week_small_query->posts as $key => $this_week) { ?>
						<?php
							$ts_title = $this_week->post_title;
							$ts_image = get_the_post_thumbnail_url($this_week->ID, $settings->mntec_posts_thumbnail_size);
							$ts_url = get_permalink($this_week->ID);
							$ts_excerpt = get_the_excerpt($this_week->ID);
						?>
						<div class='post-card-group events-card-group card-group' style='margin-top: -1px;'>
							<a href="<?php echo $ts_url; ?>" class="card rounded-0 border-dark <?php echo $settings->mntec_posts_class_field; ?> position-relative">
								<?php if($settings->mntec_posts_thumbnail == 'mntec-posts-thumb-yes') { ?>
									<?php if ( $ts_image ) { ?>
										<div class="<?php echo $settings->mntec_posts_thumbnail_padding; ?>">
											<div class="position-absolute p-1" style="background-color: rgb(247 237 56 / 80%); text-transform: uppercase; font-weight: 700; font-size: .9rem;">
												<span class="far fa-bullhorn"></span> This Week
											</div>
											<img src="<?php echo $ts_image; ?>" alt=""  class="card-img-top" />
										</div>
									<?php } ?>
								<?php } ?>
								<div class="card-body">
									<h2 class="h5 font-weight-bold"><?php echo $ts_title; ?></h2>

									<?php if($settings->mntec_posts_content == 'mntec-posts-content-excerpt') { ?>
										<div class="posts-card-group-content">
											<?php echo $ts_excerpt; ?>
										</div>
									<?php } ?>
									<?php if($settings->mntec_posts_content == 'mntec-posts-content-full') { ?>
										<div class="posts-card-group-content">
											<?php echo $ts_excerpt; ?>
										</div>
									<?php } ?>
								</div>
							</a>

						<?php $counter++; ?>
					<?php } ?>
				<?php } ?>
			<?php } ?>

			<?php // normal post loop ?>
			<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
			<?php
				if ($counter % 4 == 0) :
					echo $counter > 0 ? "</div>" : ""; // close div if it's not the first
					echo "<div class='post-card-group events-card-group card-group' style='margin-top: -1px;'>";
				endif
			?>
				<a href="<?php the_permalink(); ?>" class="card rounded-0 border-dark <?php echo $settings->mntec_posts_class_field; ?>">
					<?php if($settings->mntec_posts_thumbnail == 'mntec-posts-thumb-yes') { ?>
						<?php if ( has_post_thumbnail() ) { ?>
							<div class="<?php echo $settings->mntec_posts_thumbnail_padding; ?>">
								<?php the_post_thumbnail($settings->mntec_posts_thumbnail_size, ['class' => 'card-img-top']); ?>
							</div>
						<?php } ?>
					<?php } ?>
					<div class="card-body">
						<h2 class="h5 font-weight-bold"><?php the_title(); ?></h2>

						<?php if($settings->mntec_posts_content == 'mntec-posts-content-excerpt') { ?>
							<div class="posts-card-group-content">
								<?php the_excerpt(); ?>
							</div>
						<?php } ?>
						<?php if($settings->mntec_posts_content == 'mntec-posts-content-full') { ?>
							<div class="posts-card-group-content">
								<?php the_content(); ?>
							</div>
						<?php } ?>
					</div>
				</a>
				<?php $counter++; ?>
			<?php endwhile; ?>
		<?php }

		// Slider View
		if($settings->mntec_posts_style == 'mntec-posts-carousel') { ?>
			<div id="mntec-posts-carousel<?php echo $settings->mntec_posts_id_field; ?>" class="carousel slide mntec-posts-carousel" data-ride="carousel">
				<div class="carousel-inner">
					<?php $carousel_counter = 0; ?>
					<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
						<a href="<?php the_permalink(); ?>" class="carousel-item <?php if($carousel_counter == 0) { echo 'active'; } ?> <?php echo $settings->mntec_posts_class_field; ?>">
							<?php if($settings->mntec_posts_thumbnail == 'mntec-posts-thumb-yes') { ?>
								<?php if ( has_post_thumbnail() ) { ?>
									<div class="mntec-posts-carousel-image text-center <?php echo $settings->mntec_posts_thumbnail_padding; ?>">
										<?php the_post_thumbnail($settings->mntec_posts_thumbnail_size, ['class' => 'mb-4']); ?>
									</div>
								<?php } ?>
							<?php } ?>
							<div class="px-4">
								<h2 class="h5"><?php the_title(); ?></h2>
								<?php if($settings->mntec_posts_content == 'mntec-posts-content-excerpt') { ?>
									<div class="posts-carousel-content">
										<?php the_excerpt(); ?>
									</div>
								<?php } ?>
								<?php if($settings->mntec_posts_content == 'mntec-posts-content-full') { ?>
									<div class="posts-carousel-content">
										<?php the_content(); ?>
									</div>
								<?php } ?>
							</div>
						</a>
						<?php $carousel_counter++; ?>
					<?php endwhile; ?>
				</div>
				<div class="mntec-carousel-controls">
					<a class="carousel-control-prev" href="#mntec-posts-carousel<?php echo $settings->mntec_posts_id_field; ?>" role="button" data-slide="prev">
						<span class="fal fa-arrow-left"></span><span class="sr-only">Previous</span>
					</a>
					<a class="carousel-control-next" href="#mntec-posts-carousel<?php echo $settings->mntec_posts_id_field; ?>" role="button" data-slide="next">
						<span class="fal fa-arrow-right"></span><span class="sr-only">Next</span>
					</a>
				</div>
			</div>
		<?php }

		// List View
		if($settings->mntec_posts_style == 'mntec-posts-list') { ?>
			<div class="list-group posts-list-group events-list-group">
				<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
					<?php if($settings->mntec_posts_thumbnail == 'mntec-posts-thumb-yes') { ?>
						<?php if ( has_post_thumbnail() ) { ?>
							<a class="list-group-item list-group-item-action text-dark rounded-0 d-flex align-items-center <?php echo $settings->mntec_posts_class_field; ?> list-group-item-had-image" href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail($settings->mntec_posts_thumbnail_size, ['class' => 'mr-4 posts-list-group-image']); ?>
						<?php } else { ?>
							<a class="list-group-item list-group-item-action text-dark border-dark rounded-0 <?php echo $settings->mntec_posts_class_field; ?>" href="<?php the_permalink(); ?>">
						<?php } ?>
					<?php } else { ?>
						<a class="list-group-item list-group-item-action text-dark border-dark rounded-0 <?php echo $settings->mntec_posts_class_field; ?>" href="<?php the_permalink(); ?>">
					<?php } ?>
							<div>
								<h2 class="h5"><?php the_title(); ?></h2>
								<?php if($settings->mntec_posts_content == 'mntec-posts-content-excerpt') { ?>
									<div class="posts-card-group-content">
										<?php the_excerpt(); ?>
									</div>
								<?php } ?>
								<?php if($settings->mntec_posts_content == 'mntec-posts-content-full') { ?>
									<div class="posts-card-group-content">
										<?php the_content(); ?>
									</div>
								<?php } ?>
							</div>
						</a>
				<?php endwhile; ?>
			</div>
		<?php }

	endif;

	wp_reset_postdata();
?>