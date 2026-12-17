<?php
/**
 * Архив услуг (/uslugi/): плитки услуг верхнего уровня
 *
 * @package vliga
 */

wp_enqueue_style('vl-home', get_template_directory_uri() . '/assets/css/home.css', [], filemtime(get_template_directory() . '/assets/css/home.css'));

$services = get_posts([
	'post_type' => 'service',
	'post_status' => 'publish',
	'post_parent' => 0,
	'numberposts' => -1,
	'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
]);

get_header();
?>

<main id="primary" class="site-main">
	<div class="container service-breadcrumbs">
		<?php vl_render_breadcrumbs([['label' => 'Услуги', 'link' => '']]); ?>
	</div>
	<section class="section section-services pt-0">
		<div class="container">
			<div class="section-title text-center">
				<h1 class="h2 text-dark">Услуги</h1>
				<?php vl_title_points('justify-content-center'); ?>
			</div>
			<div class="row g-4">
				<?php foreach ($services as $s):
					$img = get_the_post_thumbnail_url($s, 'large'); ?>
					<div class="col-12 col-md-6 reveal-card">
						<a href="<?php echo esc_url(get_permalink($s)); ?>"
							class="service-card work-item bg-linear-gradient d-block overflow-hidden position-relative">
							<?php if ($img): ?>
								<img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($s->post_title); ?>"
									class="work-image w-100 h-100" loading="lazy" />
							<?php endif; ?>
							<div class="work-text"><p><?php echo esc_html($s->post_title); ?></p></div>
						</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
