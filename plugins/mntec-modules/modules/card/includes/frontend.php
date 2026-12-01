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
<?php if(!empty($settings->card_link)) { ?>
	<a href="<?php echo $settings->card_link ?>" class="card mntec-card rounded-0 <?php echo $settings->card_match_height ?> border border-<?php echo $settings->card_border_size ?>" style="border-color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_border_color)); ?> !important; background-color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_bg_color)); ?>; <?php if(!empty($settings->card_text_color)) { ?>color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_text_color)); ?><?php } ?>">
		<?php if(!empty($settings->card_accent_color)) { ?>
			<span class="card-top-angle" style="border-top: 50px solid <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_accent_color)); ?>;"></span>
		<?php } ?>
		
		<?php if(!empty($settings->card_image)) {
			$image_id = $settings->card_image;
			$image_size = $settings->card_image_size;
			echo wp_get_attachment_image($image_id, $image_size, array("class" => "card-image-top"));
		} ?>
		
		<div class="card-body" <?php if(!empty($settings->card_text_color)) { ?>style="color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_text_color)); ?>;"<?php } ?>>
			<?php if(!empty($settings->card_heading)) { ?>
				<h2 class="card-title text-center"><?php if(!empty($settings->card_accent_color)) { ?><span class="card-accent-dot" style="background-color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_accent_color)); ?>;"></span><?php } ?> <?php echo $settings->card_heading ?></h2>
			<?php } ?>
			<?php if(!empty($settings->card_content)) { ?>
				<div class="card-content">
					<?php echo $settings->card_content ?>
				</div>
			<?php } ?>
			
			<?php if(!empty($settings->card_cta)) { ?>
				<span class="arrow-link" <?php if(!empty($settings->card_text_color)) { ?>style="color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_text_color)); ?>;"<?php } ?>><?php echo $settings->card_cta ?> <span class="fal fa-arrow-right"></span></span>
			<?php } ?>
		</div>
	</a>
<?php } else { ?>
	<div class="card mntec-card rounded-0 <?php echo $settings->card_match_height ?>" style="background-color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_bg_color)); ?>; border-color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_border_color)); ?> !important; <?php if(!empty($settings->card_text_color)) { ?>color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_text_color)); ?><?php } ?>">
		<?php if(!empty($settings->card_accent_color)) { ?>
			<span class="card-top-angle" style="border-top: 50px solid <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_accent_color)); ?>;"></span>
		<?php } ?>
		
		<?php if(!empty($settings->card_image)) {
			$image_id = $settings->card_image;
			$image_size = $settings->card_image_size;
			echo wp_get_attachment_image($image_id, $image_size, array("class" => "card-image-top"));
		} ?>
		
		<div class="card-body" <?php if(!empty($settings->card_text_color)) { ?>style="color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_text_color)); ?>;"<?php } ?>>
			<?php if(!empty($settings->card_heading)) { ?>
				<h2 class="card-title text-center"><?php if(!empty($settings->card_accent_color)) { ?><span class="card-accent-dot" style="background-color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->card_accent_color)); ?>;"></span><?php } ?> <?php echo $settings->card_heading ?></h2>
			<?php } ?>
			<?php if(!empty($settings->card_content)) { ?>
				<div class="card-content">
					<?php echo $settings->card_content ?>
				</div>
			<?php } ?>
		</div>
	</div>
<?php } ?>