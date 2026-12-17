<?php
/**
 * Block Name: Секция Сертификаты
 */
$uid = preg_replace('/[^a-zA-Z0-9_]/', '', $block['id']);
$id = 'section-certificates-' . $uid;
$className = !empty($block['className']) ? ' ' . $block['className'] : '';

$section_title = get_field('section_title');
$background_color = get_field('background_color') ?: 'light';
$images = get_field('images');
$images = is_array($images) ? array_values(array_filter($images)) : [];

$section_class = 'section section-certificates';
$section_class .= $background_color === 'dark' ? ' bg-image text-white' : ' text-dark';

$carousel_id = 'certCarousel-' . $uid;
$modal_id = 'imageModal-' . $uid;
$modal_img_id = 'modalImage-' . $uid;
$slides = array_chunk($images, 4); // по 4 на слайд (col-xl-3)
?>
<section id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($section_class . $className); ?>">
	<div class="container-fluid">
		<?php if (!empty($section_title)): ?>
			<div class="section-title text-center mb-5">
				<h3 class="<?php echo $background_color === 'dark' ? 'text-white' : 'text-dark'; ?>">
					<?php echo esc_html($section_title); ?>
				</h3>
				<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/ico/points.webp" alt=""
					class="img-fluid" />
			</div>
		<?php endif; ?>

		<?php if ($slides): ?>
			<div id="<?php echo esc_attr($carousel_id); ?>" class="carousel slide">
				<div class="carousel-inner">
					<?php foreach ($slides as $si => $slide): ?>
						<div class="carousel-item<?php echo $si === 0 ? ' active' : ''; ?>">
							<div class="row g-4 justify-content-center">
								<?php foreach ($slide as $img_id):
									$url = wp_get_attachment_image_url($img_id, 'full');
									if (!$url) {
										continue;
									}
									$thumb = wp_get_attachment_image_url($img_id, 'large') ?: $url;
									$alt = get_post_meta($img_id, '_wp_attachment_image_alt', true);
									?>
									<div class="col-6 col-lg-4 col-xl-3">
										<div class="certificate-item">
											<a href="<?php echo esc_url($url); ?>" data-bs-toggle="modal"
												data-bs-target="#<?php echo esc_attr($modal_id); ?>">
												<img src="<?php echo esc_url($thumb); ?>" class="img-fluid"
													alt="<?php echo esc_attr($alt ?: 'Сертификат'); ?>" />
												<div class="overlay">
													<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/ico/zoom-icon.svg"
														alt="Zoom" class="zoom-icon" />
												</div>
											</a>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if (count($slides) > 1): ?>
					<button class="carousel-control-prev" type="button"
						data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="prev">
						<span class="carousel-control-prev-icon"></span>
					</button>
					<button class="carousel-control-next" type="button"
						data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="next">
						<span class="carousel-control-next-icon"></span>
					</button>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php if ($slides): ?>
	<!-- Модальное окно -->
	<div class="modal fade" id="<?php echo esc_attr($modal_id); ?>" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content bg-transparent border-0">
				<button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal"
					aria-label="Закрыть"></button>
				<div class="modal-body p-0">
					<img src="" alt="Просмотр изображения" id="<?php echo esc_attr($modal_img_id); ?>"
						class="img-fluid w-100 modal-cert-image" />
				</div>
			</div>
		</div>
	</div>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			var modal = document.getElementById('<?php echo esc_js($modal_id); ?>');
			if (modal && modal.parentNode !== document.body) { document.body.appendChild(modal); }
			document.querySelectorAll('#<?php echo esc_js($id); ?> .certificate-item a').forEach(function (link) {
				link.addEventListener('click', function () {
					document.getElementById('<?php echo esc_js($modal_img_id); ?>').setAttribute('src', this.getAttribute('href'));
				});
			});
		});
	</script>
<?php endif; ?>
