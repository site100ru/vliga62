<?php
$id = !empty($block['anchor']) ? $block['anchor'] : 'order';
$className = !empty($block['className']) ? ' ' . $block['className'] : '';
$title = get_field('section_title') ?: 'Рассчитаем стоимость работ';
$img = vl_img_url(get_field('image'), vl_home_img('order.webp'), 'full');
$form_id = function_exists('wpcf7_contact_form') ? vl_order_form_id() : 0;
?>
<section id="<?php echo esc_attr($id); ?>" class="section-order<?php echo esc_attr($className); ?>">
	<div class="section-order__form-col">
		<div class="section-order__inner">
			<div class="section-title text-end">
				<h2 class="text-white"><?php echo esc_html($title); ?></h2>
				<?php vl_title_points('justify-content-end'); ?>
			</div>

			<?php if ($form_id): ?>
				<?php echo do_shortcode('[contact-form-7 id="' . $form_id . '" html_class="order-form"]'); ?>
			<?php elseif (current_user_can('edit_posts')): ?>
				<p class="text-white">Создайте в Contact Form 7 форму «<?php echo esc_html(VL_ORDER_FORM_TITLE); ?>».</p>
			<?php endif; ?>
		</div>
	</div>
	<div class="section-order__image" style="background-image:url('<?php echo esc_url($img); ?>')" role="img"
		aria-label="Парк спецтехники ГК «Высшая лига»"></div>
</section>
<script>
	(function () {
		function fileName(input) {
			var box = input.closest('.order-form__file');
			if (!box) return;
			var out = box.querySelector('.order-form__file-name');
			out.textContent = input.files && input.files.length ? input.files[0].name : out.dataset.empty;
		}
		document.addEventListener('change', function (e) {
			if (e.target.matches('.order-form input[type=file]')) fileName(e.target);
		});
		document.addEventListener('wpcf7mailsent', function (e) {
			e.target.querySelectorAll('.order-form__file input[type=file]').forEach(fileName);
		});
	})();
</script>
