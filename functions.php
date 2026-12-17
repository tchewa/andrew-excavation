<?php
/**
 * Andrew Excavation Theme Functions
 */


/* ==========================================================================
	 Theme setup
	 ========================================================================== */

function andrew_excavation_setup()
{
	add_theme_support('post-thumbnails');

	register_nav_menus([
		'primary' => __('Primary Menu', 'andrew-excavation'),
	]);

	// Remove WordPress's built-in block patterns from the editor inserter
	remove_theme_support('core-block-patterns');
}
add_action('after_setup_theme', 'andrew_excavation_setup');


/* ==========================================================================
	 Styles & scripts
	 ========================================================================== */

function andrew_excavation_enqueue_assets()
{
	// Main stylesheet (imports the other CSS files)
	wp_enqueue_style(
		'andrew-excavation-main-style',
		get_stylesheet_uri(),
		[],
		'1.0.0'
	);

	wp_enqueue_script(
		'custom-scripts',
		get_theme_file_uri('/js/scripts.js'),
		[],
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'smooth-scroll',
		get_theme_file_uri('/js/smooth-scroll.js'),
		[],
		'1.0',
		true
	);
}
add_action('wp_enqueue_scripts', 'andrew_excavation_enqueue_assets');


/* ========================================================================
	 Portfolio slider (only loads when a template sets the flag)
	 ========================================================================== */

global $has_portfolio_slider;
$has_portfolio_slider = false;

function enqueue_portfolio_slider_scripts()
{
	global $has_portfolio_slider;

	if (!$has_portfolio_slider) {
		return;
	}

	wp_enqueue_script('jquery');

	wp_enqueue_style('slick-css', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css', [], '1.9.0');
	wp_enqueue_style('slick-theme-css', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css', ['slick-css'], '1.9.0');

	wp_enqueue_script('slick-js', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js', ['jquery'], '1.9.0', true);
	wp_enqueue_script('portfolio-slider-init', get_theme_file_uri('/js/portfolio-slider-init.js'), ['slick-js'], '1.0', true);
}
// Runs in the footer so templates have a chance to set the flag first
add_action('wp_footer', 'enqueue_portfolio_slider_scripts', 10);


/* ==========================================================================
	 Customizer: logo, social links, phone
	 ========================================================================== */

function mytheme_customize_register($wp_customize)
{
	// Logo
	$wp_customize->add_setting('logo', [
		'default' => get_template_directory_uri() . '/images/ae-logo.png',
		'sanitize_callback' => 'esc_url_raw',
	]);
	$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'logo', [
		'label' => __('Logo', 'andrew-excavation'),
		'section' => 'title_tagline',
		'settings' => 'logo',
	]));

	$wp_customize->remove_control('blogdescription');

	// Social URLs
	$social = [
		'footer_instagram' => __('Instagram URL', 'andrew-excavation'),
		'footer_facebook' => __('Facebook URL', 'andrew-excavation'),
		'footer_yelp' => __('Yelp URL', 'andrew-excavation'),
	];
	foreach ($social as $id => $label) {
		$wp_customize->add_setting($id, ['sanitize_callback' => 'esc_url_raw']);
		$wp_customize->add_control($id, [
			'label' => $label,
			'section' => 'title_tagline',
			'type' => 'url',
		]);
	}

	// Phone number
	$wp_customize->add_setting('footer_phone', ['sanitize_callback' => 'sanitize_text_field']);
	$wp_customize->add_control('footer_phone', [
		'label' => __('Phone Number', 'andrew-excavation'),
		'section' => 'title_tagline',
		'type' => 'text',
	]);

	// Header quote button text
	$wp_customize->add_setting('header_quote_text', [
		'default' => __('Get a Quote', 'andrew-excavation'),
		'sanitize_callback' => 'sanitize_text_field',
	]);
	$wp_customize->add_control('header_quote_text', [
		'label' => __('Header CTA Button Text', 'andrew-excavation'),
		'section' => 'title_tagline',
		'type' => 'text',
	]);
}
add_action('customize_register', 'mytheme_customize_register');


/* ==========================================================================
	 Header class filter
	 ========================================================================== */

function andrew_excavation_header_class($default = '')
{
	global $header_class;
	return isset($header_class) ? esc_attr($header_class) : $default;
}
add_filter('andrew_excavation_header_class', 'andrew_excavation_header_class', 10, 1);


/* ==========================================================================
	 Custom nav walker
	 ========================================================================== */

class Custom_Nav_Walker extends Walker_Nav_Menu
{
	// Submenu wrapper, with a back arrow as the first item
	function start_lvl(&$output, $depth = 0, $args = null)
	{
		$indent = str_repeat("\t", $depth);
		$output .= "\n$indent<ul class=\"submenu\">\n";
		$output .= "$indent\t<li><a href=\"#\" class=\"back-arrow\">←</a></li>\n";
	}

	// Menu item
	function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
	{
		// The page-list fallback passes $args as an array; normalize it
		$args = (object) $args;

		$indent = $depth ? str_repeat("\t", $depth) : '';

		$classes = empty($item->classes) ? [] : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		if (in_array('menu-item-has-children', $classes, true)) {
			$classes[] = 'has-submenu';
		}

		$class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
		$class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

		$id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
		$id = $id ? ' id="' . esc_attr($id) . '"' : '';

		$output .= $indent . '<li' . $id . $class_names . '>';

		$atts = [
			'title' => $item->attr_title ?? '',
			'target' => $item->target ?? '',
			'rel' => $item->xfn ?? '',
			'href' => $item->url ?? '',
			'class' => $depth === 0 ? 'menu-item' : '',
		];
		$atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args);

		$attributes = '';
		foreach ($atts as $attr => $value) {
			if (!empty($value)) {
				$value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$item_output = $args->before ?? '';
		$item_output .= '<a' . $attributes . '>';
		$item_output .= ($args->link_before ?? '') . apply_filters('the_title', $item->title, $item->ID) . ($args->link_after ?? '');
		$item_output .= '</a>';
		$item_output .= $args->after ?? '';

		$output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
	}
}


/* ==========================================================================
	 Admin cleanup (pages-only site)
	 ========================================================================== */

// Sidebar: hide Posts, Comments, and Appearance → Patterns
add_action('admin_menu', function () {
	global $submenu;

	remove_menu_page('edit.php');
	remove_menu_page('edit-comments.php');

	// Remove any Appearance submenu link pointing to patterns (slug varies by WP version)
	foreach ($submenu['themes.php'] ?? [] as $i => $item) {
		if (str_contains($item[2], 'pattern') || str_contains($item[2], 'wp_block')) {
			unset($submenu['themes.php'][$i]);
		}
	}
}, 999);

// Admin bar: hide the comments bubble and "+ New → Post"
add_action('admin_bar_menu', function ($bar) {
	$bar->remove_node('comments');
	$bar->remove_node('new-post');
}, 999);

// Dashboard: hide the Quick Draft widget
add_action('wp_dashboard_setup', function () {
	remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
});

// Disable the block editor for pages USING FLEXIBLE CONTENT MODULE
add_action( 'init', function () {
    remove_post_type_support( 'page', 'editor' );
}, 100 );