<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package andrew-excavation
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php
	$site_icon_url = get_site_icon_url();
	if ($site_icon_url):
		?>
	<link rel="icon" href="<?php echo esc_url($site_icon_url); ?>" />
	<?php endif; ?>

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
		rel="stylesheet">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<header class="<?php echo apply_filters('andrew_excavation_header_class', ''); ?>">
		<nav>
			<div class="logo">
				<a href="<?php echo esc_url(home_url('/')); ?>">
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
				</a>
			</div>
			<div class="hamburger">
				<span></span>
				<span></span>
				<span></span>
			</div>
			<div class="mobile-menu-panel">
				<?php
				// Output the WordPress menu with a custom walker
				wp_nav_menu(array(
					'theme_location' => 'primary',
					'menu_class' => 'main-menu',
					'container' => false,
					'walker' => new Custom_Nav_Walker(),
				));
				?>
				<div class="header-ctas">
					<?php
				// Use the same editable theme setting as the footer phone number.
				$phone_number = get_theme_mod('footer_phone');
				if ($phone_number):
					$phone_href = preg_replace('/[^0-9+]/', '', $phone_number);
					?>
					<a class="header-cta primary cta-button header-cta-phone"
						href="tel:<?php echo esc_attr($phone_href); ?>"><?php echo esc_html($phone_number); ?></a>
					<?php endif; ?>
					<a class="header-cta secondary cta-button header-cta-contact"
						href="<?php echo esc_url(home_url('/contact/')); ?>"><?php echo esc_html(get_theme_mod('header_quote_text', __('Get a Quote', 'andrew-excavation'))); ?></a>
				</div>
			</div>
		</nav>
	</header>