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

<div class="hero">
	
	<div class="hero-inner">
	
		<div class="hero-mobile-image show-for-small-only">
			<img src="<?php echo $settings->hero_mobile_image_src ?>" alt="" />
		<!--/hero-mobile-image--></div>
		
		<div class="hero-content" style="<?php if(!empty($settings->hero_padding_top)) { ?>padding-top: <?php echo $settings->hero_padding_top ?>;<?php } ?> <?php if(!empty($settings->hero_padding_bottom)) { ?>padding-bottom: <?php echo $settings->hero_padding_bottom ?>;<?php } ?>">
			
			<div class="row">
				
				<?php if($settings->hero_content_alignment == "right") { ?>
				
					<div class="columns small-12 medium-8 large-6 medium-offset-4 large-offset-6">
					
				<?php } elseif($settings->hero_content_alignment == "left") { ?>
				
					<div class="columns small-12 medium-8 large-6">
				
				<?php } else { ?>
				
					<div class="columns small-12 medium-10 large-8 medium-centered large-centered">
				
				<?php } ?>
				
					<?php echo $settings->hero_content ?>

				<!--/columns--></div>
			
			<!--/row--></div>
			
		<!--/hero-content--></div>
	
		<?php if(!empty($settings->hero_learn_more_text)) { ?>
			<a class="hero-more-link" href="#learnmorebottom">
				<span id="learnmorebottom"><?php echo $settings->hero_learn_more_text ?></span>
				<img src="<?php bloginfo('template_directory'); ?>/images/circle-arrow-white-down.svg" alt="" />
			</a>
		<?php } ?>
		
	<!--/hero-inner--></div>
	
<!--/hero--></div>

