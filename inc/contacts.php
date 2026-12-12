<?php

if (!defined('ABSPATH')) {
	exit;
}

add_filter('kses_allowed_protocols', function ($protocols) {
	return array_unique(array_merge($protocols, array('whatsapp', 'tg', 'max', 'viber')));
});

function vl_contact_link_defs()
{
	return array(
		'max'       => array('name' => 'MAX', 'messenger' => true, 'icon' => 'max-ico.svg'),
		'telegram'  => array('name' => 'Telegram', 'messenger' => true, 'icon' => 'telegram-ico.svg'),
		'whatsapp'  => array('name' => 'WhatsApp', 'messenger' => true, 'icon' => 'whatsapp-ico.svg'),
		'vk'        => array('name' => 'ВКонтакте', 'messenger' => false, 'icon' => 'vkontakte-ico.svg'),
		'instagram' => array('name' => 'Instagram', 'messenger' => false, 'icon' => 'instagram-ico.svg'),
	);
}

function mytheme_get_phone($type = 'main')
{
	$p = $type === 'main' ? 'mytheme_main_phone_' : 'additional_phone_';
	$country_code = get_theme_mod($p . 'country_code', '');
	$region_code = get_theme_mod($p . 'region_code', '');
	$number = get_theme_mod($type === 'main' ? 'mytheme_main_phone_number' : 'additional_phone_number', '');
	if (empty($country_code) || empty($region_code) || empty($number)) {
		return '';
	}
	return $country_code . ' (' . $region_code . ') ' . $number;
}

function mytheme_get_phone_link($type = 'main')
{
	return preg_replace('/[^0-9+]/', '', mytheme_get_phone($type));
}

function mytheme_get_email()
{
	return get_theme_mod('mytheme_email', '');
}

function mytheme_get_telegram()
{
	return get_theme_mod('mytheme_telegram', '');
}

function mytheme_get_whatsapp($with_params = true)
{
	$whatsapp = get_theme_mod('mytheme_whatsapp', '');
	if (empty($whatsapp)) {
		return '';
	}
	if ($with_params && strpos($whatsapp, '?') === false) {
		$whatsapp .= '?web=1&app_absent=1';
	}
	return $whatsapp;
}

function mytheme_get_vk()
{
	return get_theme_mod('mytheme_vk', '');
}

function mytheme_get_instagram()
{
	return get_theme_mod('mytheme_instagram', '');
}

function mytheme_get_max()
{
	return get_theme_mod('mytheme_max', '');
}

function mytheme_get_address()
{
	return get_theme_mod('mytheme_address', '');
}

function mytheme_get_address_full()
{
	return get_theme_mod('mytheme_address_full', '');
}

function mytheme_get_job_time()
{
	return get_theme_mod('mytheme_job_time', '');
}

function mytheme_get_phones_extra()
{
	$phones = json_decode((string) get_theme_mod('mytheme_phones_extra_json', ''), true);
	return is_array($phones) ? $phones : array();
}

function mytheme_get_emails_extra()
{
	$emails = json_decode((string) get_theme_mod('mytheme_emails_extra_json', ''), true);
	return is_array($emails) ? $emails : array();
}

function vl_contact_phones($group = 'main')
{
	$out = array();
	if ($group === 'dept') {
		foreach (mytheme_get_phones_extra() as $p) {
			if (!empty($p['display'])) {
				$out[] = array('number' => $p['display'], 'link' => isset($p['link']) ? $p['link'] : '', 'description' => isset($p['description']) ? $p['description'] : '');
			}
		}
		return $out;
	}
	foreach (array('main', 'additional') as $type) {
		$phone = mytheme_get_phone($type);
		if ($phone !== '') {
			$out[] = array('number' => $phone, 'link' => mytheme_get_phone_link($type), 'description' => '');
		}
	}
	return $out;
}

function vl_contact_emails()
{
	$out = array();
	if (mytheme_get_email() !== '') {
		$out[] = array('email' => mytheme_get_email(), 'description' => '');
	}
	foreach (mytheme_get_emails_extra() as $e) {
		if (!empty($e['email'])) {
			$out[] = array('email' => $e['email'], 'description' => isset($e['description']) ? $e['description'] : '');
		}
	}
	return $out;
}

function vl_contact($key)
{
	$map = array('address' => 'mytheme_get_address', 'address_full' => 'mytheme_get_address_full', 'work_hours' => 'mytheme_get_job_time');
	return isset($map[$key]) ? (string) call_user_func($map[$key]) : '';
}

function vl_tel_href($number)
{
	return 'tel:' . preg_replace('/[^0-9+]/', '', (string) $number);
}

function vl_contact_links($messengers_only = false)
{
	$getters = array('max' => 'mytheme_get_max', 'telegram' => 'mytheme_get_telegram', 'whatsapp' => 'mytheme_get_whatsapp', 'vk' => 'mytheme_get_vk', 'instagram' => 'mytheme_get_instagram');
	$out = array();
	foreach (vl_contact_link_defs() as $key => $def) {
		if ($messengers_only && !$def['messenger']) {
			continue;
		}
		$url = trim((string) call_user_func($getters[$key]));
		if ($url === '') {
			continue;
		}
		$out[] = array('key' => $key, 'name' => $def['name'], 'url' => $url, 'icon' => get_template_directory_uri() . '/assets/img/ico/' . $def['icon']);
	}
	return $out;
}

function vl_contact_icons($messengers_only = false, $a_class = 'nav-link ico-button', $wrap_li = true)
{
	foreach (vl_contact_links($messengers_only) as $l) {
		$a = '<a class="' . esc_attr($a_class) . '" href="' . esc_url($l['url']) . '" target="_blank" rel="noopener" title="' . esc_attr($l['name']) . '"><img src="' . esc_url($l['icon']) . '" alt="' . esc_attr($l['name']) . '" width="40" height="40" /></a>';
		echo $wrap_li ? '<li class="nav-item">' . $a . '</li>' : $a;
	}
}

function vl_sanitize_repeater_json($value)
{
	$rows = json_decode(wp_unslash((string) $value), true);
	if (!is_array($rows)) {
		return '';
	}
	$clean = array();
	foreach ($rows as $row) {
		if (!is_array($row)) {
			continue;
		}
		$r = array();
		foreach ($row as $k => $v) {
			$r[sanitize_key($k)] = sanitize_text_field((string) $v);
		}
		if (implode('', $r) !== '') {
			$clean[] = $r;
		}
	}
	return $clean ? wp_json_encode($clean, JSON_UNESCAPED_UNICODE) : '';
}

add_action('customize_register', function ($wp_customize) {

	if (!class_exists('Mytheme_Repeater_Control')) {
		class Mytheme_Repeater_Control extends WP_Customize_Control
		{
			public $type = 'mytheme_repeater';
			public $fields = array();
			public $add_label = '+ Добавить';

			public function render_content()
			{
				$values = json_decode((string) $this->value(), true);
				$values = is_array($values) ? $values : array();
				$item = function ($row) {
					$h = '<div class="repeater-item" style="margin-bottom: 15px; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">';
					foreach ($this->fields as $k => $ph) {
						$h .= '<input type="text" data-k="' . esc_attr($k) . '" placeholder="' . esc_attr($ph) . '" value="' . esc_attr(isset($row[$k]) ? $row[$k] : '') . '" style="width: 100%; margin-bottom: 5px;" />';
					}
					return $h . '<button type="button" class="button remove-item" style="color: #a00;">Удалить</button></div>';
				};
				?>
				<label>
					<span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
					<?php if (!empty($this->description)) : ?>
						<span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
					<?php endif; ?>
				</label>
				<div class="repeater-list">
					<?php foreach ($values as $row) {
						echo $item($row);
					} ?>
				</div>
				<button type="button" class="button add-item" style="margin-top: 10px;"><?php echo esc_html($this->add_label); ?></button>
				<input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr($this->value()); ?>" class="repeater-value" />
				<script type="text/javascript">
					jQuery(document).ready(function ($) {
						var control = $('#customize-control-<?php echo esc_js($this->id); ?>');
						var template = <?php echo wp_json_encode($item(array())); ?>;

						function updateValue() {
							var rows = [];
							control.find('.repeater-item').each(function () {
								var row = {}, filled = false;
								$(this).find('input[data-k]').each(function () {
									row[$(this).data('k')] = this.value;
									if (this.value) filled = true;
								});
								if (filled) rows.push(row);
							});
							control.find('.repeater-value').val(rows.length ? JSON.stringify(rows) : '').trigger('change');
						}

						control.on('click', '.add-item', function () {
							control.find('.repeater-list').append(template);
						});
						control.on('click', '.remove-item', function () {
							$(this).closest('.repeater-item').remove();
							updateValue();
						});
						control.on('input', 'input[data-k]', updateValue);
					});
				</script>
				<?php
			}
		}
	}

	$wp_customize->add_panel('contact_panel', array(
		'title' => 'Контакты',
		'description' => 'Описание контактов',
		'priority' => 205,
	));

	$phone_parts = function ($section, $prefix, $number_id) use ($wp_customize) {
		$parts = array(
			$prefix . 'country_code' => array('Код страны', 'Например: 8 или +7', '60px'),
			$prefix . 'region_code'  => array('Код региона', 'Например: 800, без скобок', '60px'),
			$number_id               => array('Номер телефона', 'Например: 880-80-88', '100px'),
		);
		foreach ($parts as $id => $p) {
			$wp_customize->add_setting($id, array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
			$wp_customize->add_control($id, array(
				'label' => $p[0],
				'description' => $p[1],
				'section' => $section,
				'type' => 'input',
				'input_attrs' => array('placeholder' => '', 'style' => 'width: ' . $p[2] . '; display: inline-block;'),
			));
		}
	};

	$wp_customize->add_section('mytheme_contacts', array('title' => 'Основной номер телефона', 'panel' => 'contact_panel', 'priority' => 5));
	$phone_parts('mytheme_contacts', 'mytheme_main_phone_', 'mytheme_main_phone_number');

	$wp_customize->add_section('additional_phone_number', array('title' => 'Дополнительный номер телефона', 'panel' => 'contact_panel', 'priority' => 10));
	$phone_parts('additional_phone_number', 'additional_phone_', 'additional_phone_number');

	$repeaters = array(
		'mytheme_phones_extra_json' => array(
			'mytheme_contacts_phones_extra', 'Дополнительные номера телефонов', 15, 'Дополнительные телефоны',
			'Добавьте дополнительные номера телефонов. Можно добавить несколько.',
			array('display' => 'Номер для отображения (напр: 8 (4912) 77-70-98)', 'link' => 'Номер для ссылки (напр: 84912777098)', 'description' => 'Подпись (напр: отдел снабжения)'),
			'+ Добавить телефон',
		),
		'mytheme_emails_extra_json' => array(
			'mytheme_contacts_emails_extra', 'Дополнительные почты для приема писем', 25, 'Дополнительные Email адреса',
			'Добавьте дополнительные email адреса для приема почты. Можно добавить несколько.',
			array('email' => 'Email адрес', 'description' => 'Подпись (напр: отдел снабжения)'),
			'+ Добавить email',
		),
	);
	$wp_customize->add_section('mytheme_contacts_email', array('title' => 'Email', 'panel' => 'contact_panel', 'priority' => 20));
	$wp_customize->add_setting('mytheme_email', array('default' => '', 'sanitize_callback' => 'sanitize_email'));
	$wp_customize->add_control('mytheme_email', array('label' => 'Email', 'section' => 'mytheme_contacts_email', 'type' => 'input'));

	foreach ($repeaters as $id => $r) {
		$wp_customize->add_section($r[0], array('title' => $r[1], 'panel' => 'contact_panel', 'priority' => $r[2]));
		$wp_customize->add_setting($id, array('default' => '', 'sanitize_callback' => 'vl_sanitize_repeater_json'));
		$ctl = new Mytheme_Repeater_Control($wp_customize, $id, array('label' => $r[3], 'description' => $r[4], 'section' => $r[0]));
		$ctl->fields = $r[5];
		$ctl->add_label = $r[6];
		$wp_customize->add_control($ctl);
	}

	$links = array(
		'mytheme_max'       => array('МАХ', 55, 'Укажите ссылку на МАХ'),
		'mytheme_telegram'  => array('Telegram', 30, 'Укажите ссылку на Telegram'),
		'mytheme_whatsapp'  => array('Whatsapp', 35, 'Укажите ссылку на Whatsapp'),
		'mytheme_vk'        => array('Вконтакте', 40, 'Укажите ссылку на Вконтакте'),
		'mytheme_instagram' => array('Instagram', 45, 'Укажите ссылку на Instagram'),
	);
	foreach ($links as $id => $l) {
		$section = str_replace('mytheme_', 'mytheme_contacts_', $id);
		$wp_customize->add_section($section, array('title' => $l[0], 'panel' => 'contact_panel', 'priority' => $l[1]));
		$wp_customize->add_setting($id, array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
		$wp_customize->add_control($id, array('label' => $l[0], 'description' => $l[2], 'section' => $section, 'type' => 'input'));
	}

	$wp_customize->add_section('mytheme_contacts_address', array('title' => 'Адрес', 'panel' => 'contact_panel', 'priority' => 50));
	$wp_customize->add_setting('mytheme_address', array('default' => '', 'sanitize_callback' => 'sanitize_textarea_field'));
	$wp_customize->add_control('mytheme_address', array('label' => 'Адрес', 'description' => 'Укажите адрес организации', 'section' => 'mytheme_contacts_address', 'type' => 'textarea'));
	$wp_customize->add_setting('mytheme_address_full', array('default' => '', 'sanitize_callback' => 'sanitize_textarea_field'));
	$wp_customize->add_control('mytheme_address_full', array('label' => 'Адрес (полный)', 'description' => 'Укажите полный адрес организации с подробностями', 'section' => 'mytheme_contacts_address', 'type' => 'textarea'));

	$wp_customize->add_section('mytheme_contacts_job_time', array('title' => 'Время работы', 'panel' => 'contact_panel', 'priority' => 60));
	$wp_customize->add_setting('mytheme_job_time', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
	$wp_customize->add_control('mytheme_job_time', array('label' => 'Время работы', 'description' => 'Укажите время работы', 'section' => 'mytheme_contacts_job_time', 'type' => 'input'));

});

add_action('init', function () {
	if (get_theme_mod('vl_contacts_mozaika_migrated')) {
		return;
	}
	$json = function ($mod) {
		$v = json_decode((string) get_theme_mod($mod, ''), true);
		return is_array($v) ? $v : array();
	};
	$split = function ($phone) {
		if (preg_match('/^\s*(\+?\d+)\s*\((\d+)\)\s*(.+?)\s*$/u', (string) $phone, $m)) {
			return array($m[1], $m[2], $m[3]);
		}
		return null;
	};
	$main = $json('vl_phones_json');
	foreach (array(0 => 'mytheme_main_phone_', 1 => 'additional_phone_') as $i => $prefix) {
		if (isset($main[$i]['number']) && ($p = $split($main[$i]['number']))) {
			set_theme_mod($prefix . 'country_code', $p[0]);
			set_theme_mod($prefix . 'region_code', $p[1]);
			set_theme_mod($i ? 'additional_phone_number' : 'mytheme_main_phone_number', $p[2]);
		}
	}
	$extra = array();
	foreach ($json('vl_phones_dept_json') as $p) {
		if (!empty($p['number'])) {
			$extra[] = array('display' => $p['number'], 'link' => preg_replace('/[^0-9+]/', '', $p['number']), 'description' => (isset($p['description']) ? $p['description'] : ''));
		}
	}
	set_theme_mod('mytheme_phones_extra_json', $extra ? wp_json_encode($extra, JSON_UNESCAPED_UNICODE) : '');

	$emails = $json('vl_emails_json');
	if (!empty($emails[0]['email'])) {
		set_theme_mod('mytheme_email', $emails[0]['email']);
	}
	$extra = array();
	foreach (array_slice($emails, 1) as $e) {
		if (!empty($e['email'])) {
			$extra[] = array('email' => $e['email'], 'description' => (isset($e['description']) ? $e['description'] : ''));
		}
	}
	set_theme_mod('mytheme_emails_extra_json', $extra ? wp_json_encode($extra, JSON_UNESCAPED_UNICODE) : '');

	set_theme_mod('mytheme_address', (string) get_theme_mod('vl_address', ''));
	set_theme_mod('mytheme_address_full', (string) get_theme_mod('vl_address_full', ''));
	set_theme_mod('mytheme_job_time', (string) get_theme_mod('vl_work_hours', ''));
	foreach (array('max', 'telegram', 'whatsapp', 'vk') as $k) {
		set_theme_mod('mytheme_' . $k, (string) get_theme_mod('vl_link_' . $k, ''));
	}
	set_theme_mod('vl_contacts_mozaika_migrated', 1);
}, 20);

add_action('wp_enqueue_scripts', function () {
	$f = '/assets/css/contacts-float.css';
	wp_enqueue_style('vl-contacts-float', get_template_directory_uri() . $f, array('theme-style'), filemtime(get_template_directory() . $f));
}, 20);

add_action('wp_footer', function () {
	$items = array();
	foreach (vl_contact_links(true) as $l) {
		$items[] = array('key' => $l['key'], 'title' => $l['name'], 'href' => esc_url($l['url']), 'blank' => true);
	}
	$phones = vl_contact_phones();
	if ($phones) {
		$items[] = array('key' => 'phone', 'title' => 'Позвонить', 'href' => esc_attr(vl_tel_href($phones[0]['number'])), 'blank' => false);
	}
	$items[] = array('key' => 'form', 'title' => 'Перезвонить Вам?', 'href' => '', 'blank' => false);
	$n = count($items);
	?>
	<div class="callback-button-wrapper" id="vlCallback">
		<div class="callback-button" id="vlCallbackBtn" role="button" tabindex="0" aria-expanded="false" aria-label="Связаться с нами">
			<div class="callback-button-ico" id="vlCallbackIco"></div>
		</div>
		<?php foreach ($items as $i => $it): ?>
			<div class="callback-item callback-<?php echo esc_attr($it['key']); ?>-button" style="--vl-offset: <?php echo (int) (($n - $i) * -60); ?>px" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="<?php echo esc_attr($it['title']); ?>">
				<?php if ($it['key'] === 'form'): ?>
					<a data-bs-toggle="modal" data-bs-target="#callbackModal" href="#" aria-label="<?php echo esc_attr($it['title']); ?>"><div class="callback-item-ico"></div></a>
				<?php else: ?>
					<a href="<?php echo $it['href']; ?>"<?php echo $it['blank'] ? ' target="_blank" rel="noopener"' : ''; ?> aria-label="<?php echo esc_attr($it['title']); ?>"><div class="callback-item-ico"></div></a>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
	<script>
		(function () {
			var w = document.getElementById('vlCallback');
			if (!w) return;
			var b = document.getElementById('vlCallbackBtn');
			function set(open) {
				w.classList.toggle('is-open', open);
				b.setAttribute('aria-expanded', open ? 'true' : 'false');
			}
			b.addEventListener('click', function () { set(!w.classList.contains('is-open')); });
			b.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); set(!w.classList.contains('is-open')); } });
			document.addEventListener('keydown', function (e) { if (e.key === 'Escape') set(false); });
			document.addEventListener('DOMContentLoaded', function () {
				if (window.bootstrap && bootstrap.Tooltip) {
					w.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) { new bootstrap.Tooltip(el); });
				}
			});
		})();
	</script>
	<?php
}, 50);