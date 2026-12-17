<?php
$headline = get_sub_field('headline');
$background_image = get_sub_field('background_image');
$half_height = get_sub_field('half_height');
$hero_classes = array('hero');

if (!empty($half_height)) {
	$hero_classes[] = 'half-height';
}
?>
<section class="<?php echo esc_attr(implode(' ', $hero_classes)); ?>">
	<div class="hero-background" style="background-image: url('<?php echo esc_url($background_image); ?>');"></div>
	<?php if (is_string($headline) && trim($headline) !== '') : ?>
		<div class="hero-content">
			<h1><?php echo esc_html($headline); ?></h1>
		</div>
	<?php endif; ?>
</section>