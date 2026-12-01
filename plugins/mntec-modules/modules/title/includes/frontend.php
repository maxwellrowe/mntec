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

<div class="mntec-section-title mntec-section-title-font-size-<?php echo $settings->mntec_title_font_size ?> mntec-section-title-size-<?php echo $settings->mntec_title_size ?> text-<?php echo $settings->mntec_title_text_align ?>">
	<h2 style="color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->mntec_title_text_color)); ?>;"><span style="background-color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->mntec_title_bg_color)); ?>;"><?php echo $settings->mntec_title_text ?></span></h2>
	<span class="mntec-section-title-border" style="border-color: <?php echo esc_attr( FLBuilderColor::hex_or_rgb($settings->mntec_title_border_color)); ?>;"></span>
</div>