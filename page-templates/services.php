<?php
/**
 * Template Name: Services
 * Description: Custom services page template for Andrew Excavation.
 */
get_header();
?>

<?php
if (have_rows('flexible_content')):
	while (have_rows('flexible_content')):
		the_row();
		if (get_row_layout() == 'hero'):
			get_template_part('components/hero');
		elseif (get_row_layout() == 'center_text'):
			get_template_part('components/center-text');
		elseif (get_row_layout() == 'window_parallax_divider'):
			get_template_part('components/window-parallax-divider');
		elseif (get_row_layout() == 'cta'):
			get_template_part('components/cta-bar');
		elseif (get_row_layout() == 'full_width_image'):
			get_template_part('components/full-width-image');
		elseif (get_row_layout() == 'faq'):
			get_template_part('components/faq');
		elseif (get_row_layout() == 'sbs'):
			get_template_part('components/sbs');
		elseif (get_row_layout() == 'services'):
			get_template_part('components/services');
		elseif (get_row_layout() == 'carousel'):
			get_template_part('components/carousel');
		endif;
	endwhile;
endif;
?>

<?php
get_footer();
?>