<?php
$center_text_headline = get_sub_field('center_text_headline');
$center_text_paragraph = get_sub_field('center_text_paragraph');
?>

<!-- Center Text Section -->
<section class="center-text section" id="center-text">
	<div class="center-text-content">
		<h2><?php echo esc_html($center_text_headline); ?></h2>
		<p><?php echo esc_html($center_text_paragraph); ?></p>
	</div>
</section>