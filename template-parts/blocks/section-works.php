<?php
/**
 * Block Name: Секция Наши работы
 */
$id = 'section-works-' . $block['id'];
$className = !empty($block['className']) ? ' ' . $block['className'] : '';

$section_title = get_field('section_title');
$background_color = get_field('background_color') ?: 'light';
$show_breadcrumbs = get_field('show_breadcrumbs');
$breadcrumbs = get_field('breadcrumbs');
$items = get_field('items');

$section_class = 'section section-works';
$section_class .= $background_color === 'dark' ? ' bg-image text-white' : '';
?>
<section id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($section_class . $className); ?>">
	<div class="container">
		<?php if ($show_breadcrumbs) {
			vl_render_breadcrumbs($breadcrumbs);
		} ?>

		<?php if (!empty($section_title)): ?>
			<div class="section-title text-center mb-5">
				<h3 class="<?php echo $background_color === 'dark' ? 'text-white' : 'text-dark'; ?>">
					<?php echo esc_html($section_title); ?>
				</h3>
				<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/ico/points.webp" alt=""
					class="img-fluid" />
			</div>
		<?php endif; ?>

		<?php if (!empty($items) && is_array($items)): ?>
			<div class="row g-4">
				<?php foreach ($items as $item):
					$img_id = $item['image'] ?? 0;
					$img_url = $img_id ? wp_get_attachment_image_url($img_id, 'large') : '';
					$title = $item['title'] ?? '';
					$link = $item['link'] ?? '';
					?>
					<div class="col-12 col-md-6 col-xl-4">
						<a<?php echo $link ? ' href="' . esc_url($link) . '"' : ''; ?>
							class="work-item position-relative d-block overflow-hidden bg-linear-gradient">
							<?php if ($img_url): ?>
								<img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>"
									class="img-fluid work-image w-100" />
							<?php endif; ?>
							<div class="work-text text-white">
								<p><?php echo esc_html($title); ?></p>
							</div>
						</a>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
