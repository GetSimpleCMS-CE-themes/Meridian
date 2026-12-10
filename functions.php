<?php
/**
 * Meridian - helpers and SimplePress integration
 *
 * Every function is prefixed with md_ to avoid clashes with GetSimple, plugins
 * and other themes. The theme runs with or without SimplePress.
 *
 * @package Meridian
 */

/* -------------------------------------------------------------------------
 * CONFIGURATION
 * ---------------------------------------------------------------------- */

if (!function_exists('md_defaults')) {
    /**
     * Raw contents of config.inc.php, loaded once.
     */
    function md_defaults()
    {
        static $defaults = null;
        if ($defaults === null) {
            $file = __DIR__ . '/config.inc.php';
            $defaults = is_file($file) ? include $file : [];
            $defaults = is_array($defaults) ? $defaults : [];
        }
        return $defaults;
    }
}

if (!function_exists('md_simplepress_active')) {
    /**
     * True when SimplePress is active and currently uses this theme.
     */
    function md_simplepress_active()
    {
        if (!function_exists('sp_theme_option') || !function_exists('sp_active_theme')) {
            return false;
        }
        return sp_active_theme() === basename(__DIR__);
    }
}

if (!function_exists('md_filter_sections')) {
    /**
     * Applies the SimplePress switches and hero overrides to a section list.
     */
    function md_filter_sections($sections)
    {
        $sections = is_array($sections) ? $sections : [];
        $hidden = [];
        foreach (md_section_types() as $type => $label) {
            if (md_plugin_option('hide_' . $type) === '1') {
                $hidden[$type] = true;
            }
        }
        $heroTitle = md_plugin_option('hero_title');
        $heroLead  = md_plugin_option('hero_lead');
        $heroImage = md_plugin_option('hero_image');
        $out = [];
        foreach ($sections as $section) {
            if (!is_array($section) || empty($section['type'])) {
                continue;
            }
            $type = (string) $section['type'];
            if (isset($hidden[$type])) {
                continue;
            }
            if ($type === 'hero') {
                if ($heroTitle !== null && $heroTitle !== '') {
                    $section['title'] = $heroTitle;
                }
                if ($heroLead !== null && $heroLead !== '') {
                    $section['lead'] = $heroLead;
                }
                if ($heroImage !== null && $heroImage !== '') {
                    $section['image'] = $heroImage;
                }
            }
            $out[] = $section;
        }
        return $out;
    }
}

if (!function_exists('md_section_types')) {
    /**
     * Section types this theme renders, as type => label.
     */
    function md_section_types()
    {
        return [
            'hero'    => 'Hero',
            'logos'   => 'Client logos',
            'services'=> 'Services',
            'stats'   => 'Numbers',
            'cases'   => 'Case studies',
            'process' => 'Process',
            'pricing' => 'Pricing',
            'quotes'  => 'Testimonials',
            'faq'     => 'FAQ',
            'team'    => 'Team',
            'cta'     => 'Closing call to action',
        ];
    }
}

if (!function_exists('md_home_variant')) {
    /**
     * Section list for one home page layout: agency, consulting or product.
     */
    function md_home_variant($key)
    {
        $config = md_config();
        $key = preg_replace('/[^a-z0-9_-]/', '', (string) $key);
        if (isset($config['homes'][$key]) && $config['homes'][$key]) {
            return $config['homes'][$key];
        }
        return isset($config['sections']) ? $config['sections'] : [];
    }
}

if (!function_exists('md_plugin_option')) {
    /**
     * Value saved by SimplePress, or null when unavailable.
     */
    function md_plugin_option($key)
    {
        if (!md_simplepress_active()) {
            return null;
        }
        $theme = sp_active_theme();
        $name = 'md_' . $key;

        // Live customizer values take priority.
        if (function_exists('sp_theme_preview_values')) {
            $preview = sp_theme_preview_values($theme);
            if (is_array($preview) && array_key_exists($name, $preview)) {
                return is_string($preview[$name]) ? trim($preview[$name]) : $preview[$name];
            }
        }

        // Only values actually saved by the user override the config file.
        if (function_exists('sp_theme_option_raw')) {
            $value = sp_theme_option_raw($theme, $name);
            if ($value === null) {
                return null;
            }
            return is_string($value) ? trim($value) : $value;
        }

        $value = sp_theme_option($name, null);
        if (is_string($value)) {
            $value = trim($value);
        }
        return $value;
    }
}

if (!function_exists('md_option_file')) {
    /**
     * Value stored in config.inc.php, without plugin overrides.
     */
    function md_option_file($key, $default = '')
    {
        $defaults = md_defaults();
        return array_key_exists($key, $defaults) ? $defaults[$key] : $default;
    }
}

if (!function_exists('md_option')) {
    /**
     * Plugin value first, then the config file, then $default.
     */
    function md_option($key, $default = '')
    {
        $value = md_plugin_option($key);
        if ($value === null || $value === '' || $value === []) {
            $value = md_option_file($key, $default);
        }
        return $value;
    }
}

if (!function_exists('md_config')) {
    /**
     * Merged configuration: config.inc.php underneath, SimplePress on top.
     */
    function md_config()
    {
        static $config = null;
        if ($config !== null) {
            return $config;
        }

        $defaults = md_defaults();
        $config = $defaults;

        // Brand.
        $brand = isset($defaults['brand']) && is_array($defaults['brand']) ? $defaults['brand'] : [];
        $brand = array_merge(['name' => '', 'tagline' => '', 'mark' => ''], $brand);
        foreach (['name', 'tagline'] as $field) {
            $saved = md_plugin_option('brand_' . $field);
            if ($saved !== null && $saved !== '') {
                $brand[$field] = $saved;
            }
        }
        if (trim((string) $brand['name']) === '' && function_exists('get_site_name')) {
            $brand['name'] = (string) get_site_name(false);
        }
        $config['brand'] = $brand;

        // Contact details.
        $contact = isset($defaults['contact']) && is_array($defaults['contact']) ? $defaults['contact'] : [];
        $contact = array_merge(['email' => '', 'phone' => '', 'address' => '', 'hours' => '', 'map' => ''], $contact);
        foreach ($contact as $field => $value) {
            $saved = md_plugin_option('contact_' . $field);
            if ($saved !== null && $saved !== '') {
                $contact[$field] = $saved;
            }
        }
        $config['contact'] = $contact;

        // Header call to action.
        $cta = isset($defaults['nav_cta']) && is_array($defaults['nav_cta']) ? $defaults['nav_cta'] : [];
        $cta = array_merge(['label' => '', 'url' => '', 'enabled' => true], $cta);
        $savedLabel = md_plugin_option('nav_cta_label');
        if ($savedLabel !== null && $savedLabel !== '') {
            $cta['label'] = $savedLabel;
        }
        $savedUrl = md_plugin_option('nav_cta_url');
        if ($savedUrl !== null && $savedUrl !== '') {
            $cta['url'] = $savedUrl;
        }
        $config['nav_cta'] = $cta;

        // Sections, one list per home layout.
        $config['sections'] = md_filter_sections(isset($defaults['sections']) ? $defaults['sections'] : []);
        $homes = isset($defaults['homes']) && is_array($defaults['homes']) ? $defaults['homes'] : [];
        $config['homes'] = [];
        foreach ($homes as $key => $list) {
            $key = preg_replace('/[^a-z0-9_-]/', '', (string) $key);
            if ($key !== '') {
                $config['homes'][$key] = md_filter_sections($list);
            }
        }

        // Palette: file colours, plugin accents on top.
        $palette = isset($defaults['palette']) && is_array($defaults['palette']) ? $defaults['palette'] : [];
        $base = [
            'bg' => '#ffffff', 'surface' => '#f4f6f9', 'ink' => '#111827', 'muted' => '#5b6472',
            'accent' => '#2563eb', 'accent_ink' => '#ffffff', 'line' => '#e2e6ec',
        ];
        $config['palette'] = [
            'light' => array_merge($base, isset($palette['light']) ? $palette['light'] : []),
            'dark'  => array_merge($base, isset($palette['dark']) ? $palette['dark'] : []),
        ];
        $accentLight = md_plugin_option('accent_light');
        if ($accentLight !== null && $accentLight !== '') {
            $config['palette']['light']['accent'] = $accentLight;
        }
        $accentDark = md_plugin_option('accent_dark');
        if ($accentDark !== null && $accentDark !== '') {
            $config['palette']['dark']['accent'] = $accentDark;
        }

        $mode = isset($defaults['theme']['mode']) ? (string) $defaults['theme']['mode'] : 'light';
        $config['theme'] = [
            'mode' => in_array($mode, ['light', 'dark'], true) ? $mode : 'light',
            'radius' => isset($defaults['theme']['radius']) ? (int) $defaults['theme']['radius'] : 14,
        ];

        // Footer note.
        $note = md_plugin_option('footer_note');
        $config['footer_note'] = $note !== null && $note !== '' ? $note : (isset($defaults['footer_note']) ? (string) $defaults['footer_note'] : '');

        return $config;
    }
}

if (!function_exists('md_mode')) {
    /**
     * Starting colour mode: saved choice, else the theme default.
     */
    function md_mode()
    {
        $choice = (string) md_option('color_mode', 'auto');
        if (in_array($choice, ['light', 'dark'], true)) {
            return $choice;
        }
        $config = md_config();
        return $config['theme']['mode'];
    }
}

if (!function_exists('md_palette')) {
    /**
     * Palette for a mode: light or dark.
     */
    function md_palette($mode = null)
    {
        $config = md_config();
        $mode = $mode === 'dark' ? 'dark' : 'light';
        return $config['palette'][$mode];
    }
}

if (!function_exists('md_opt')) {
    /**
     * Shorthand for any top level option.
     */
    function md_opt($key, $default = '')
    {
        return md_option($key, $default);
    }
}

if (!function_exists('md_str')) {
    /**
     * Interface string from the strings table.
     */
    function md_str($key, $fallback = '')
    {
        $strings = md_option_file('strings', []);
        if (is_array($strings) && isset($strings[$key]) && $strings[$key] !== '') {
            return (string) $strings[$key];
        }
        return $fallback !== '' ? $fallback : $key;
    }
}

if (!function_exists('md_e')) {
    function md_e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

/* -------------------------------------------------------------------------
 * URLS AND MEDIA
 * ---------------------------------------------------------------------- */

if (!function_exists('md_theme_url')) {
    function md_theme_url()
    {
        return function_exists('get_theme_url') ? rtrim(get_theme_url(false), '/') : '';
    }
}

if (!function_exists('md_theme_file')) {
    /**
     * Adds a cache busting version based on the file time.
     */
    function md_theme_file($relative)
    {
        $relative = ltrim((string) $relative, '/');
        $path = __DIR__ . '/' . $relative;
        $version = is_file($path) ? '?v=' . filemtime($path) : '';
        return md_theme_url() . '/' . $relative . $version;
    }
}

if (!function_exists('md_media_url')) {
    /**
     * Accepts a theme path, an absolute URL, a media library path or an ID.
     */
    function md_media_url($path)
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#i', $path) || strpos($path, 'data:') === 0) {
            return $path;
        }
        if (strpos($path, 'data/uploads/') === 0 || strpos($path, '/data/uploads/') === 0) {
            $root = function_exists('get_site_url') ? rtrim(get_site_url(false), '/') : '';
            return $root . '/' . ltrim($path, '/');
        }
        if (ctype_digit($path)) {
            $file = function_exists('get_upload_path') ? get_upload_path($path) : '';
            if ($file) {
                $root = function_exists('get_site_url') ? rtrim(get_site_url(false), '/') : '';
                return $root . '/' . ltrim(str_replace(GSROOTPATH, '', $file), '/');
            }
        }
        return md_theme_url() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('md_slug')) {
    function md_slug()
    {
        return function_exists('return_page_slug') ? (string) return_page_slug() : '';
    }
}

if (!function_exists('md_is_home')) {
    function md_is_home()
    {
        $slug = md_slug();
        return $slug === '' || $slug === 'index';
    }
}

if (!function_exists('md_is_admin')) {
    function md_is_admin()
    {
        return function_exists('is_logged_in') ? (bool) is_logged_in() : false;
    }
}

if (!function_exists('md_url_for_slug')) {
    function md_url_for_slug($slug)
    {
        foreach (md_menu_flat() as $item) {
            if ($item['slug'] === $slug) {
                return $item['url'];
            }
        }
        return function_exists('find_url') ? find_url($slug, '', 'relative') : '#';
    }
}

if (!function_exists('md_contact_url')) {
    /**
     * Header button URL: saved value, else the contact page, else mailto.
     */
    function md_contact_url()
    {
        $config = md_config();
        $url = isset($config['nav_cta']['url']) ? trim((string) $config['nav_cta']['url']) : '';
        if ($url !== '') {
            if (preg_match('#^(https?:)?//#i', $url) || strpos($url, 'mailto:') === 0 || strpos($url, 'tel:') === 0 || strpos($url, '#') === 0) {
                return $url;
            }
            return md_url_for_slug(ltrim($url, '/'));
        }
        foreach (['contact', 'kontakt'] as $slug) {
            if (md_url_for_slug($slug) !== '#') {
                return md_url_for_slug($slug);
            }
        }
        $email = isset($config['contact']['email']) ? trim((string) $config['contact']['email']) : '';
        return $email !== '' ? 'mailto:' . $email : '#contact';
    }
}

/* -------------------------------------------------------------------------
 * NAVIGATION
 * ---------------------------------------------------------------------- */

if (!function_exists('md_menu_flat')) {
    function md_menu_flat()
    {
        static $items = null;
        if ($items !== null) {
            return $items;
        }
        $items = [];
        if (!function_exists('menu_data')) {
            return $items;
        }
        $data = menu_data();
        if (!is_array($data)) {
            return $items;
        }
        foreach ($data as $page) {
            if ((string) $page['menu_status'] !== 'Y') {
                continue;
            }
            if ((string) $page['private'] === 'Y' && !md_is_admin()) {
                continue;
            }
            $label = trim((string) $page['menu_text']) !== '' ? trim((string) $page['menu_text']) : (string) $page['title'];
            $items[] = [
                'slug'   => (string) $page['slug'],
                'title'  => (string) $page['title'],
                'label'  => $label,
                'url'    => (string) $page['url'],
                'parent' => trim((string) $page['parent_slug']),
            ];
        }
        return $items;
    }
}

if (!function_exists('md_menu_branch')) {
    function md_menu_branch(array $items, $parent, $depth = 0)
    {
        $out = [];
        if ($depth > 4) {
            return $out;
        }
        foreach ($items as $item) {
            if ($item['parent'] !== $parent) {
                continue;
            }
            $out[] = [
                'slug'     => $item['slug'],
                'title'    => $item['title'],
                'label'    => $item['label'],
                'url'      => $item['url'],
                'children' => md_menu_branch($items, $item['slug'], $depth + 1),
            ];
        }
        return $out;
    }
}

if (!function_exists('md_menu_tree')) {
    function md_menu_tree()
    {
        static $tree = null;
        if ($tree !== null) {
            return $tree;
        }
        $flat = md_menu_flat();
        foreach ($flat as $index => $item) {
            if ($item['parent'] === '0') {
                $flat[$index]['parent'] = '';
            }
        }
        $tree = md_menu_branch($flat, '');
        return $tree;
    }
}

if (!function_exists('md_nav_is_active')) {
    function md_nav_is_active(array $item, $current)
    {
        if ($item['slug'] === $current) {
            return true;
        }
        foreach ($item['children'] as $child) {
            if (md_nav_is_active($child, $current)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('md_nav_list')) {
    /**
     * Navigation list with one level of dropdown.
     */
    function md_nav_list(array $items, $current, $class = 'nav', $depth = 0)
    {
        if (!$items) {
            return '';
        }
        $html = '<ul class="' . md_e($class) . '">';
        foreach ($items as $item) {
            $active = md_nav_is_active($item, $current);
            $children = isset($item['children']) ? $item['children'] : [];
            $linkClass = 'nav__link' . ($active ? ' is-active' : '');
            $html .= '<li class="nav__item' . ($children ? ' has-children' : '') . '">';
            $html .= '<a class="' . $linkClass . '" href="' . md_e($item['url']) . '"' . ($active ? ' aria-current="page"' : '') . '>' . md_e($item['label']);
            if ($children) {
                $html .= md_icon('chevron', 'nav__caret');
            }
            $html .= '</a>';
            if ($children) {
                $html .= '<button class="nav__sub-toggle" type="button" aria-expanded="false" aria-label="' . md_e('Open submenu: ' . $item['label']) . '">' . md_icon('chevron') . '</button>';
                $html .= md_nav_list($children, $current, 'nav__sub', $depth + 1);
            }
            $html .= '</li>';
        }
        $html .= '</ul>';
        return $html;
    }
}

if (!function_exists('md_brand_html')) {
    /**
     * Brand link: optional mark, name and tagline.
     */
    function md_brand_html($class = 'brand')
    {
        $config = md_config();
        $name = isset($config['brand']['name']) ? (string) $config['brand']['name'] : '';
        $tagline = isset($config['brand']['tagline']) ? (string) $config['brand']['tagline'] : '';
        $mark = isset($config['brand']['mark']) ? trim((string) $config['brand']['mark']) : '';
        if ($mark === '' && $name !== '') {
            $mark = strtoupper(substr($name, 0, 1));
        }
        $home = function_exists('get_site_url') ? get_site_url(false) : '/';

        $html = '<a class="' . md_e($class) . '" href="' . md_e($home) . '" aria-label="' . md_e($name) . '">';
        if ($mark !== '') {
            $html .= '<span class="' . md_e($class) . '__mark">' . md_e($mark) . '</span>';
        }
        $html .= '<span class="' . md_e($class) . '__text"><span class="' . md_e($class) . '__name">' . md_e($name) . '</span>';
        if ($tagline !== '') {
            $html .= '<span class="' . md_e($class) . '__tag">' . md_e($tagline) . '</span>';
        }
        $html .= '</span></a>';
        return $html;
    }
}

/* -------------------------------------------------------------------------
 * ICONS
 * ---------------------------------------------------------------------- */

if (!function_exists('md_icon')) {
    /**
     * Inline SVG icon, 1em by default.
     */
    function md_icon($name, $class = '')
    {
        $paths = [
            'arrow'    => '<path d="M4 12h16M13 5l7 7-7 7"/>',
            'arrow-up' => '<path d="M12 19V5M5 12l7-7 7 7"/>',
            'arrow-left' => '<path d="M20 12H4M11 5l-7 7 7 7"/>',
            'chevron'  => '<path d="M6 9l6 6 6-6"/>',
            'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
            'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'sun'      => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"/>',
            'moon'     => '<path d="M20 14.5A8.5 8.5 0 019.5 4 8.5 8.5 0 1020 14.5z"/>',
            'phone'    => '<path d="M6.6 3h3l1.4 4-2 1.2a12 12 0 005.8 5.8l1.2-2 4 1.4v3a2 2 0 01-2.2 2A16.8 16.8 0 014.6 5.2 2 2 0 016.6 3z"/>',
            'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
            'pin'      => '<path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
            'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'check'    => '<path d="M4 12.5l5 5L20 6.5"/>',
            'expand'   => '<path d="M9 4H4v5M15 4h5v5M15 20h5v-5M9 20H4v-5"/>',
            'quote'    => '<path d="M9 6H5v6h4c0 3-1.5 4.5-4 5M19 6h-4v6h4c0 3-1.5 4.5-4 5"/>',
            'target'   => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/>',
            'layers'   => '<path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/><path d="M3 17.5l9 5 9-5"/>',
            'chart'    => '<path d="M4 20V6M4 20h16"/><path d="M8 17v-5M13 17V9M18 17v-8"/>',
            'users'    => '<circle cx="9" cy="8" r="3.2"/><path d="M2.5 20a6.5 6.5 0 0113 0"/><path d="M16 5.4a3.2 3.2 0 010 5.2"/><path d="M17.5 14.4A6.5 6.5 0 0121.5 20"/>',
            'shield'   => '<path d="M12 3l7 3v5.5c0 4.4-3 8-7 9.5-4-1.5-7-5.1-7-9.5V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
            'spark'    => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/><path d="M18.5 16.5l.8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8.8-2.2z"/>',
            'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 9.5h17M8 3.5v3M16 3.5v3"/>',
            'book'     => '<path d="M4 5.5A2.5 2.5 0 016.5 3H20v15H6.5A2.5 2.5 0 004 20.5V5.5z"/><path d="M4 20.5A2.5 2.5 0 016.5 18H20v3H6.5A2.5 2.5 0 014 20.5z"/>',
            'globe'    => '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.4 2.3 3.6 5.1 3.6 8.5s-1.2 6.2-3.6 8.5c-2.4-2.3-3.6-5.1-3.6-8.5S9.6 5.8 12 3.5z"/>',
            'star'     => '<path d="M12 3.6l2.6 5.3 5.8.8-4.2 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8L3.6 9.7l5.8-.8L12 3.6z"/>',
            'plus'     => '<path d="M12 5v14M5 12h14"/>',
            'minus'    => '<path d="M5 12h14"/>',
            'search'   => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
        ];
        $path = isset($paths[$name]) ? $paths[$name] : $paths['arrow'];
        $classAttr = $class !== '' ? ' class="' . md_e($class) . '"' : '';
        return '<svg' . $classAttr . ' viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
    }
}

/* -------------------------------------------------------------------------
 * LAYOUT HELPERS
 * ---------------------------------------------------------------------- */

if (!function_exists('md_container_class')) {
    function md_container_class()
    {
        $width = (string) md_option('container', 'default');
        if (!in_array($width, ['default', 'wide', 'narrow'], true)) {
            $width = 'default';
        }
        return 'shell shell--' . $width;
    }
}

if (!function_exists('md_button')) {
    /**
     * Button link. Style: primary, ghost or text.
     */
    function md_button($label, $url, $style = 'primary', $attrs = '')
    {
        $label = trim((string) $label);
        if ($label === '') {
            return '';
        }
        $url = trim((string) $url);
        if ($url === '' || $url === '#') {
            $url = md_contact_url();
        } elseif (strpos($url, '#') !== 0 && !preg_match('#^(https?:|mailto:|tel:)#i', $url)) {
            $url = strpos($url, '?') === 0 ? $url : md_url_for_slug(ltrim($url, '/'));
        }
        $style = in_array($style, ['primary', 'ghost', 'text'], true) ? $style : 'primary';
        return '<a class="btn btn--' . $style . '" href="' . md_e($url) . '"' . ($attrs !== '' ? ' ' . $attrs : '') . '>' . md_e($label) . md_icon('arrow', 'btn__icon') . '</a>';
    }
}

if (!function_exists('md_buttons_html')) {
    function md_buttons_html(array $buttons)
    {
        $html = '';
        foreach ($buttons as $button) {
            if (!is_array($button) || empty($button['label'])) {
                continue;
            }
            $html .= md_button(
                $button['label'],
                isset($button['url']) ? $button['url'] : '',
                isset($button['style']) ? $button['style'] : 'primary'
            );
        }
        return $html !== '' ? '<div class="btn-row">' . $html . '</div>' : '';
    }
}

if (!function_exists('md_page_excerpt')) {
    /**
     * Short plain text teaser from the current page content.
     */
    function md_page_excerpt($limit = 180)
    {
        if (!function_exists('get_page_content')) {
            return '';
        }
        $text = strip_tags((string) get_page_content());
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $limit) {
            $text = mb_substr($text, 0, $limit, 'UTF-8') . '…';
        }
        return $text;
    }
}

if (!function_exists('md_breadcrumbs')) {
    function md_breadcrumbs()
    {
        if (!function_exists('return_page_title') || md_is_home()) {
            return '';
        }
        $home = function_exists('get_site_url') ? get_site_url(false) : '/';
        $html = '<nav class="crumbs" aria-label="Breadcrumb"><a href="' . md_e($home) . '">Home</a><span aria-hidden="true">/</span>';
        $html .= '<span aria-current="page">' . md_e(return_page_title(false)) . '</span></nav>';
        return $html;
    }
}

if (!function_exists('md_sidebar_links')) {
    /**
     * First level pages for the sidebar, current page marked.
     */
    function md_sidebar_links()
    {
        $items = array_slice(md_menu_tree(), 0, 8);
        if (!$items) {
            return '';
        }
        $current = md_slug();
        $html = '<ul class="side-nav">';
        foreach ($items as $item) {
            $active = $item['slug'] === $current;
            $html .= '<li><a href="' . md_e($item['url']) . '"' . ($active ? ' class="is-active" aria-current="page"' : '') . '>' . md_e($item['label']) . md_icon('arrow', 'side-nav__icon') . '</a></li>';
        }
        $html .= '</ul>';
        return $html;
    }
}

if (!function_exists('md_page_cta')) {
    /**
     * Small closing call to action for subpages.
     */
    function md_page_cta()
    {
        $config = md_config();
        $label = isset($config['nav_cta']['label']) ? (string) $config['nav_cta']['label'] : '';
        $email = isset($config['contact']['email']) ? (string) $config['contact']['email'] : '';
        $phone = isset($config['contact']['phone']) ? (string) $config['contact']['phone'] : '';
        $reach = $email !== '' ? $email : $phone;
        $html = '<section class="page-cta"><div class="shell"><div class="page-cta__inner">';
        $html .= '<div class="page-cta__copy"><p class="page-cta__kicker">' . md_e(md_str('next_step', 'Next step')) . '</p>';
        $html .= '<p class="page-cta__text">' . md_e(md_str('page_cta', 'Tell us what you are planning.')) . '</p></div>';
        if ($reach !== '') {
            $href = $email !== '' ? 'mailto:' . $email : 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
            $html .= '<a class="page-cta__reach" href="' . md_e($href) . '">' . md_e($reach) . '</a>';
        }
        $html .= md_button($label !== '' ? $label : 'Contact', '', 'primary');
        $html .= '</div></div></section>';
        return $html;
    }
}

/* -------------------------------------------------------------------------
 * SECTIONS
 * ---------------------------------------------------------------------- */

if (!function_exists('md_sections')) {
    function md_sections()
    {
        $config = md_config();
        return isset($config['sections']) && is_array($config['sections']) ? $config['sections'] : [];
    }
}

if (!function_exists('md_section_anchor')) {
    function md_section_anchor($type)
    {
        $map = [
            'services' => 'services',
            'cases'    => 'work',
            'process'  => 'process',
            'pricing'  => 'pricing',
            'quotes'   => 'testimonials',
            'faq'      => 'faq',
            'team'     => 'team',
            'stats'    => 'numbers',
            'logos'    => 'clients',
            'cta'      => 'contact',
        ];
        return isset($map[$type]) ? $map[$type] : $type;
    }
}

if (!function_exists('md_part')) {
    /**
     * Includes a part with variables in scope.
     */
    function md_part($name, array $vars = [])
    {
        $file = __DIR__ . '/parts/' . basename((string) $name) . '.php';
        if (!is_file($file)) {
            return;
        }
        extract($vars, EXTR_SKIP);
        include $file;
    }
}

if (!function_exists('md_render_sections')) {
    function md_render_sections($sections = null)
    {
        if ($sections === null) {
            $sections = md_sections();
        }
        foreach ($sections as $section) {
            if (!is_array($section) || empty($section['type'])) {
                continue;
            }
            $type = preg_replace('/[^a-z0-9_-]/', '', (string) $section['type']);
            if (!is_file(__DIR__ . '/parts/' . $type . '.php')) {
                continue;
            }
            $vars = $section;
            unset($vars['type']);
            $vars['section'] = $section;
            $vars['anchor'] = md_section_anchor($type);
            md_part($type, $vars);
        }
    }
}

if (!function_exists('md_section_head')) {
    /**
     * Reusable heading block for sections.
     */
    function md_section_head(array $data, $class = '')
    {
        $title = isset($data['title']) ? trim((string) $data['title']) : '';
        $lead = isset($data['lead']) ? trim((string) $data['lead']) : '';
        if ($title === '' && $lead === '') {
            return '';
        }
        $html = '<header class="section-head' . ($class !== '' ? ' ' . $class : '') . '">';
        if (!empty($data['eyebrow'])) {
            $html .= '<p class="eyebrow">' . md_e($data['eyebrow']) . '</p>';
        }
        if ($title !== '') {
            $html .= '<h2 class="section-head__title">' . md_e($title) . '</h2>';
        }
        if ($lead !== '') {
            $html .= '<p class="section-head__lead">' . md_e($lead) . '</p>';
        }
        $html .= '</header>';
        return $html;
    }
}

/* -------------------------------------------------------------------------
 * SIMPLESPRESS
 * ---------------------------------------------------------------------- */

if (!function_exists('md_simplepress_sections')) {
    function md_simplepress_sections()
    {
        return [
            'md-appearance' => ['label' => 'Meridian: appearance', 'priority' => 20],
            'md-brand'      => ['label' => 'Meridian: brand and navigation', 'priority' => 21],
            'md-home'       => ['label' => 'Meridian: home page', 'priority' => 22],
            'md-sections'   => ['label' => 'Meridian: sections', 'priority' => 23],
            'md-contact'    => ['label' => 'Meridian: contact and footer', 'priority' => 73],
        ];
    }
}

if (!function_exists('md_simplepress_fields')) {
    function md_simplepress_fields()
    {
        static $fields = null;
        if ($fields !== null) {
            return $fields;
        }
        $defaults = md_defaults();
        $contact = isset($defaults['contact']) && is_array($defaults['contact']) ? $defaults['contact'] : [];
        $brand = isset($defaults['brand']) && is_array($defaults['brand']) ? $defaults['brand'] : [];
        $cta = isset($defaults['nav_cta']) && is_array($defaults['nav_cta']) ? $defaults['nav_cta'] : [];
        $light = isset($defaults['palette']['light']) ? $defaults['palette']['light'] : [];
        $dark = isset($defaults['palette']['dark']) ? $defaults['palette']['dark'] : [];

        $fields = [
            'color_mode' => [
                'label' => 'Starting colour mode',
                'type' => 'select',
                'section' => 'md-appearance',
                'priority' => 10,
                'default' => (string) ($defaults['color_mode'] ?? 'auto'),
                'options' => [
                    ['value' => 'auto', 'label' => 'Theme default'],
                    ['value' => 'light', 'label' => 'Light'],
                    ['value' => 'dark', 'label' => 'Dark'],
                ],
            ],
            'nav_style' => [
                'label' => 'Navigation style',
                'type' => 'select',
                'section' => 'md-appearance',
                'priority' => 20,
                'default' => (string) ($defaults['nav_style'] ?? 'classic'),
                'options' => [
                    ['value' => 'classic', 'label' => 'Classic bar'],
                    ['value' => 'centered', 'label' => 'Centred, stacked'],
                    ['value' => 'split', 'label' => 'Split around the logo'],
                    ['value' => 'pill', 'label' => 'Floating pill'],
                ],
            ],
            'container' => [
                'label' => 'Content width',
                'type' => 'select',
                'section' => 'md-appearance',
                'priority' => 30,
                'default' => (string) ($defaults['container'] ?? 'default'),
                'options' => [
                    ['value' => 'default', 'label' => 'Default'],
                    ['value' => 'wide', 'label' => 'Wide'],
                    ['value' => 'narrow', 'label' => 'Narrow'],
                ],
            ],
            'accent_light' => [
                'label' => 'Accent in light mode',
                'type' => 'color',
                'section' => 'md-appearance',
                'priority' => 40,
                'default' => (string) ($light['accent'] ?? '#2563eb'),
            ],
            'accent_dark' => [
                'label' => 'Accent in dark mode',
                'type' => 'color',
                'section' => 'md-appearance',
                'priority' => 50,
                'default' => (string) ($dark['accent'] ?? '#60a5fa'),
            ],
            'brand_name' => [
                'label' => 'Company name',
                'type' => 'text',
                'section' => 'md-brand',
                'priority' => 10,
                'default' => (string) ($brand['name'] ?? ''),
            ],
            'brand_tagline' => [
                'label' => 'Tagline',
                'type' => 'text',
                'section' => 'md-brand',
                'priority' => 20,
                'default' => (string) ($brand['tagline'] ?? ''),
            ],
            'nav_cta_label' => [
                'label' => 'Header button label',
                'type' => 'text',
                'section' => 'md-brand',
                'priority' => 30,
                'default' => (string) ($cta['label'] ?? ''),
            ],
            'nav_cta_url' => [
                'label' => 'Header button URL',
                'type' => 'text',
                'section' => 'md-brand',
                'priority' => 40,
                'default' => '',
                'description' => 'Leave empty for the contact page.',
            ],
            'hero_title' => [
                'label' => 'Hero heading',
                'type' => 'textarea',
                'section' => 'md-home',
                'priority' => 10,
                'default' => '',
                'description' => 'Leave empty to use the copy from config.inc.php. Line breaks are kept.',
            ],
            'hero_lead' => [
                'label' => 'Hero paragraph',
                'type' => 'textarea',
                'section' => 'md-home',
                'priority' => 20,
                'default' => '',
            ],
            'hero_image' => [
                'label' => 'Hero image',
                'type' => 'image',
                'section' => 'md-home',
                'priority' => 30,
                'default' => '',
                'description' => 'Media library file or a theme path such as images/hero.jpg.',
            ],
            'footer_note' => [
                'label' => 'Footer note',
                'type' => 'textarea',
                'section' => 'md-contact',
                'priority' => 10,
                'default' => (string) ($defaults['footer_note'] ?? ''),
            ],
            'contact_email' => [
                'label' => 'Email',
                'type' => 'text',
                'section' => 'md-contact',
                'priority' => 20,
                'default' => (string) ($contact['email'] ?? ''),
            ],
            'contact_phone' => [
                'label' => 'Phone',
                'type' => 'text',
                'section' => 'md-contact',
                'priority' => 30,
                'default' => (string) ($contact['phone'] ?? ''),
            ],
            'contact_address' => [
                'label' => 'Address',
                'type' => 'text',
                'section' => 'md-contact',
                'priority' => 40,
                'default' => (string) ($contact['address'] ?? ''),
            ],
            'contact_hours' => [
                'label' => 'Opening hours',
                'type' => 'text',
                'section' => 'md-contact',
                'priority' => 50,
                'default' => (string) ($contact['hours'] ?? ''),
            ],
        ];

        $priority = 10;
        foreach (md_section_types() as $type => $label) {
            $fields['hide_' . $type] = [
                'label' => 'Hide ' . strtolower($label),
                'type' => 'toggle',
                'section' => 'md-sections',
                'priority' => $priority,
                'default' => 0,
            ];
            $priority += 10;
        }

        return $fields;
    }
}

if (!function_exists('md_simplepress_register')) {
    function md_simplepress_register()
    {
        static $done = false;
        if ($done || !function_exists('sp_customizer_add_setting')) {
            return;
        }
        $done = true;

        foreach (md_simplepress_sections() as $id => $section) {
            if (function_exists('sp_customizer_add_section')) {
                sp_customizer_add_section($id, $section['label'], ['priority' => $section['priority']]);
            }
        }
        foreach (md_simplepress_fields() as $key => $field) {
            $args = [
                'label' => $field['label'],
                'type' => $field['type'],
                'default' => $field['default'],
                'section' => $field['section'],
                'priority' => isset($field['priority']) ? $field['priority'] : 10,
                'description' => isset($field['description']) ? $field['description'] : '',
            ];
            foreach (['options', 'min', 'max', 'step', 'accept', 'rows'] as $extra) {
                if (isset($field[$extra])) {
                    $args[$extra] = $field[$extra];
                }
            }
            sp_customizer_add_setting('md_' . $key, $args);
        }
    }
}

md_simplepress_register();
