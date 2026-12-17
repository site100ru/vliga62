<?php
/**
 * Block: Услуга — плитки подуслуг (по умолчанию — дочерние услуги текущей)
 */
$id = !empty($block['anchor']) ? $block['anchor'] : 'service-children-' . $block['id'];
$className = !empty($block['className']) ? ' ' . $block['className'] : '';
$service_id = !empty($post_id) ? (int) $post_id : get_the_ID();
$title = get_field('section_title');

$ids = get_field('items');
if (empty($ids)) {
	$ids = get_posts([
		'post_type' => 'service',
		'post_status' => 'publish',
		'post_parent' => $service_id,
		'numberposts' => -1,
		'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
		'fields' => 'ids',
	]);
	// Подуслуга (своих дочерних нет): показываем остальные подуслуги того же раздела
	$parent_id = (int) wp_get_post_parent_id($service_id);
	if (empty($ids) && $parent_id) {
		$ids = get_posts([
			'post_type' => 'service',
			'post_status' => 'publish',
			'post_parent' => $parent_id,
			'post__not_in' => [$service_id],
			'numberposts' => -1,
			'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
			'fields' => 'ids',
		]);
	}
}

if (empty($ids)) {
	if (!empty($is_preview)) {
		echo '<p class="container py-4 text-muted">Подуслуги: у этой услуги нет дочерних услуг — блок на сайте не выводится.</p>';
	}
	return;
}
?>
<section id="<?php echo esc_attr($id); ?>" class="section service-children<?php echo esc_attr($className); ?>">
	<div class="container">
		<?php if ($title): ?>
			<div class="section-title text-center">
				<h2 class="text-dark"><?php echo esc_html($title); ?></h2>
				<?php vl_title_points('justify-content-center'); ?>
			</div>
		<?php endif; ?>
		<div class="row g-4">
			<?php foreach ($ids as $child_id):
				$img = get_the_post_thumbnail_url($child_id, 'large');
				$name = get_the_title($child_id);
				?>
				<div class="col-12 col-md-6 reveal-card">
					<a href="<?php echo esc_url(get_permalink($child_id)); ?>"
						class="service-card work-item bg-linear-gradient d-block overflow-hidden position-relative">
						<?php if ($img): ?>
							<img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" class="work-image w-100 h-100"
								loading="lazy" />
						<?php endif; ?>
						<div class="work-text"><p><?php echo esc_html($name); ?></p></div>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
