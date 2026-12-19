<?php
/**
 * Шапка сайта
 * Test 4
 * Обновленный код для header.php с использованием новой структуры ACF полей
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<header class="d-none d-lg-block <?php echo theme_header_class(); ?>">
		<nav class="header-nav-top navbar navbar-expand-lg navbar-light d-none d-lg-flex py-2<?php echo vl_overlay_header() ? ' bg-transparent' : ''; ?>">
			<div class="container">
				<div class="collapse navbar-collapse">
					<ul class="navbar-nav ms-auto align-items-center">
						<li class="nav-item">
							<!-- Адрес -->
							<div class="d-flex align-items-center gap-3 lh-1 nav-link-text">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/location-ico.svg" />
								<span class="local">
									<?php echo esc_html(vl_contact('address')); ?>
								</span>
							</div>
						</li>

						<li class="nav-item">
							<!-- Время работы -->
							<div class="d-flex align-items-center gap-3 lh-1 nav-link-text">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/clock-ico.svg" />
								<span class="time">
									<?php echo esc_html(vl_contact('work_hours')); ?>
								</span>
							</div>
						</li>
						<li class="nav-item">
							<button class="nav-link d-flex align-items-center gap-3 lh-1 p-0" data-bs-toggle="modal"
								data-bs-target="#callbackModal">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/callback-ico.svg" />
								Обратный звонок
							</button>
						</li>

						<?php foreach (array_slice(vl_contact_phones(), 0, 2) as $i => $p): ?>
							<li class="nav-item">
								<!-- Телефон <?php echo $i + 1; ?> -->
								<a class="top-menu-tel nav-link d-flex align-items-center gap-3 lh-1" href="<?php echo esc_attr(vl_tel_href($p['number'])); ?>">
									<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/mobile-phone-ico.svg" />
									<?php echo esc_html($p['number']); ?>
								</a>
							</li>
						<?php endforeach; ?>

						<?php vl_contact_icons(true, 'nav-link ico-button'); ?>
					</ul>
				</div>
			</div>
		</nav>

		<nav class="header-nav-bottom navbar navbar-expand-lg navbar-light py-0<?php echo vl_overlay_header() ? ' bg-transparent' : ''; ?>" id="header-nav-bottom">
			<div class="container">
				<a class="navbar-brand" href="<?php echo home_url('/'); ?>">
					<img src="<?php echo get_template_directory_uri(); ?>/assets/img/<?php echo vl_overlay_header() ? 'logo-light.webp' : 'logo-dark.webp'; ?>" />
				</a>

				<div class="d-flex d-lg-none flex-column top-menu-tel-wrapper gap-1 my-2">
					<?php foreach (array_slice(vl_contact_phones(), 0, 2) as $i => $p): ?>
						<!-- Телефон <?php echo $i + 1; ?> -->
						<a class="top-menu-tel nav-link" href="<?php echo esc_attr(vl_tel_href($p['number'])); ?>">
							<?php if ($i > 0): ?>
							<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/mobile-phone-ico.svg" />
							<?php endif; ?>
							<?php echo esc_html($p['number']); ?>
						</a>
					<?php endforeach; ?>

					<!-- Время работы -->
					<div class="d-flex align-items-center gap-3 lh-1 mb-0">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/clock-ico.svg" />
						<?php echo esc_html(vl_contact('work_hours')); ?>
					</div>
				</div>

				<button class="navbar-toggler mx-3 me-0 mx-lg-auto mb-3 mb-sm-0" type="button" data-bs-toggle="collapse"
					data-bs-target="#mobail-header-collapse" aria-controls="mobail-header-collapse" aria-expanded="false"
					aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="mobail-header-collapse">
					<?php
					// Вывод основного меню
					wp_nav_menu(array(
						'theme_location' => 'primary-menu',
						'menu_class' => 'navbar-nav align-items-start align-items-lg-center ms-auto mb-2 mb-lg-0',
						'container' => false,
						'fallback_cb' => false,
						'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						'walker' => new Mega_Walker_Nav_Menu(),
					));
					?>

					<!-- Mobile menu -->
					<ul class="navbar-nav d-lg-none">
						<li class="nav-item">
							<button class="nav-link text-dark" data-bs-toggle="modal" data-bs-target="#callbackModal">
								Обратный звонок
							</button>
						</li>
						<li class="nav-item d-lg-none text-dark mobile-contacts">

							<!-- Адрес -->
							<div>
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/location-ico.svg"
									style="width: 10px" class="me-1" />
								<?php echo esc_html(vl_contact('address')); ?>
							</div>

							<?php $p = vl_contact_phones(); if ($p): ?>
								<!-- Телефон 1 -->
								<a class="top-menu-tel nav-link fw-bold" href="<?php echo esc_attr(vl_tel_href($p[0]['number'])); ?>">
									<?php echo esc_html($p[0]['number']); ?>
								</a>
							<?php endif; ?>

							<!-- Время работы -->
							<div class="mb-2 d-flex align-items-center text-nowrap">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/clock-ico.svg" style="width: 10px"
									class="me-1" />
								<?php echo esc_html(vl_contact('work_hours')); ?>
							</div>

						</li>
						<li class="nav-item d-lg-none pb-4">
							<?php vl_contact_icons(true, 'ico-button pe-2', false); ?>
						</li>
					</ul>
					<!-- End mobile menu -->
				</div>
			</div>
		</nav>
	</header>

	<header id="sliding-header" class="shadow">
		<!-- Header nav bottom -->
		<nav class="header-nav-bottom navbar navbar-expand-lg navbar-light py-lg-0">
			<div class="container">
				<a class="navbar-brand" href="<?php echo home_url('/'); ?>">
					<img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo-dark.webp" />
				</a>

				<div class="d-none d-sm-block d-lg-none flex-column top-menu-tel-wrapper gap-1 my-2">
					<div class="d-flex d-lg-none flex-column top-menu-tel-wrapper gap-1 my-2">
						<?php foreach (array_slice(vl_contact_phones(), 0, 2) as $i => $p): ?>
							<!-- Телефон <?php echo $i + 1; ?> -->
							<a class="top-menu-tel nav-link" href="<?php echo esc_attr(vl_tel_href($p['number'])); ?>">
								<?php echo esc_html($p['number']); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>

				<button class="navbar-toggler mx-3 me-0 mx-lg-auto" type="button" data-bs-toggle="collapse"
					data-bs-target="#sliding-header-collapse" aria-controls="sliding-header-collapse" aria-expanded="false"
					aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="sliding-header-collapse">
					<?php
					// Вывод основного меню для фиксированной шапки
					wp_nav_menu(array(
						'theme_location' => 'primary-menu',
						'menu_class' => 'navbar-nav align-items-start align-items-lg-center ms-auto mb-0 mb-lg-0',
						'container' => false,
						'fallback_cb' => false,
						'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						'walker' => new Mega_Walker_Nav_Menu(),
					));
					?>

					<!-- Mobile menu for sliding header -->
					<ul class="navbar-nav d-lg-none">
						<li class="nav-item">
							<button class="nav-link text-dark" data-bs-toggle="modal" data-bs-target="#callbackModal">
								Обратный звонок
							</button>
						</li>
						<li class="nav-item d-lg-none text-dark mobile-contacts">
							<!-- Адрес -->
							<div>
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/location-ico.svg"
									style="width: 10px" class="me-2" /><?php echo esc_html(vl_contact('address')); ?></div>

							<?php $p = vl_contact_phones(); if ($p): ?>
								<!-- Телефон 1 -->
								<a class="top-menu-tel nav-link" href="<?php echo esc_attr(vl_tel_href($p[0]['number'])); ?>">
									<?php echo esc_html($p[0]['number']); ?>
								</a>
							<?php endif; ?>

							<!-- Время работы -->
							<div class="mb-2 d-flex pb-0 pb-mb-4">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/ico/clock-ico.svg"
									style="width: 10px; position: relative; top: 2px" class="me-2 mb-2" />

								<span class="time" >
									<?php echo esc_html(vl_contact('work_hours')); ?>
								</span>
							</div>

						</li>
						<li class="nav-item d-lg-none pb-0">
							<?php vl_contact_icons(true, 'ico-button pe-2', false); ?>
						</li>
					</ul>
					<!-- End mobile menu for sliding header -->
				</div>
			</div>
		</nav>
		<!-- /Header nav bottom -->
	</header>