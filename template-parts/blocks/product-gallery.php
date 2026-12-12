<?php
/**
 * Block Name: Галерея (товар / работа)
 */
$uid = preg_replace('/[^a-zA-Z0-9_]/', '', $block['id']);
$id = 'product-gallery-' . $uid;
$className = !empty($block['className']) ? ' ' . $block['className'] : '';

$show_breadcrumbs = get_field('show_breadcrumbs');
$breadcrumbs = get_field('breadcrumbs');
$title = get_field('title');
$images = get_field('images');
$content = get_field('content');

$images = is_array($images) ? array_values(array_filter($images)) : [];
$carousel_id = 'carousel-' . $uid;
$gallery_id = 'gallery-' . $uid;
$wrapper_id = 'galleryWrapper-' . $uid;
?>
<?php if (!empty($title)): ?>
	<section class="hero-section single-service-page-1">
		<div class="single-service-page-1">
			<div class="container position-relative">
				<div class="row">
					<div class="col hero-content">
						<h1><?php echo esc_html($title); ?></h1>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- SINGLE PRODUCT SECTION -->
<section id="<?php echo esc_attr($id); ?>"
	class="section text-dark section-about section-grid<?php echo esc_attr($className); ?>">
	<div class="container pb-5 single-product">
		<?php if ($show_breadcrumbs) {
			vl_render_breadcrumbs($breadcrumbs);
		} ?>

		<div class="row justify-content-center">
			<div class="col-12 col-md-6 mb-4 mb-md-0 section-image">
				<?php if ($images): ?>
					<div id="<?php echo esc_attr($carousel_id); ?>" class="carousel slide" data-bs-ride="false"
						data-bs-interval="false">
						<div class="carousel-inner rounded">
							<?php $n = 0;
							foreach ($images as $img_id):
								$url = wp_get_attachment_image_url($img_id, 'large');
								if (!$url) {
									continue;
								}
								$alt = get_post_meta($img_id, '_wp_attachment_image_alt', true);
								?>
								<div class="carousel-item gallery-2691-wrapper<?php echo $n === 0 ? ' active' : ''; ?>">
									<button type="button" class="gallery-2691"
										onclick="galleryOn_<?php echo $uid; ?>(<?php echo (int) $n; ?>);">
										<div class="single-product-img approximation img-wrapper position-relative">
											<img src="<?php echo esc_url($url); ?>" class="d-block w-100" loading="lazy"
												alt="<?php echo esc_attr($alt); ?>" />
											<div class="overlay">
												<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/ico/zoom-icon.svg"
													alt="Zoom" class="zoom-icon" />
											</div>
										</div>
									</button>
								</div>
								<?php $n++;
							endforeach; ?>
						</div>
						<?php if ($n > 1): ?>
							<button class="carousel-control-prev" type="button"
								data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="prev">
								<span class="carousel-control-prev-icon" aria-hidden="true"></span>
								<span class="visually-hidden">Previous</span>
							</button>
							<button class="carousel-control-next" type="button"
								data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="next">
								<span class="carousel-control-next-icon" aria-hidden="true"></span>
								<span class="visually-hidden">Next</span>
							</button>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<!-- Пустая колонка -->
			<div class="d-none d-xl-block col-xl-1"></div>

			<div class="col-12 col-md-5 text-dark">
				<?php echo wp_kses_post($content); ?>
			</div>
		</div>
	</div>
</section>

<?php if ($images): ?>
	<!-- Gallery wrapper -->
	<div id="<?php echo esc_attr($wrapper_id); ?>"
		style="background: rgba(0, 0, 0, 0.85); display: none; position: fixed; top: 0; bottom: 0; left: 0; right: 0; z-index: 9999;">
		<div id="<?php echo esc_attr($gallery_id); ?>" class="carousel slide" data-bs-ride="false"
			data-bs-interval="false" style="display: none; position: fixed; top: 0; height: 100%; width: 100%">
			<div class="carousel-inner h-100">
				<?php $n = 0;
				foreach ($images as $img_id):
					$url = wp_get_attachment_image_url($img_id, 'full');
					if (!$url) {
						continue;
					}
					$alt = get_post_meta($img_id, '_wp_attachment_image_alt', true);
					?>
					<div class="carousel-item carousel-item-2 h-100<?php echo $n === 0 ? ' active' : ''; ?>">
						<div class="row align-items-center h-100">
							<div class="col text-center">
								<img src="<?php echo esc_url($url); ?>" class="img-fluid" loading="lazy"
									style="max-width: 75vw; max-height: 75vh" alt="<?php echo esc_attr($alt); ?>" />
							</div>
						</div>
					</div>
					<?php $n++;
				endforeach; ?>
			</div>
			<?php if ($n > 1): ?>
				<button class="carousel-control-prev" type="button" data-bs-target="#<?php echo esc_attr($gallery_id); ?>"
					data-bs-slide="prev">
					<span class="carousel-control-prev-icon" aria-hidden="true"></span>
					<span class="visually-hidden">Previous</span>
				</button>
				<button class="carousel-control-next" type="button" data-bs-target="#<?php echo esc_attr($gallery_id); ?>"
					data-bs-slide="next">
					<span class="carousel-control-next-icon" aria-hidden="true"></span>
					<span class="visually-hidden">Next</span>
				</button>
			<?php endif; ?>
		</div>

		<!-- Кнопка закрытия галереи -->
		<button type="button" onclick="closeGallery_<?php echo $uid; ?>();" class="btn-close btn-close-white"
			style="position: fixed; top: 25px; right: 25px; z-index: 99999" aria-label="Close"></button>
	</div>

	<script>
		function galleryOn_<?php echo $uid; ?>(index) {
			var wrapper = document.getElementById('<?php echo esc_js($wrapper_id); ?>');
			var gallery = document.getElementById('<?php echo esc_js($gallery_id); ?>');
			// Переносим в body, чтобы fixed не зависел от родительских трансформаций
			if (wrapper.parentNode !== document.body) { document.body.appendChild(wrapper); }
			wrapper.style.display = 'block';
			gallery.style.display = 'block';
			if (window.bootstrap && bootstrap.Carousel) {
				bootstrap.Carousel.getOrCreateInstance(gallery, { interval: false, ride: false }).to(index || 0);
			}
		}
		function closeGallery_<?php echo $uid; ?>() {
			document.getElementById('<?php echo esc_js($wrapper_id); ?>').style.display = 'none';
			document.getElementById('<?php echo esc_js($gallery_id); ?>').style.display = 'none';
		}
	</script>
<?php endif; ?>
<!-- /SINGLE PRODUCT SECTION -->
