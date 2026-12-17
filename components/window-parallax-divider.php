<?php
$window_image = get_sub_field('window_image_background');
?>
<!-- Window Image Divider Section -->
<section class="window-image-divider">
	<div class="window-background"
		style="background-image: url('<?php echo isset($window_image['url']) ? esc_url($window_image['url']) : ''; ?>');">
	</div>
</section>