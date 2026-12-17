<?php
/**
 * Block: Услуга — картинки с подписью. По клику открывается окно Bootstrap со слайдером из всех фото блока.
 * Подпись — alt картинки (пусто — подпись из медиатеки, затем название файла).
 */
$id = !empty($block['anchor']) ? $block['anchor'] : 'service-gallery-' . $block['id'];
$className = !empty($block['className']) ? ' ' . $block['className'] : '';
$title = get_field('section_title');
$modal_id = $id . '-modal';
$carousel_id = $id . '-carousel';

$items = [];
foreach (get_field('images') ?: [] as $img_id) {
	$img_id = (int) $img_id;
	$thumb = wp_get_attachment_image_url($img_id, 'large');
	if (!$thumb) {
		continue;
	}
	$alt = trim((string) get_post_meta($img_id, '_wp_attachment_image_alt', true));
	if ($alt === '') {
		$alt = trim((string) wp_get_attachment_caption($img_id)) ?: get_the_title($img_id);
	}
	$items[] = ['thumb' => $thumb, 'full' => wp_get_attachment_image_url($img_id, 'full'), 'alt' => $alt];
}

if (!$items) {
	if (!empty($is_preview)) {
		echo '<p class="container py-4 text-muted">Картинки: выберите фото в настройках блока.</p>';
	}
	return;
}
$total = count($items);
?>
<section id="<?php echo esc_attr($id); ?>" class="section service-gallery<?php echo esc_attr($className); ?>">
	<div class="container">
		<?php if ($title): ?>
			<div class="section-title text-center">
				<h2 class="text-dark"><?php echo esc_html($title); ?></h2>
				<?php vl_title_points('justify-content-center'); ?>
			</div>
		<?php endif; ?>
		<div class="row g-4">
			<?php foreach ($items as $i => $it): ?>
				<div class="col-12 col-md-6 reveal-card">
					<a href="<?php echo esc_url($it['full']); ?>"
						class="service-card work-item bg-linear-gradient d-block overflow-hidden position-relative"
						data-bs-toggle="modal" data-bs-target="#<?php echo esc_attr($modal_id); ?>" data-slide="<?php echo (int) $i; ?>">
						<img src="<?php echo esc_url($it['thumb']); ?>" alt="<?php echo esc_attr($it['alt']); ?>" class="work-image w-100 h-100" loading="lazy" />
						<?php if ($it['alt']): ?>
							<div class="work-text"><p><?php echo esc_html($it['alt']); ?></p></div>
						<?php endif; ?>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if (empty($is_preview)): ?>
	<div class="modal fade service-gallery-modal" id="<?php echo esc_attr($modal_id); ?>" tabindex="-1" aria-label="Просмотр фото" aria-hidden="true">
		<div class="modal-dialog modal-fullscreen">
			<div class="modal-content">
				<div class="service-gallery-modal__bar">
					<span class="service-gallery-modal__counter"><span data-gallery-current>1</span> / <?php echo (int) $total; ?></span>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Закрыть"></button>
				</div>
				<div id="<?php echo esc_attr($carousel_id); ?>" class="carousel slide service-gallery-modal__carousel" data-bs-interval="false" data-bs-touch="true" data-bs-keyboard="false" tabindex="-1">
					<div class="carousel-inner">
						<?php foreach ($items as $i => $it): ?>
							<div class="carousel-item<?php echo $i === 0 ? ' active' : ''; ?>">
								<figure class="service-gallery-modal__figure">
									<img data-src="<?php echo esc_url($it['full']); ?>" alt="<?php echo esc_attr($it['alt']); ?>" />
									<?php if ($it['alt']): ?>
										<figcaption><?php echo esc_html($it['alt']); ?></figcaption>
									<?php endif; ?>
								</figure>
							</div>
						<?php endforeach; ?>
					</div>
					<?php if ($total > 1): ?>
						<button class="carousel-control-prev" type="button" data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="prev">
							<span class="carousel-control-prev-icon" aria-hidden="true"></span>
							<span class="visually-hidden">Предыдущее фото</span>
						</button>
						<button class="carousel-control-next" type="button" data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="next">
							<span class="carousel-control-next-icon" aria-hidden="true"></span>
							<span class="visually-hidden">Следующее фото</span>
						</button>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			var modal = document.getElementById('<?php echo esc_js($modal_id); ?>');
			var carouselEl = document.getElementById('<?php echo esc_js($carousel_id); ?>');
			if (!modal || !carouselEl || !window.bootstrap) return;
			var carousel = bootstrap.Carousel.getOrCreateInstance(carouselEl, { interval: false, ride: false, keyboard: false });
			var items = carouselEl.querySelectorAll('.carousel-item');
			var current = modal.querySelector('[data-gallery-current]');

			// фото в полном размере грузятся только при открытии окна
			function load(i) {
				var img = items[i] && items[i].querySelector('img[data-src]');
				if (img) { img.src = img.getAttribute('data-src'); img.removeAttribute('data-src'); }
			}

			modal.addEventListener('show.bs.modal', function (e) {
				var i = parseInt((e.relatedTarget && e.relatedTarget.getAttribute('data-slide')) || '0', 10);
				items.forEach(function (el, n) { el.classList.toggle('active', n === i); });
				current.textContent = i + 1;
				load(i); load(i + 1); load(i - 1 < 0 ? items.length - 1 : i - 1);
			});
			modal.addEventListener('shown.bs.modal', function () { carouselEl.focus(); });
			carouselEl.addEventListener('slide.bs.carousel', function (e) {
				current.textContent = e.to + 1;
				load(e.to); load((e.to + 1) % items.length);
			});
			modal.addEventListener('keydown', function (e) {
				if (e.key === 'ArrowLeft') carousel.prev();
				if (e.key === 'ArrowRight') carousel.next();
			});
		});
	</script>
<?php endif; ?>
