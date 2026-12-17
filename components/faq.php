<section class="faq section">
	<h2 class="title">FAQ</h2>
	<div class="faq-container">
		<?php if (have_rows('faq_item')):
			while (have_rows('faq_item')):
				the_row();
				$question = get_sub_field('faq_question');
				$answer = get_sub_field('faq_answer');
				?>
		<div class="faq-item">
			<div class="faq-question">
				<?php echo esc_html($question); ?> <span class="expand-icon">+</span>
			</div>
			<div class="faq-answer">
				<div class="faq-answer-text"><?php echo esc_html($answer); ?></div>
			</div>
		</div>
		<?php endwhile;
		endif;
		?>
	</div>
</section>