<?php
/**
 * Локальные группы полей ACF (регистрируются в PHP) для блоков темы.
 * Подключается из functions.php внутри хука acf/init.
 */

if (!defined('ABSPATH')) {
	exit;
}

if (!function_exists('acf_add_local_field_group')) {
	return;
}

/**
 * Поля хлебных крошек: show_breadcrumbs + breadcrumbs (label, link).
 */
function vl_breadcrumb_fields($prefix)
{
	return [
		[
			'key' => 'field_vl_' . $prefix . '_show_breadcrumbs',
			'label' => 'Показывать хлебные крошки',
			'name' => 'show_breadcrumbs',
			'type' => 'true_false',
			'ui' => 1,
			'default_value' => 0,
		],
		[
			'key' => 'field_vl_' . $prefix . '_breadcrumbs',
			'label' => 'Хлебные крошки',
			'name' => 'breadcrumbs',
			'type' => 'repeater',
			'layout' => 'table',
			'button_label' => 'Добавить крошку',
			'conditional_logic' => [
				[
					[
						'field' => 'field_vl_' . $prefix . '_show_breadcrumbs',
						'operator' => '==',
						'value' => '1',
					],
				],
			],
			'sub_fields' => [
				[
					'key' => 'field_vl_' . $prefix . '_bc_label',
					'label' => 'Название',
					'name' => 'label',
					'type' => 'text',
				],
				[
					'key' => 'field_vl_' . $prefix . '_bc_link',
					'label' => 'Ссылка',
					'name' => 'link',
					'type' => 'url',
				],
			],
		],
	];
}

function vl_background_field($prefix)
{
	return [
		'key' => 'field_vl_' . $prefix . '_background_color',
		'label' => 'Цвет фона',
		'name' => 'background_color',
		'type' => 'select',
		'choices' => ['light' => 'Светлый', 'dark' => 'Тёмный'],
		'default_value' => 'light',
		'return_format' => 'value',
	];
}

function vl_block_location($block)
{
	return [[['param' => 'block', 'operator' => '==', 'value' => $block]]];
}

/**
 * Вывод хлебных крошек (разметка как в макете).
 */
function vl_render_breadcrumbs($crumbs)
{
	if (empty($crumbs) || !is_array($crumbs)) {
		return;
	}
	$crumbs = array_values(array_filter($crumbs, function ($c) {
		return !empty($c['label']);
	}));
	$count = count($crumbs);
	?>
	<!-- Хлебные крошки -->
	<nav aria-label="breadcrumb" class="mb-4">
		<ol class="breadcrumb bg-transparent p-0 m-0">
			<li class="breadcrumb-item">
				<a href="<?php echo esc_url(home_url('/')); ?>" class="text-decoration-none text-secondary">
					<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/ico/breadcrumbs.svg"
						loading="lazy" alt="" />
				</a>
			</li>
			<?php foreach ($crumbs as $i => $crumb):
				$is_last = ($i === $count - 1); ?>
				<?php if ($is_last): ?>
					<li class="breadcrumb-item active" aria-current="page">
						<p class="mb-0"><?php echo esc_html($crumb['label']); ?></p>
					</li>
				<?php else: ?>
					<li class="breadcrumb-item">
						<a<?php echo !empty($crumb['link']) ? ' href="' . esc_url($crumb['link']) . '"' : ''; ?>
							class="text-decoration-none text-secondary"><?php echo esc_html($crumb['label']); ?></a>
					</li>
				<?php endif; ?>
			<?php endforeach; ?>
		</ol>
	</nav>
	<?php
}

// 1. section-about: хлебные крошки (вторая группа)
acf_add_local_field_group([
	'key' => 'group_vl_about_breadcrumbs',
	'title' => 'Секция о нас: хлебные крошки',
	'fields' => vl_breadcrumb_fields('about'),
	'location' => vl_block_location('acf/section-about'),
	'position' => 'normal',
]);

// 2. section-works
acf_add_local_field_group([
	'key' => 'group_vl_works',
	'title' => 'Секция Наши работы',
	'fields' => array_merge(
		[
			[
				'key' => 'field_vl_works_section_title',
				'label' => 'Заголовок секции',
				'name' => 'section_title',
				'type' => 'text',
			],
			vl_background_field('works'),
		],
		vl_breadcrumb_fields('works'),
		[
			[
				'key' => 'field_vl_works_items',
				'label' => 'Работы',
				'name' => 'items',
				'type' => 'repeater',
				'layout' => 'block',
				'button_label' => 'Добавить работу',
				'sub_fields' => [
					[
						'key' => 'field_vl_works_item_image',
						'label' => 'Изображение',
						'name' => 'image',
						'type' => 'image',
						'return_format' => 'id',
						'preview_size' => 'medium',
					],
					[
						'key' => 'field_vl_works_item_title',
						'label' => 'Название',
						'name' => 'title',
						'type' => 'text',
					],
					[
						'key' => 'field_vl_works_item_link',
						'label' => 'Ссылка',
						'name' => 'link',
						'type' => 'url',
					],
				],
			],
		]
	),
	'location' => vl_block_location('acf/section-works'),
]);

// 3. product-gallery
acf_add_local_field_group([
	'key' => 'group_vl_product_gallery',
	'title' => 'Галерея (товар / работа)',
	'fields' => array_merge(
		vl_breadcrumb_fields('pg'),
		[
			[
				'key' => 'field_vl_pg_title',
				'label' => 'Заголовок (баннер)',
				'name' => 'title',
				'type' => 'text',
			],
			[
				'key' => 'field_vl_pg_images',
				'label' => 'Изображения',
				'name' => 'images',
				'type' => 'gallery',
				'return_format' => 'id',
				'preview_size' => 'medium',
				'insert' => 'append',
			],
			[
				'key' => 'field_vl_pg_content',
				'label' => 'Текст',
				'name' => 'content',
				'type' => 'wysiwyg',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => 0,
			],
		]
	),
	'location' => vl_block_location('acf/product-gallery'),
]);

// 4. yandex-map
acf_add_local_field_group([
	'key' => 'group_vl_yandex_map',
	'title' => 'Яндекс Карта',
	'fields' => [
		[
			'key' => 'field_vl_map_latitude',
			'label' => 'Широта',
			'name' => 'latitude',
			'type' => 'text',
			'default_value' => '55.755864',
		],
		[
			'key' => 'field_vl_map_longitude',
			'label' => 'Долгота',
			'name' => 'longitude',
			'type' => 'text',
			'default_value' => '37.617698',
		],
		[
			'key' => 'field_vl_map_zoom',
			'label' => 'Масштаб',
			'name' => 'zoom',
			'type' => 'number',
			'default_value' => 16,
			'min' => 0,
			'max' => 19,
		],
		[
			'key' => 'field_vl_map_placemark_hint',
			'label' => 'Подсказка метки',
			'name' => 'placemark_hint',
			'type' => 'text',
		],
		[
			'key' => 'field_vl_map_height',
			'label' => 'Высота (px)',
			'name' => 'height',
			'type' => 'number',
			'default_value' => 450,
			'min' => 100,
			'append' => 'px',
		],
	],
	'location' => vl_block_location('acf/yandex-map'),
]);

// 5. section-certificates
acf_add_local_field_group([
	'key' => 'group_vl_certificates',
	'title' => 'Секция Сертификаты',
	'fields' => [
		[
			'key' => 'field_vl_cert_section_title',
			'label' => 'Заголовок секции',
			'name' => 'section_title',
			'type' => 'text',
		],
		vl_background_field('cert'),
		[
			'key' => 'field_vl_cert_images',
			'label' => 'Изображения',
			'name' => 'images',
			'type' => 'gallery',
			'return_format' => 'id',
			'preview_size' => 'medium',
			'insert' => 'append',
		],
	],
	'location' => vl_block_location('acf/section-certificates'),
]);

/* ------------------------------------------------------------------
 * Группы полей для блоков и типов записей GH-темы
 * (ключи field_vl_gh_*, группы group_vl_gh_*)
 * ---------------------------------------------------------------- */

// В БД восстановлены оригинальные группы полей живого сайта (group_projects_section,
// group_recent_projects, group_certificates_block, group_project_gallery, group_theme_options_company),
// поэтому запасные группы ниже выключены, иначе поля дублируются. Включить: фильтр vl_register_gh_fallback_groups.
// Исключение: в оригинальной группе «Последние проекты» нет поля project_category — его добавляем всегда.
acf_add_local_field_group([
	'key' => 'group_vl_gh_recent_projects_category',
	'title' => 'Последние проекты: категория',
	'fields' => [
		[
			'key' => 'field_vl_gh_rp_project_category',
			'label' => 'Категория проектов',
			'name' => 'project_category',
			'type' => 'taxonomy',
			'taxonomy' => 'project_category',
			'field_type' => 'select',
			'allow_null' => 1,
			'add_term' => 0,
			'save_terms' => 0,
			'load_terms' => 0,
			'return_format' => 'id',
			'multiple' => 0,
		],
	],
	'location' => vl_block_location('acf/recent-projects'),
]);

if (apply_filters('vl_register_gh_fallback_groups', false)) {

// 6. projects-section
acf_add_local_field_group([
	'key' => 'group_vl_gh_projects_section',
	'title' => 'Секция Проектов',
	'fields' => [
		[
			'key' => 'field_vl_gh_ps_breadcrumbs_group',
			'label' => 'Хлебные крошки',
			'name' => 'breadcrumbs_group',
			'type' => 'group',
			'layout' => 'block',
			'sub_fields' => [
				[
					'key' => 'field_vl_gh_ps_show_breadcrumbs',
					'label' => 'Показывать хлебные крошки',
					'name' => 'show_breadcrumbs',
					'type' => 'true_false',
					'ui' => 1,
					'default_value' => 0,
				],
				[
					'key' => 'field_vl_gh_ps_breadcrumbs',
					'label' => 'Хлебные крошки',
					'name' => 'breadcrumbs',
					'type' => 'repeater',
					'layout' => 'table',
					'button_label' => 'Добавить крошку',
					'conditional_logic' => [[[
						'field' => 'field_vl_gh_ps_show_breadcrumbs',
						'operator' => '==',
						'value' => '1',
					]]],
					'sub_fields' => [
						[
							'key' => 'field_vl_gh_ps_bc_label',
							'label' => 'Название',
							'name' => 'label',
							'type' => 'text',
						],
						[
							'key' => 'field_vl_gh_ps_bc_link',
							'label' => 'Ссылка',
							'name' => 'link',
							'type' => 'url',
						],
					],
				],
			],
		],
		[
			'key' => 'field_vl_gh_ps_category',
			'label' => 'Категория проектов',
			'name' => 'category',
			'type' => 'taxonomy',
			'taxonomy' => 'project_category',
			'field_type' => 'select',
			'allow_null' => 1,
			'add_term' => 0,
			'save_terms' => 0,
			'load_terms' => 0,
			'return_format' => 'id',
			'multiple' => 0,
		],
		[
			'key' => 'field_vl_gh_ps_background_color',
			'label' => 'Цвет фона',
			'name' => 'background_color',
			'type' => 'select',
			'choices' => ['light' => 'Светлый', 'dark' => 'Тёмный'],
			'default_value' => 'light',
			'return_format' => 'value',
		],
		[
			'key' => 'field_vl_gh_ps_posts_per_page',
			'label' => 'Количество проектов (-1 = все)',
			'name' => 'posts_per_page',
			'type' => 'number',
			'default_value' => -1,
			'min' => -1,
		],
	],
	'location' => vl_block_location('acf/projects-section'),
]);

// 7. recent-projects
acf_add_local_field_group([
	'key' => 'group_vl_gh_recent_projects',
	'title' => 'Последние проекты',
	'fields' => [
		[
			'key' => 'field_vl_gh_rp_section_title',
			'label' => 'Заголовок секции',
			'name' => 'section_title',
			'type' => 'text',
			'default_value' => 'Наши работы',
		],
		[
			'key' => 'field_vl_gh_rp_background_color',
			'label' => 'Цвет фона',
			'name' => 'background_color',
			'type' => 'select',
			'choices' => ['light' => 'Светлый', 'dark' => 'Тёмный'],
			'default_value' => 'light',
			'return_format' => 'value',
		],
	],
	'location' => vl_block_location('acf/recent-projects'),
]);

// 8. certificates (GH): параметры блока
acf_add_local_field_group([
	'key' => 'group_vl_gh_certificates_block',
	'title' => 'Сертификаты и лицензии',
	'fields' => [
		[
			'key' => 'field_vl_gh_cert_section_title',
			'label' => 'Заголовок секции',
			'name' => 'section_title',
			'type' => 'text',
			'default_value' => 'Наши лицензии и сертификаты',
		],
		[
			'key' => 'field_vl_gh_cert_background_color',
			'label' => 'Цвет фона',
			'name' => 'background_color',
			'type' => 'select',
			'choices' => ['light' => 'Светлый', 'dark' => 'Тёмный'],
			'default_value' => 'dark',
			'return_format' => 'value',
		],
	],
	'location' => vl_block_location('acf/certificates'),
]);

// 9. certificates (GH): глобальное поле на странице опций "Настройки сайта"
// Шаблон читает get_field('certificates', 'option') и берёт у элементов ['url'] и ['alt'],
// поэтому тип gallery с return_format array.
acf_add_local_field_group([
	'key' => 'group_vl_gh_certificates_option',
	'title' => 'Сертификаты и лицензии (глобально)',
	'fields' => [
		[
			'key' => 'field_vl_gh_certificates',
			'label' => 'Сертификаты и лицензии',
			'name' => 'certificates',
			'type' => 'gallery',
			'return_format' => 'array',
			'preview_size' => 'medium',
			'insert' => 'append',
		],
	],
	'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'theme-general-settings']]],
]);

// 10. CPT project: галерея
acf_add_local_field_group([
	'key' => 'group_vl_gh_project_gallery',
	'title' => 'Галерея проекта',
	'fields' => [
		[
			'key' => 'field_vl_gh_project_gallery',
			'label' => 'Галерея проекта',
			'name' => 'project_gallery',
			'type' => 'gallery',
			'return_format' => 'array',
			'preview_size' => 'medium',
			'insert' => 'append',
		],
	],
	'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'project']]],
]);

} // vl_register_gh_fallback_groups

// Картинка пункта основного меню (колонка мегаменю, 2-й уровень)
acf_add_local_field_group([
	'key' => 'group_vl_menu_item_image',
	'title' => 'Пункт меню',
	'fields' => [
		[
			'key' => 'field_vl_menu_item_image',
			'label' => 'Картинка (для пунктов 2-го уровня в мегаменю)',
			'name' => 'menu_item_image',
			'type' => 'image',
			'return_format' => 'id',
			'preview_size' => 'thumbnail',
		],
	],
	'location' => [[['param' => 'nav_menu_item', 'operator' => '==', 'value' => 'location/primary-menu']]],
]);
