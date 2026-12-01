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

<ul class="list-inline text-<?php echo $settings->arrow_link_align_mobile ?> text-lg-<?php echo $settings->arrow_link_align ?>">
	<?php if(!empty($settings->arrow_link_one)) { ?>
		<li class="list-inline-item mr-4">
			<a href="<?php echo $settings->arrow_link_one ?>" <?php if(!empty($settings->arrow_link_font_size)) { ?>style="font-size: <?php echo $settings->arrow_link_font_size ?>rem;"<?php } ?>><?php echo $settings->arrow_link_one_text ?> <span class="fal fa-arrow-right"></span></a>
		</li>
	<?php } ?>
	<?php if(!empty($settings->arrow_link_two)) { ?>
	<li class="list-inline-item">
		<a href="<?php echo $settings->arrow_link_two ?>" <?php if(!empty($settings->arrow_link_font_size)) { ?>style="font-size: <?php echo $settings->arrow_link_font_size ?>rem;"<?php } ?>><?php echo $settings->arrow_link_two_text ?> <span class="fal fa-arrow-right"></span></a>
	</li>
<?php } ?>
</ul>