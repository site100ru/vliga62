<?php
/**
 * Block: Услуга — текстовая секция. Содержимое — вложенные блоки Gutenberg.
 */
$id = !empty($block['anchor']) ? $block['anchor'] : 'service-content-' . $block['id'];
$className = !empty($block['className']) ? ' ' . $block['className'] : '';
$title = get_field('section_title');
?>
<section id="<?php echo esc_attr($id); ?>" class="section service-content<?php echo esc_attr($className); ?>">
	<div class="container">
		<?php if ($title): ?>
			<div class="section-title text-center">
				<h2 class="text-dark"><?php echo esc_html($title); ?></h2>
				<?php vl_title_points('justify-content-center'); ?>
			</div>
		<?php endif; ?>
		<div class="section-text__content service-content__body">
			<InnerBlocks />
		</div>
	</div>
</section>
