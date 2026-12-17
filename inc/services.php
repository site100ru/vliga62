<?php
/**
 * Тип записи «Услуги» (иерархический: у услуги можно указать родителя).
 * Подменю «Услуги» основного меню формируется автоматически из дерева услуг.
 */

if (!defined('ABSPATH')) {
	exit;
}

add_action('init', function () {
	register_post_type('service', [
		'labels' => [
			'name' => 'Услуги',
			'singular_name' => 'Услуга',
			'menu_name' => 'Услуги',
			'add_new' => 'Добавить услугу',
			'add_new_item' => 'Новая услуга',
			'edit_item' => 'Редактировать услугу',
			'new_item' => 'Новая услуга',
			'view_item' => 'Смотреть услугу',
			'all_items' => 'Все услуги',
			'search_items' => 'Найти услугу',
			'parent_item_colon' => 'Родительская услуга:',
			'not_found' => 'Услуги не найдены',
			'featured_image' => 'Картинка услуги',
			'set_featured_image' => 'Задать картинку услуги',
		],
		'description' => 'Картинка услуги используется в меню, в плитках услуг и как фон шапки страницы.',
		'public' => true,
		'hierarchical' => true,
		'show_in_rest' => true,
		'menu_icon' => 'dashicons-hammer',
		'menu_position' => 21,
		'has_archive' => 'uslugi',
		'rewrite' => ['slug' => 'uslugi', 'with_front' => false],
		'supports' => ['title', 'editor', 'thumbnail', 'page-attributes', 'excerpt', 'revisions'],
		// Набор блоков новой услуги (как в макете), всё можно удалить или переставить
		'template' => [
			['acf/service-hero'],
			['acf/service-content', [], [
				['core/paragraph', ['placeholder' => 'Вводный текст об услуге…']],
			]],
			['acf/service-children'],
			['acf/service-gallery'],
			['acf/recent-projects', ['data' => ['section_title' => 'Некоторые наши работы', 'button_text' => 'Смотреть все работы']]],
			['acf/service-content', ['data' => ['section_title' => 'Заголовок текстового блока']], [
				['core/paragraph', ['placeholder' => 'Подробное описание услуги…']],
			]],
			['acf/section-advantages'],
			['acf/section-process'],
			['acf/section-order'],
		],
	]);
});

// Ссылки на услуги меняются вместе с регистрацией типа записи — один раз сбросить правила
add_action('init', function () {
	if (get_option('vl_service_rewrite') !== '1') {
		flush_rewrite_rules(false);
		update_option('vl_service_rewrite', '1');
	}
}, 99);

/**
 * Ссылка на услугу по ярлыку (пути), иначе $fallback
 */
function vl_service_link($path, $fallback = '')
{
	$p = get_page_by_path($path, OBJECT, 'service');
	return $p ? get_permalink($p) : $fallback;
}

function vl_service_id($path)
{
	$p = get_page_by_path($path, OBJECT, 'service');
	return $p ? $p->ID : 0;
}

/**
 * Данные блока «Секция с преимуществами» с главной страницы (для пустого блока на других страницах)
 */
function vl_front_advantages()
{
	static $result = null;
	if ($result !== null) {
		return $result;
	}
	$result = [];
	$front = (int) get_option('page_on_front');
	if (!$front) {
		return $result;
	}
	foreach (parse_blocks(get_post_field('post_content', $front)) as $b) {
		if ($b['blockName'] !== 'acf/section-advantages' || empty($b['attrs']['data']['advantages'])) {
			continue;
		}
		$d = $b['attrs']['data'];
		$items = [];
		for ($i = 0; $i < (int) $d['advantages']; $i++) {
			$icon = (int) ($d["advantages_{$i}_icon"] ?? 0);
			$items[] = [
				'title' => $d["advantages_{$i}_title"] ?? '',
				'description' => $d["advantages_{$i}_description"] ?? '',
				'icon' => $icon ? ['url' => wp_get_attachment_url($icon), 'alt' => ''] : null,
			];
		}
		$result = [
			'section_title' => $d['section_title'] ?? '',
			'advantages' => $items,
			'className' => $b['attrs']['className'] ?? '',
		];
		break;
	}
	return $result;
}

/**
 * Хлебные крошки услуги: Услуги / родители / текущая
 */
function vl_service_breadcrumbs($post_id = 0)
{
	$post_id = $post_id ?: get_the_ID();
	$crumbs = [['label' => 'Услуги', 'link' => get_post_type_archive_link('service')]];
	foreach (array_reverse(get_post_ancestors($post_id)) as $ancestor) {
		$crumbs[] = ['label' => get_the_title($ancestor), 'link' => get_permalink($ancestor)];
	}
	$crumbs[] = ['label' => get_the_title($post_id), 'link' => ''];
	return $crumbs;
}

/**
 * Подменю «Услуги» основного меню: если пункт 1-го уровня — архив услуг,
 * его подпункты заменяются деревом услуг (2-й и 3-й уровень).
 */
add_filter('wp_get_nav_menu_items', function ($items, $menu) {
	if (is_admin()) {
		return $items;
	}
	$locations = get_nav_menu_locations();
	if (empty($locations['primary-menu']) || (int) $locations['primary-menu'] !== (int) $menu->term_id) {
		return $items;
	}

	$root = null;
	foreach ($items as $item) {
		if (!$item->menu_item_parent && $item->type === 'post_type_archive' && $item->object === 'service') {
			$root = $item;
		}
	}
	if (!$root) {
		return $items;
	}

	// убрать подпункты, добавленные вручную
	$remove = [(int) $root->ID => true];
	do {
		$found = false;
		foreach ($items as $item) {
			if (isset($remove[(int) $item->menu_item_parent]) && !isset($remove[(int) $item->ID])) {
				$remove[(int) $item->ID] = true;
				$found = true;
			}
		}
	} while ($found);
	unset($remove[(int) $root->ID]);
	$items = array_values(array_filter($items, function ($item) use ($remove) {
		return !isset($remove[(int) $item->ID]);
	}));

	$services = get_posts([
		'post_type' => 'service',
		'post_status' => 'publish',
		'numberposts' => -1,
		'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
	]);
	$by_parent = [];
	foreach ($services as $s) {
		$by_parent[(int) $s->post_parent][] = $s;
	}

	// wp_nav_menu индексирует пункты по menu_order — номера не должны совпасть с настоящими пунктами
	$order = 100000;
	$add = function ($parent_post_id, $parent_item_id, $depth) use (&$add, &$items, &$order, $by_parent) {
		foreach ($by_parent[$parent_post_id] ?? [] as $s) {
			$item = wp_setup_nav_menu_item(clone $s);
			$item->ID = $item->db_id = 1000000 + $s->ID;
			$item->menu_item_parent = $parent_item_id;
			$item->menu_order = ++$order;
			$item->classes = [];
			$items[] = $item;
			if ($depth < 2) {
				$add($s->ID, $item->ID, $depth + 1);
			}
		}
	};
	$add(0, (int) $root->ID, 1);

	return $items;
}, 10, 2);
