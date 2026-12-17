<?php
/**
 * Walker основного меню в шапке: меню до 3-го уровня.
 * Если у пункта 1-го уровня есть подпункты с вложенными пунктами (3-й уровень),
 * его подменю выводится как мегаменю: колонки с картинкой и заголовком (2-й уровень)
 * и списком ссылок (3-й уровень). Остальные подменю выводятся как в Bootstrap_Walker_Nav_Menu.
 * Картинка колонки: ACF-поле menu_item_image пункта меню, иначе миниатюра связанной записи.
 */
if (!defined('ABSPATH')) {
	exit;
}

class Mega_Walker_Nav_Menu extends Bootstrap_Walker_Nav_Menu
{
	/** ID пунктов, у которых есть дочерние */
	private $parent_ids = array();

	/** ID пунктов 1-го уровня, которые выводятся как мегаменю */
	private $mega_ids = array();

	/** Текущий пункт 1-го уровня — мегаменю */
	private $in_mega = false;

	public function walk($elements, $max_depth, ...$args)
	{
		$parent_of = array();
		foreach ($elements as $el) {
			$parent_of[$el->ID] = (int) $el->menu_item_parent;
			if ($el->menu_item_parent) {
				$this->parent_ids[(int) $el->menu_item_parent] = true;
			}
		}
		foreach ($elements as $el) {
			$parent = (int) $el->menu_item_parent;
			// Пункт 2-го уровня с детьми — значит его родитель (1-й уровень) мегаменю
			if ($parent && isset($this->parent_ids[$el->ID]) && empty($parent_of[$parent])) {
				$this->mega_ids[$parent] = true;
			}
		}

		return parent::walk($elements, $max_depth, ...$args);
	}

	public function start_lvl(&$output, $depth = 0, $args = array())
	{
		if (!$this->in_mega) {
			parent::start_lvl($output, $depth, $args);
			return;
		}

		if ($depth === 0) {
			$output .= "\n<ul class=\"dropdown-menu mega-menu\">\n";
		} else {
			$output .= "\n<ul class=\"mega-menu-links\">\n";
		}
	}

	public function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
	{
		if ($depth === 0) {
			$this->in_mega = isset($this->mega_ids[$item->ID]);
			if ($this->in_mega && !in_array('mega-dropdown', (array) $item->classes)) {
				$item->classes = array_merge((array) $item->classes, array('mega-dropdown'));
			}
		}

		if (!$this->in_mega || $depth === 0) {
			parent::start_el($output, $item, $depth, $args, $id);
			return;
		}

		$classes = empty($item->classes) ? array() : (array) $item->classes;
		$is_active = in_array('current-menu-item', $classes) || in_array('current-menu-ancestor', $classes) || in_array('current-menu-parent', $classes);
		$href = !empty($item->url) ? esc_url($item->url) : '#';
		$target = !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
		$title = apply_filters('the_title', $item->title, $item->ID);

		if ($depth === 1) {
			$output .= '<li class="mega-menu-col">';
			$output .= '<a class="mega-menu-head' . ($is_active ? ' active' : '') . '" href="' . $href . '"' . $target . '>';
			$image = $this->get_item_image($item);
			if ($image) {
				$output .= '<span class="mega-menu-img">' . $image . '</span>';
			}
			$output .= '<span class="mega-menu-title">' . $title . '</span>';
			$output .= '</a>';
		} else {
			$output .= '<li>';
			$output .= '<a class="mega-menu-link' . ($is_active ? ' active' : '') . '" href="' . $href . '"' . $target . '>' . $title . '</a>';
		}
	}

	/**
	 * Картинка пункта 2-го уровня
	 */
	private function get_item_image($item)
	{
		$image_id = function_exists('get_field') ? get_field('menu_item_image', $item->ID) : 0;
		if (!$image_id && $item->type === 'post_type') {
			$image_id = get_post_thumbnail_id($item->object_id);
		}
		if (!$image_id) {
			return '';
		}

		$url = wp_get_attachment_image_url($image_id, 'thumbnail');
		return $url ? '<img src="' . esc_url($url) . '" alt="" loading="lazy">' : '';
	}
}
