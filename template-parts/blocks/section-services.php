<?php
$id = !empty($block['anchor']) ? $block['anchor'] : 'services';
$className = !empty($block['className']) ? ' ' . $block['className'] : '';
$title = get_field('section_title') ?: 'Наши услуги';
$items = get_field('items') ?: vl_home_defaults('services');
?>
<section id="<?php echo esc_attr($id); ?>" class="section section-services<?php echo esc_attr($className); ?>">
	<div class="container">
		<div class="section-title text-center">
			<h2 class="text-dark"><?php echo esc_html($title); ?></h2>
			<?php vl_title_points('justify-content-center'); ?>
		</div>

		<div class="row g-4">
			<?php foreach ($items as $i => $item):
				$img = vl_img_url($item['image'] ?? 0, $item['image_url'] ?? '', 'large');
				$link = $item['link'] ?? '';
				$tag = $link ? 'a' : 'div';
				?>
				<div class="col-12 col-md-6 reveal-card">
					<<?php echo $tag; ?><?php echo $link ? ' href="' . esc_url($link) . '"' : ''; ?>
						class="service-card work-item bg-linear-gradient d-block overflow-hidden position-relative<?php echo $i < 2 ? ' service-card--lg' : ''; ?>">
						<?php if ($img): ?>
							<img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($item['title'] ?? ''); ?>"
								class="work-image w-100 h-100" loading="lazy" />
						<?php endif; ?>
						<div class="work-text"><p><?php echo esc_html($item['title'] ?? ''); ?></p></div>
					</<?php echo $tag; ?>>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
