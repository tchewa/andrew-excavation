<!-- Footer -->
<footer>
	<?php wp_footer(); ?>
	<div class="footer-content">
		<div class="footer-logo">
			<?php
			$custom_logo_url = get_theme_mod('logo', get_template_directory_uri() . '/images/ae-logo.png');
			if ($custom_logo_url) {
				?>
			<img src="<?php echo esc_url($custom_logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> Logo">
			<?php
			} else {
				echo '<span class="site-title">' . esc_html(get_bloginfo('name')) . '</span>';
			}
			?>
		</div>
		<div class="social-icons">
			<h3>Follow Us</h3>
			<div class="icons">
				<?php if ($instagram = get_theme_mod('footer_instagram')): ?>
				<a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener noreferrer">
					<img src="<?php echo get_template_directory_uri(); ?>/images/ae-instagram-black.png" alt="instagram icon" />
				</a>
				<?php endif; ?>
				<?php if ($facebook = get_theme_mod('footer_facebook')): ?>
				<a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener noreferrer">
					<img src="<?php echo get_template_directory_uri(); ?>/images/ae-facebook-black.png" alt="facebook icon" />
				</a>
				<?php endif; ?>
				<?php if ($yelp = get_theme_mod('footer_yelp')): ?>
				<a href="<?php echo esc_url($yelp); ?>" target="_blank" rel="noopener noreferrer">
					<img src="<?php echo get_template_directory_uri(); ?>/images/ae-yelp-black.png" alt="yelp icon" />
				</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</footer>