<?php
/**
 * Block: Услуга — шапка с логотипом, заголовком и кнопкой + хлебные крошки
 */
$id = !empty($block['anchor']) ? $block['anchor'] : 'service-hero-' . $block['id'];
$className = !empty($block['className']) ? ' ' . $block['className'] : '';
$service_id = !empty($post_id) ? (int) $post_id : get_the_ID();

$title = get_field('title') ?: get_the_title($service_id);
$bg = get_the_post_thumbnail_url($service_id, 'full') ?: '';
$btn_text = get_field('btn_text') ?: 'Рассчитать проект';
$btn_link = get_field('btn_link') ?: '#order';
$show_breadcrumbs = get_field('show_breadcrumbs');
$show_breadcrumbs = $show_breadcrumbs === null ? true : (bool) $show_breadcrumbs;
?>
<section id="<?php echo esc_attr($id); ?>" class="service-hero<?php echo esc_attr($className); ?>">
	<div class="service-hero__bg parallax-home-section"<?php echo $bg ? ' style="background-image:url(\'' . esc_url($bg) . '\')"' : ''; ?>></div>
	<div class="container service-hero__content text-center">
		<img src="<?php echo esc_url(vl_home_img('hero-logo.webp')); ?>" alt="ГК «Высшая лига»" width="210" height="210"
			class="service-hero__logo" />
		<h1 class="service-hero__title"><?php echo esc_html($title); ?></h1>
		<a href="<?php echo esc_url($btn_link); ?>" class="btn btn-primary"><?php echo esc_html($btn_text); ?></a>
	</div>
</section>
<?php if ($show_breadcrumbs && get_post_type($service_id) === 'service'): ?>
	<div class="container service-breadcrumbs">
		<?php vl_render_breadcrumbs(vl_service_breadcrumbs($service_id)); ?>
	</div>
<?php endif; ?>
