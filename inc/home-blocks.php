<?php

if (!defined('ABSPATH')) {
	exit;
}

function vl_overlay_header()
{
	if (is_front_page()) {
		return true;
	}
	return is_singular() && (has_block('acf/section-hero') || has_block('acf/home-hero'));
}

function vl_home_img($file)
{
	return get_template_directory_uri() . '/assets/img/home/' . $file;
}

function vl_img_url($id, $fallback = '', $size = 'large')
{
	if ($id) {
		$url = wp_get_attachment_image_url((int) $id, $size);
		if ($url) {
			return $url;
		}
	}
	return $fallback;
}

function vl_page_link($slug, $fallback = '')
{
	$p = get_page_by_path($slug);
	return $p ? get_permalink($p) : $fallback;
}

function vl_home_defaults($key)
{
	switch ($key) {
		case 'hero_slides':
			return [
				[
					'image_url' => vl_home_img('hero-1.webp'),
					'title' => 'Комплексная подготовка и строительство промышленных территорий',
					'text' => 'От демонтажа существующих объектов до устройства готовых дорог и площадок. Организуем полный цикл работ с единой ответственностью за результат.',
					'btn2_link' => '#services',
				],
				[
					'image_url' => vl_home_img('hero-2.webp'),
					'title' => 'Комплексный демонтаж промышленных объектов',
					'service' => vl_service_id('promyshlennyy-demontazh'),
					'btn2_link' => vl_service_link('promyshlennyy-demontazh', vl_page_link('demontazhnye-raboty-lyuboy-slozhnosti-ruchnoy-demontazh-mekhanizirovannyy-spetstekhnikoy', '#services')),
				],
				[
					'image_url' => vl_home_img('hero-3.webp'),
					'title' => 'Строительство промышленных дорог и площадок',
					'service' => vl_service_id('stroitelstvo-promyshlennykh-dorog-i-ploshchadok'),
					'btn2_link' => vl_service_link('stroitelstvo-promyshlennykh-dorog-i-ploshchadok', vl_page_link('asfaltirovka-and-blagoustroystvo', '#services')),
				],
				[
					'image_url' => vl_home_img('hero-4.webp'),
					'title' => 'Обеспечение строительной площадки',
					'service' => vl_service_id('obespechenie-stroitelnoy-ploshchadki'),
					'btn2_link' => vl_service_link('obespechenie-stroitelnoy-ploshchadki', vl_page_link('arenda-spetstekhniki', '#services')),
				],
				[
					'image_url' => vl_home_img('hero-5.webp'),
					'title' => 'Обращение с промышленными отходами',
					'service' => vl_service_id('obrashchenie-s-promyshlennymi-otkhodami'),
					'btn2_link' => vl_service_link('obrashchenie-s-promyshlennymi-otkhodami', vl_page_link('vyvoz-and-utilizatsiya-otkhodov', '#services')),
				],
			];

		case 'services':
			return vl_services_from_menu();

		case 'about_text':
			return '<p>Группа компаний «Высшая Лига» — многопрофильная строительная организация с более чем 10-летним опытом работы, собственным парком специализированной техники и командой из более 70 специалистов. За годы деятельности мы прошли путь от обеспечения строительных объектов необходимой техникой и ресурсами до самостоятельного подрядчика, выполняющего комплексные строительно-монтажные и инфраструктурные проекты.</p>'
				. '<p>Наши основные направления — промышленный демонтаж, дорожное строительство, устройство промышленных площадок и специальных покрытий, земляные работы и благоустройство территорий.</p>'
				. '<p>Помимо строительства, компания развивает направления переработки строительных отходов, содержания автомобильных дорог и обслуживания инфраструктурных объектов.</p>'
				. '<p>Наличие собственной техники, инженерных специалистов и геодезической службы позволяет нам объединять различные этапы работ в рамках одного подрядчика — от подготовки документов, демонтажа до строительства и благоустройства территории.</p>'
				. '<p>В основе нашей деятельности лежит простой принцип: не ограничиваться отдельной услугой, а предлагать заказчику комплексное решение поставленной задачи.</p>'
				. '<p>Мы стремимся создавать условия, при которых заказчик получает не просто исполнителя отдельных работ, а надёжного партнёра, способного организовать производственный процесс, обеспечить необходимую технику, привлечь квалифицированных специалистов и довести проект до результата.</p>';

		case 'process':
			return [
				['icon_url' => vl_home_img('ico-step-1.webp'), 'title' => 'Получение ТЗ, помощь в оформлении', 'text' => 'Изучаем Ваше ТЗ и документацию, уточняем подробности. При необходимости выезжаем на место.'],
				['icon_url' => vl_home_img('ico-step-2.webp'), 'title' => 'Аналитика и сбор информации', 'text' => 'Собираем всю необходимую информацию, анализируем, находим оптимальные решения.'],
				['icon_url' => vl_home_img('ico-step-3.webp'), 'title' => 'Подготовка плана работ и согласование', 'text' => 'Согласовываем все этапы, получаем все необходимые разрешения.'],
				['icon_url' => vl_home_img('ico-step-4.webp'), 'title' => 'Реализация проекта', 'text' => 'Реализуем проект с учетом всех особенностей, поэтапным контролем и нацеливанием на конечный быстрый результат.'],
			];
	}
	return null;
}

function vl_services_from_menu()
{
	$design_images = [350 => 'svc-3', 523 => 'svc-2', 562 => 'svc-1', 565 => 'svc-zemlya', 567 => 'svc-5', 572 => 'svc-postavka', 610 => 'svc-4', 613 => 'svc-6', 617 => 'svc-recikling'];
	$menu_id = get_nav_menu_locations()['primary-menu'] ?? 0;
	$items = $menu_id ? wp_get_nav_menu_items($menu_id) : [];
	$parent = 0;
	foreach ($items as $item) {
		if (!$item->menu_item_parent && mb_strtolower(trim($item->title)) === 'услуги') {
			$parent = $item->ID;
		}
	}
	$services = [];
	foreach ($items as $item) {
		if ($parent && (int) $item->menu_item_parent === $parent) {
			$id = (int) $item->object_id;
			$image = get_the_post_thumbnail_url($id, 'large')
				?: vl_home_img(($design_images[$id] ?? 'svc-1') . '.webp');
			$services[] = ['title' => $item->title, 'link' => $item->url, 'image_url' => $image];
		}
	}
	return $services;
}

function vl_title_points($extra_class = '')
{
	echo '<div class="title-points ' . esc_attr($extra_class) . '"><span></span><span></span><span></span></div>';
}

add_action('acf/init', function () {
	if (!function_exists('acf_register_block_type')) {
		return;
	}
	$blocks = [
		'home-hero' => ['Главная: слайдер', 'images-alt2', ['hero', 'слайдер', 'главная']],
		'section-services' => ['Секция Наши услуги (плитки)', 'grid-view', ['услуги', 'services']],
		'section-text' => ['Секция Текст с кнопкой', 'text', ['о компании', 'текст']],
		'section-process' => ['Секция Как мы работаем', 'editor-ol', ['этапы', 'процесс']],
		'section-order' => ['Секция Рассчитаем стоимость (форма)', 'feedback', ['форма', 'заявка', 'расчет']],
		'service-hero' => ['Услуга: шапка с заголовком', 'cover-image', ['услуга', 'hero', 'шапка']],
		'service-content' => ['Услуга: текст', 'editor-paragraph', ['услуга', 'текст'], ['jsx' => true]],
		'service-children' => ['Услуга: подуслуги (плитки)', 'grid-view', ['услуга', 'подуслуги', 'плитки']],
		'service-gallery' => ['Услуга: картинки (с увеличением)', 'format-gallery', ['услуга', 'картинки', 'галерея', 'фото']],
	];
	$css = get_template_directory_uri() . '/assets/css/home.css?v=' . filemtime(get_template_directory() . '/assets/css/home.css');
	foreach ($blocks as $name => $b) {
		acf_register_block_type([
			'name' => $name,
			'title' => $b[0],
			'render_template' => get_template_directory() . '/template-parts/blocks/' . $name . '.php',
			'category' => 'custom-blocks',
			'icon' => $b[1],
			'keywords' => $b[2],
			'mode' => 'preview',
			'supports' => ['align' => false, 'mode' => true, 'anchor' => true] + ($b[3] ?? []),
			'enqueue_style' => $css,
		]);
	}
}, 20);

add_action('acf/init', function () {
	if (!function_exists('acf_add_local_field_group')) {
		return;
	}
	$hint = 'Пусто — используется вариант из макета.';

	acf_add_local_field_group([
		'key' => 'group_vl_home_hero',
		'title' => 'Главная: слайдер',
		'fields' => [
			['key' => 'field_vl_hh_logo', 'label' => 'Логотип по центру', 'name' => 'logo', 'type' => 'image', 'return_format' => 'id', 'instructions' => $hint],
			['key' => 'field_vl_hh_btn1_text', 'label' => 'Кнопка 1: текст', 'name' => 'btn1_text', 'type' => 'text', 'placeholder' => 'Рассчитать проект'],
			['key' => 'field_vl_hh_btn1_link', 'label' => 'Кнопка 1: ссылка', 'name' => 'btn1_link', 'type' => 'text', 'placeholder' => '#order'],
			['key' => 'field_vl_hh_btn2_text', 'label' => 'Кнопка 2: текст', 'name' => 'btn2_text', 'type' => 'text', 'placeholder' => 'Узнать подробнее'],
			[
				'key' => 'field_vl_hh_slides',
				'label' => 'Слайды',
				'name' => 'slides',
				'type' => 'repeater',
				'layout' => 'block',
				'button_label' => 'Добавить слайд',
				'instructions' => $hint,
				'sub_fields' => [
					['key' => 'field_vl_hh_s_service', 'label' => 'Услуга', 'name' => 'service', 'type' => 'post_object', 'post_type' => ['service'], 'return_format' => 'id', 'ui' => 1, 'allow_null' => 1, 'instructions' => 'Фон слайда — картинка записи услуги, ссылка «Узнать подробнее» — на услугу.'],
					['key' => 'field_vl_hh_s_image', 'label' => 'Фон', 'name' => 'image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'Только для слайда без услуги.', 'conditional_logic' => [[['field' => 'field_vl_hh_s_service', 'operator' => '==empty']]]],
					['key' => 'field_vl_hh_s_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text', 'instructions' => 'Пусто — название услуги.'],
					['key' => 'field_vl_hh_s_text', 'label' => 'Описание', 'name' => 'text', 'type' => 'textarea', 'rows' => 2],
					['key' => 'field_vl_hh_s_btn2_link', 'label' => 'Ссылка «Узнать подробнее»', 'name' => 'btn2_link', 'type' => 'text', 'instructions' => 'Только для слайда без услуги.', 'conditional_logic' => [[['field' => 'field_vl_hh_s_service', 'operator' => '==empty']]]],
				],
			],
		],
		'location' => vl_block_location('acf/home-hero'),
	]);

	acf_add_local_field_group([
		'key' => 'group_vl_services',
		'title' => 'Секция Наши услуги',
		'fields' => [
			['key' => 'field_vl_svc_title', 'label' => 'Заголовок', 'name' => 'section_title', 'type' => 'text', 'placeholder' => 'Наши услуги'],
			[
				'key' => 'field_vl_svc_items',
				'label' => 'Услуги',
				'name' => 'items',
				'type' => 'repeater',
				'layout' => 'table',
				'button_label' => 'Добавить услугу',
				'instructions' => 'Пусто — услуги берутся из подменю «Услуги» основного меню. Первые две плитки — увеличенные.',
				'sub_fields' => [
					['key' => 'field_vl_svc_i_image', 'label' => 'Фото', 'name' => 'image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'thumbnail'],
					['key' => 'field_vl_svc_i_title', 'label' => 'Название', 'name' => 'title', 'type' => 'text'],
					['key' => 'field_vl_svc_i_link', 'label' => 'Ссылка', 'name' => 'link', 'type' => 'text'],
				],
			],
		],
		'location' => vl_block_location('acf/section-services'),
	]);

	acf_add_local_field_group([
		'key' => 'group_vl_section_text',
		'title' => 'Секция Текст с кнопкой',
		'fields' => [
			['key' => 'field_vl_st_title', 'label' => 'Заголовок', 'name' => 'section_title', 'type' => 'text', 'placeholder' => 'О компании'],
			['key' => 'field_vl_st_content', 'label' => 'Текст', 'name' => 'content', 'type' => 'wysiwyg', 'media_upload' => 0, 'instructions' => $hint],
			['key' => 'field_vl_st_btn_text', 'label' => 'Кнопка: текст', 'name' => 'btn_text', 'type' => 'text', 'placeholder' => 'Подробнее о компании'],
			['key' => 'field_vl_st_btn_link', 'label' => 'Кнопка: ссылка', 'name' => 'btn_link', 'type' => 'text', 'instructions' => 'Без ссылки кнопка не выводится.'],
		],
		'location' => vl_block_location('acf/section-text'),
	]);

	acf_add_local_field_group([
		'key' => 'group_vl_process',
		'title' => 'Секция Как мы работаем',
		'fields' => [
			['key' => 'field_vl_pr_title', 'label' => 'Заголовок', 'name' => 'section_title', 'type' => 'text', 'placeholder' => 'Как мы работаем'],
			[
				'key' => 'field_vl_pr_steps',
				'label' => 'Этапы',
				'name' => 'steps',
				'type' => 'repeater',
				'layout' => 'table',
				'button_label' => 'Добавить этап',
				'instructions' => $hint,
				'sub_fields' => [
					['key' => 'field_vl_pr_s_icon', 'label' => 'Иконка', 'name' => 'icon', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'thumbnail'],
					['key' => 'field_vl_pr_s_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text'],
					['key' => 'field_vl_pr_s_text', 'label' => 'Описание', 'name' => 'text', 'type' => 'textarea', 'rows' => 3],
				],
			],
			['key' => 'field_vl_pr_note', 'label' => 'Примечание под этапами', 'name' => 'note', 'type' => 'text', 'placeholder' => 'Это общие этапы. Для каждого конкретного проекта могут быть свои дополнительные этапы.'],
		],
		'location' => vl_block_location('acf/section-process'),
	]);

	acf_add_local_field_group([
		'key' => 'group_vl_order',
		'title' => 'Секция Рассчитаем стоимость',
		'fields' => [
			['key' => 'field_vl_or_title', 'label' => 'Заголовок', 'name' => 'section_title', 'type' => 'text', 'placeholder' => 'Рассчитаем стоимость работ'],
			['key' => 'field_vl_or_image', 'label' => 'Фото справа', 'name' => 'image', 'type' => 'image', 'return_format' => 'id', 'instructions' => $hint],
		],
		'location' => vl_block_location('acf/section-order'),
	]);

	acf_add_local_field_group([
		'key' => 'group_vl_recent_projects_extra',
		'title' => 'Последние проекты: вывод',
		'fields' => [
			['key' => 'field_vl_rp_count', 'label' => 'Количество проектов', 'name' => 'projects_count', 'type' => 'number', 'default_value' => 6, 'min' => 1, 'max' => 24],
			['key' => 'field_vl_rp_btn_text', 'label' => 'Текст кнопки', 'name' => 'button_text', 'type' => 'text', 'placeholder' => 'Смотреть все'],
			['key' => 'field_vl_rp_projects', 'label' => 'Выбрать проекты вручную', 'name' => 'projects', 'type' => 'post_object', 'post_type' => ['project'], 'multiple' => 1, 'return_format' => 'id', 'ui' => 1, 'allow_null' => 1, 'instructions' => 'Пусто — последние проекты (с учётом категории). Порядок — как выбран.'],
		],
		'location' => vl_block_location('acf/recent-projects'),
	]);

	acf_add_local_field_group([
		'key' => 'group_vl_service_hero',
		'title' => 'Услуга: шапка',
		'fields' => [
			['key' => 'field_vl_sh_title', 'label' => 'Заголовок', 'name' => 'title', 'type' => 'text', 'instructions' => 'Пусто — название услуги.'],
			['key' => 'field_vl_sh_btn_text', 'label' => 'Кнопка: текст', 'name' => 'btn_text', 'type' => 'text', 'placeholder' => 'Рассчитать проект'],
			['key' => 'field_vl_sh_btn_link', 'label' => 'Кнопка: ссылка', 'name' => 'btn_link', 'type' => 'text', 'placeholder' => '#order'],
			['key' => 'field_vl_sh_breadcrumbs', 'label' => 'Хлебные крошки под шапкой', 'name' => 'show_breadcrumbs', 'type' => 'true_false', 'ui' => 1, 'default_value' => 1, 'instructions' => 'Строятся автоматически: Услуги / родительская услуга / эта услуга.'],
		],
		'location' => vl_block_location('acf/service-hero'),
	]);

	acf_add_local_field_group([
		'key' => 'group_vl_service_content',
		'title' => 'Услуга: текст',
		'fields' => [
			['key' => 'field_vl_sc_title', 'label' => 'Заголовок секции', 'name' => 'section_title', 'type' => 'text', 'instructions' => 'Пусто — без заголовка. Содержимое (абзацы, списки, картинки, колонки) добавляется обычными блоками внутри этой секции.'],
		],
		'location' => vl_block_location('acf/service-content'),
	]);

	acf_add_local_field_group([
		'key' => 'group_vl_service_children',
		'title' => 'Услуга: подуслуги',
		'fields' => [
			['key' => 'field_vl_sch_title', 'label' => 'Заголовок секции', 'name' => 'section_title', 'type' => 'text', 'instructions' => 'Пусто — без заголовка.'],
			['key' => 'field_vl_sch_items', 'label' => 'Услуги', 'name' => 'items', 'type' => 'relationship', 'post_type' => ['service'], 'filters' => ['search'], 'return_format' => 'id', 'instructions' => 'Пусто — дочерние услуги этой услуги (по полю «Порядок» в свойствах записи). Плитка: картинка услуги и название.'],
		],
		'location' => vl_block_location('acf/service-children'),
	]);

	acf_add_local_field_group([
		'key' => 'group_vl_service_gallery',
		'title' => 'Услуга: картинки',
		'fields' => [
			['key' => 'field_vl_sg_title', 'label' => 'Заголовок секции', 'name' => 'section_title', 'type' => 'text', 'instructions' => 'Пусто — без заголовка.'],
			['key' => 'field_vl_sg_images', 'label' => 'Картинки', 'name' => 'images', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'medium', 'insert' => 'append', 'library' => 'all', 'instructions' => 'Подпись на плитке и в окне — «Атрибут alt» картинки (в медиатеке). По клику фото открывается в окне.'],
		],
		'location' => vl_block_location('acf/service-gallery'),
	]);
}, 20);

const VL_ORDER_FORM_TITLE = 'Рассчитать стоимость';

function vl_order_form_id()
{
	static $id = null;
	if ($id === null) {
		$id = (int) (get_posts(['post_type' => 'wpcf7_contact_form', 'title' => VL_ORDER_FORM_TITLE, 'numberposts' => 1, 'fields' => 'ids'])[0] ?? 0);
	}
	return $id;
}

add_action('wpcf7_init', function () {
	wpcf7_add_form_tag('vl_messengers', function () {
		if (!function_exists('vl_contact_icons')) {
			return '';
		}
		ob_start();
		vl_contact_icons(true, 'ico-button', false);
		return '<div class="order-form__messengers">' . ob_get_clean() . '</div>';
	});
	wpcf7_add_form_tag('vl_consent_text', function () {
		$url = get_privacy_policy_url();
		$link = $url ? '<a href="' . esc_url($url) . '" target="_blank">персональных данных</a>' : 'персональных данных';
		return '<span>Я согласен на обработку моих ' . $link . '</span>';
	});
});

add_filter('wpcf7_autop_or_not', function ($autop) {
	$form = class_exists('WPCF7_ContactForm') ? WPCF7_ContactForm::get_current() : null;
	return $form && $form->id() === vl_order_form_id() ? false : $autop;
});
