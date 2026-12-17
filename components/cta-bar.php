<?php
$cta_text = get_sub_field('cta_text');
$cta_link = get_sub_field('cta_link');
?>
<div class="cta-bar">
	<a href="<?php echo esc_url($cta_link); ?>" class="primary cta-button"><?php echo esc_html($cta_text); ?></a>
</div>