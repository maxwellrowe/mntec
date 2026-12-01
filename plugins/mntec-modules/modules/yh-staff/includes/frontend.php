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

<div class="yh-card yh-staff-card">
	
	<div class="yh-staff-name"><a href="mailto:<?php echo $settings->staff_email ?>"><?php echo $settings->staff_name ?></a></div>
	
	<div class="yh-staff-title"><?php echo $settings->staff_title ?></div>
	
	<div class="yh-staff-email"><a href="mailto:<?php echo $settings->staff_email ?>"><i class="fas fa-envelope"></i> <?php echo $settings->staff_email ?></a></div>

<!--/yh-card yh-staff-card--></div>