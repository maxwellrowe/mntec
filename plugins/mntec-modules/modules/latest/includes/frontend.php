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

?>

<div class="latest-slider swiper">
	<div class="swiper-wrapper">
		<?php // This Week ?>
		<?php if($settings->think_small_weekly_blog == 'option-1') { ?>
			<?php if($this_week_small_query->posts) { ?>
				<div class="swiper-slide">
					<div class="swiper-slide-content">
						<?php foreach($this_week_small_query->posts as $key => $this_week) { ?>
							<?php
								$ts_title = $this_week->post_title;
								$ts_image = get_the_post_thumbnail_url($this_week->ID, 'card');
								$ts_url = get_permalink($this_week->ID);
								$ts_excerpt = get_the_excerpt($this_week->ID);
							?>
								<a href="<?php echo $ts_url; ?>" class="card rounded-0 border-0 card-match-height d-block position-relative">
									<?php if ( $ts_image ) { ?>
										<div>
											<div class="position-absolute p-1" style="background-color: rgb(247 237 56 / 80%); text-transform: uppercase; font-weight: 700; font-size: .9rem;">
												<span class="far fa-bullhorn"></span> This Week
											</div>
											<img src="<?php echo $ts_image; ?>" alt=""  class="card-img-top" />
										</div>
									<?php } ?>
									<div class="card-body">
										<h2 class="h5 font-weight-bold"><?php echo $ts_title; ?></h2>
										<span class="fal fa-arrow-right"></span>
									</div>
								</a>
						<?php } ?>
					</div>
				</div>
			<?php } ?>
		<?php } ?>

		<?php // All latest items
			for ( $i = 0; $i < count( $settings->items ); $i++ ) :

				$title = $settings->items[ $i ]->label;
				$link = $settings->items[ $i ]->link;
				$link_target = $settings->items[ $i ]->link_target;
				$image = wp_get_attachment_image_url($settings->items[ $i ]->photo, 'card');

				?>
				<div class="swiper-slide">
					<div class="swiper-slide-content">
						<a href="<?php echo $link; ?>" target="<?php echo $link_target; ?>" class="card rounded-0 border-0 card-match-height d-block position-relative">
							<?php if ( $image ) { ?>
								<div>
									<img src="<?php echo $image; ?>" alt=""  class="card-img-top" />
								</div>
							<?php } ?>
							<div class="card-body">
								<h2 class="h5 font-weight-bold"><?php echo $title; ?></h2>
								<span class="fal fa-arrow-right"></span>
							</div>
						</a>
					</div>
				</div>
				<?php
			endfor;
		?>
	</div>
	<div class="swiper-button-prev"></div>
	<div class="swiper-button-next"></div>
	<div class="swiper-scrollbar"></div>
</div>