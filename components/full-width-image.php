<?php
$full_image = get_sub_field('full_image');
$full_image_alt = get_sub_field('full_image_alt');
?>

<section class="full-width-image section collapse-padding-top">
	<div class="full-width-content">
		<img src="<?php echo esc_url($full_image); ?>" alt="<?php echo esc_attr($full_image_alt); ?>"
			class="full-width-image" />
	</div>
</section>