<?php
/**
 * Component: Testimonial Carousel
 * Description: Reusable Slick carousel for testimonials added to the Carousel layout.
 */

global $has_portfolio_slider;
$has_portfolio_slider = true;
$carousel_section_title = get_sub_field('carousel_section_title');

if (have_rows('carousel_item')):
	?>
<section class="reviews section">
	<h2 class="title"><?php echo esc_html($carousel_section_title ?: 'What Our Clients Say'); ?></h2>
	<div class="portfolio-slider">
		<?php while (have_rows('carousel_item')):
				the_row();
				$testimonial_name = get_sub_field('name');
				$testimonial_quote = get_sub_field('quote');
				?>
		<div class="review-card">
			<div class="quote-icon">
				<img src="<?php echo esc_url(get_template_directory_uri() . '/images/quote-icon.png'); ?>" alt="">
			</div>
			<div class="review-content">
				<h3 class="author"><?php echo esc_html($testimonial_name); ?></h3>
				<p class="review-text">&ldquo;<?php echo esc_html($testimonial_quote); ?>&rdquo;</p>
			</div>
		</div>
		<?php endwhile; ?>
	</div>
</section>
<?php endif; ?>