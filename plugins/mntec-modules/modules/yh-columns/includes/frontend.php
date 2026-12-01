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

<div class="row">
	
	<?php if($settings->num_columns == "column-2") { ?>
		
		<div class="columns small-12 medium-6">
			
			<?php echo $settings->column_one_content ?>
			
		<!--/columns--></div>
		
		<div class="columns small-12 medium-6">
			
			<?php echo $settings->column_two_content ?>
			
		<!--/columns--></div>
		
	<?php } elseif($settings->num_columns == "column-3") { ?>
	
		<div class="columns small-12 medium-4">
			
			<?php echo $settings->column_one_content ?>
			
		<!--/columns--></div>
		
		<div class="columns small-12 medium-4">
			
			<?php echo $settings->column_two_content ?>
			
		<!--/columns--></div>
		
		<div class="columns small-12 medium-4">
			
			<?php echo $settings->column_three_content ?>
			
		<!--/columns--></div>
	
	<?php } elseif($settings->num_columns == "column-4") { ?>
	
		<div class="columns small-12 medium-3">
			
			<?php echo $settings->column_one_content ?>
			
		<!--/columns--></div>
		
		<div class="columns small-12 medium-3">
			
			<?php echo $settings->column_two_content ?>
			
		<!--/columns--></div>
		
		<div class="columns small-12 medium-3">
			
			<?php echo $settings->column_three_content ?>
			
		<!--/columns--></div>
		
		<div class="columns small-12 medium-3">
			
			<?php echo $settings->column_four_content ?>
			
		<!--/columns--></div>
	
	<?php } ?>
	
<!--/row--></div>