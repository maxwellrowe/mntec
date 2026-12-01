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

<a class="pillar" href="<?php echo $settings->pillar_link ?>" style="background-image:url(<?php echo $settings->pillar_bg_image_src ?>);">
	
	<div class="pillar-inner">
		
		<div class="pillar-icon">
			<img src="<?php echo $settings->pillar_icon_image_src ?>" alt="" />
		<!--pillar-icon--></div>
		
		<div class="pillar-title">
			<?php echo $settings->pillar_title ?>
		<!--/pillar-title--></div>
		
		<div class="pillar-hover-content">
			<?php echo $settings->pillar_hover_content ?>
		<!--/pillar-hover-content--></div>
		
	<!--/pillar-inner--></div>
	
<!--/pillar--></a>