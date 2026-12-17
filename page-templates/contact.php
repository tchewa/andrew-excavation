<?php
/**
 * Template Name: Contact
 * Description: Custom homepage template for Andrew Excavation.
 */

$add_custom_class = true; // Set this based on your condition

// Pass the variable before including the header
global $header_class;
$header_class = $add_custom_class ? 'sticky' : '';
$ninja_form_id = get_post_meta(get_the_ID(), 'ninja_forms_form', true);
get_header();

$testimonial_section_title = get_field('testimonial_section_title');
?>

<div class="contact-form-section">
	<div class="contact-image"
		style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full') ?: get_template_directory_uri() . '/images/default-placeholder.jpg'; ?>');">
	</div>
	<div class="contact-form">
		<h1>Contact Us</h1>
		<?php
		if ($ninja_form_id) {
			echo do_shortcode('[ninja_form id="' . esc_attr($ninja_form_id) . '"]');
		} else {
			// Fallback if no form is selected in the dropdown
			echo '<p>No form selected. Please choose a form in the "Append a Ninja Form" dropdown in the page editor.</p>';
		}
		?>
		<p class="required-note" id="required-note">Fields marked with an * are required.</p>
	</div>
</div>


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