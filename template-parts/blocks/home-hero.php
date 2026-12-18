<?php
$id = !empty($block['anchor']) ? $block['anchor'] : 'home-hero-' . $block['id'];
$className = !empty($block['className']) ? ' ' . $block['className'] : '';

$slides = get_field('slides') ?: vl_home_defaults('hero_slides');
$logo = vl_img_url(get_field('logo'), vl_home_img('hero-logo.webp'), 'full');
$btn1_text = get_field('btn1_text') ?: 'Рассчитать проект';
$btn1_link = get_field('btn1_link') ?: '#order';
$btn2_text = get_field('btn2_text') ?: 'Узнать подробнее';

wp_enqueue_script('hero-carousel-animation', get_template_directory_uri() . '/assets/js/home.js', [], filemtime(get_template_directory() . '/assets/js/home.js'), true);
?>
<section id="<?php echo esc_attr($id); ?>" class="home-hero<?php echo esc_attr($className); ?>">
	<div id="carouselMain" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="7000">
		<div class="carousel-inner">
			<?php foreach ($slides as $i => $s):
				$service = !empty($s['service']) ? (int) $s['service'] : 0;
				if ($service) {
					$s['title'] = !empty($s['title']) ? $s['title'] : get_the_title($service);
				}
				$bg = ($service ? get_the_post_thumbnail_url($service, 'full') : '') ?: vl_img_url($s['image'] ?? 0, $s['image_url'] ?? '', 'full');
				$tag = $i === 0 ? 'h1' : 'h2';
				$more = $service ? get_permalink($service) : ($s['btn2_link'] ?? '');
				?>
				<div class="carousel-item<?php echo $i === 0 ? ' active' : ''; ?><?php echo !empty($s['text']) ? ' has-text' : ''; ?>">
					<div class="carousel-background parallax-home-section" style="background-image:url('<?php echo esc_url($bg); ?>')"></div>
					<div class="carousel-content">
						<div class="container home-hero__container text-center">
							<img src="<?php echo esc_url($logo); ?>" alt="ГК «Высшая лига»" width="210" height="210"
								class="carousel-center-image animate-up delay-1" />
							<?php if (!empty($s['title'])): ?>
								<<?php echo $tag; ?> class="carousel-title animate-up delay-2"><?php echo esc_html($s['title']); ?></<?php echo $tag; ?>>
							<?php endif; ?>
							<?php if (!empty($s['text'])): ?>
								<p class="carousel-text animate-up delay-3"><?php echo esc_html($s['text']); ?></p>
							<?php endif; ?>
							<div class="carousel-buttons animate-up delay-4">
								<a href="<?php echo esc_url($btn1_link); ?>" class="btn btn-primary"><?php echo esc_html($btn1_text); ?></a>
								<?php if ($more): ?>
									<a href="<?php echo esc_url($more); ?>" class="btn btn-outline-accent"><?php echo esc_html($btn2_text); ?></a>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if (count($slides) > 1): ?>
			<button class="carousel-control-prev" type="button" data-bs-target="#carouselMain" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Предыдущий</span>
			</button>
			<button class="carousel-control-next" type="button" data-bs-target="#carouselMain" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Следующий</span>
			</button>
		<?php endif; ?>
	</div>
</section>
