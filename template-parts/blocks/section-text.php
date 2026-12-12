<?php
$id = !empty($block['anchor']) ? $block['anchor'] : 'about';
$className = !empty($block['className']) ? ' ' . $block['className'] : '';
$title = get_field('section_title') ?: 'О компании';
$content = get_field('content') ?: vl_home_defaults('about_text');
$btn_text = get_field('btn_text') ?: 'Подробнее о компании';
$btn_link = get_field('btn_link');
?>
<section id="<?php echo esc_attr($id); ?>" class="section section-text<?php echo esc_attr($className); ?>">
	<div class="container">
		<div class="section-title text-center">
			<h2 class="text-dark"><?php echo esc_html($title); ?></h2>
			<?php vl_title_points('justify-content-center'); ?>
		</div>
		<div class="section-text__content reveal-up"><?php echo wp_kses_post($content); ?></div>
		<?php if ($btn_link): ?>
			<div class="text-center section-text__btn">
				<a href="<?php echo esc_url($btn_link); ?>" class="btn btn-primary"><?php echo esc_html($btn_text); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
