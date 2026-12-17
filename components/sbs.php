<?php
// Get subfield values
$image = get_sub_field('sbs_image'); // Assuming this returns a URL
$title = get_sub_field('sbs_title');
$copy = get_sub_field('sbs_copy');
$reverse = get_sub_field('sbs_reverse_order') ? ' reverse' : '';
$section_id = sanitize_title($title); // Creates a slug from the title (e.g., "Kitchen Remodels" -> "kitchen-remodels")
?>

<div class="services-section">
	<section class="remodel section-no-padding" id="<?php echo esc_attr($section_id); ?>">
		<div class="remodel-content<?php echo esc_attr($reverse); ?>">
			<div class="remodel-info">
				<div class="info-container">
					<h2><?php echo esc_html($title); ?></h2>
					<p><?php echo esc_html($copy); ?></p>
				</div>
			</div>
			<div class="remodel-image" style="background-image: url(<?php echo esc_url($image); ?>)"></div>
		</div>
	</section>
</div>