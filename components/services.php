<!-- Services Section -->
<section class="services section primary-bg" id="services">
	<h2 class="title">Our Services</h2>
	<div class="services-flex">
		<?php
		if (have_rows('service_item')):
			while (have_rows('service_item')):
				the_row();
				$icon = get_sub_field('service_icon');
				$title = get_sub_field('service_title');
				$link = sanitize_title(get_sub_field('service_link'));
				$has_link = !empty($link);
				$has_icon = !empty($icon);
				$has_title = !empty($title);
				$tag = $has_link ? 'a' : 'div';
				$attributes = $has_link ? ' href="' . esc_url('/services#' . $link) . '"' : '';
				?>
		<<?php echo esc_html($tag); ?><?php echo $attributes; ?> class="service-card">
			<?php if ($has_icon): ?>
			<div class="service-icon">
				<img src="<?php echo esc_url($icon); ?>" alt="<?php echo esc_attr($has_title ? $title : ''); ?>">
			</div>
			<?php endif; ?>
			<?php if ($has_title): ?>
			<h3><?php echo esc_html($title); ?></h3>
			<?php endif; ?>
		</<?php echo esc_html($tag); ?>>
		<?php
			endwhile;
		endif;
		?>
	</div>
</section>