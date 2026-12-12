<?php
$id = !empty($block['anchor']) ? $block['anchor'] : 'process';
$className = !empty($block['className']) ? ' ' . $block['className'] : '';
$title = get_field('section_title') ?: 'Как мы работаем';
$steps = get_field('steps') ?: vl_home_defaults('process');
$note = get_field('note') ?: 'Это общие этапы. Для каждого конкретного проекта могут быть свои дополнительные этапы.';
?>
<section id="<?php echo esc_attr($id); ?>" class="section section-process<?php echo esc_attr($className); ?>">
	<div class="container">
		<div class="section-title text-center">
			<h2 class="text-dark"><?php echo esc_html($title); ?></h2>
			<?php vl_title_points('justify-content-center'); ?>
		</div>

		<div class="row g-4 process-steps">
			<?php foreach ($steps as $i => $step):
				$icon = vl_img_url($step['icon'] ?? 0, $step['icon_url'] ?? '', 'thumbnail');
				?>
				<div class="col-12 col-sm-6 col-lg-3 process-step reveal-card">
					<div class="process-step__head">
						<span class="process-step__num"><?php echo (int) $i + 1; ?></span>
						<?php if ($icon): ?>
							<img src="<?php echo esc_url($icon); ?>" alt="" width="70" height="70" loading="lazy" />
						<?php endif; ?>
					</div>
					<h3 class="process-step__title"><?php echo esc_html($step['title'] ?? ''); ?></h3>
					<p class="process-step__text"><?php echo esc_html($step['text'] ?? ''); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ($note): ?>
			<p class="process-note text-center"><?php echo esc_html($note); ?></p>
		<?php endif; ?>
	</div>
</section>
