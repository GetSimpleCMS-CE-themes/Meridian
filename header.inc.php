<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Meridian - document head, header and navigation.
 *
 * Four layouts: classic bar, centred stack, split around the logo, floating pill.
 */
global $LANG;

$md_config  = md_config();
$md_current = md_slug();
$md_items   = md_menu_tree();
$md_nav     = (string) md_option('nav_style', 'classic');
$md_nav     = in_array($md_nav, ['classic', 'centered', 'split', 'pill'], true) ? $md_nav : 'classic';
$md_mode    = md_mode();
$md_light   = md_palette('light');
$md_dark    = md_palette('dark');
$md_lang    = !empty($LANG) ? str_replace('_', '-', (string) $LANG) : 'en';
$md_cta     = isset($md_config['nav_cta']) ? $md_config['nav_cta'] : [];
$md_cta_on  = !isset($md_cta['enabled']) || $md_cta['enabled'];
$md_cta_lbl = !empty($md_cta['label']) ? (string) $md_cta['label'] : md_str('contact', 'Contact');
$md_contact = $md_config['contact'];
$md_half    = (int) ceil(count($md_items) / 2);
$md_left    = $md_nav === 'split' ? array_slice($md_items, 0, $md_half) : [];
$md_right   = $md_nav === 'split' ? array_slice($md_items, $md_half) : [];
$md_body    = 'page-' . ($md_current !== '' ? $md_current : 'home') . ' nav-' . $md_nav;
?>
<!DOCTYPE html>
<html lang="<?php echo md_e($md_lang); ?>" data-mode="<?php echo md_e($md_mode); ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php get_page_clean_title(); ?> &middot; <?php get_site_name(); ?></title>
<script>
document.documentElement.classList.add('js');
(function () {
    try {
        var saved = localStorage.getItem('meridian-mode');
        var mode = saved === 'light' || saved === 'dark' ? saved : '<?php echo $md_mode === 'dark' ? 'dark' : 'light'; ?>';
        document.documentElement.setAttribute('data-mode', mode);
    } catch (e) {}
})();
</script>
<link rel="stylesheet" href="<?php echo md_e(md_theme_file('css/style.css')); ?>">
<style>
:root {
    --bg: <?php echo md_e($md_light['bg']); ?>;
    --surface: <?php echo md_e($md_light['surface']); ?>;
    --ink: <?php echo md_e($md_light['ink']); ?>;
    --muted: <?php echo md_e($md_light['muted']); ?>;
    --accent: <?php echo md_e($md_light['accent']); ?>;
    --accent-ink: <?php echo md_e($md_light['accent_ink']); ?>;
    --line: <?php echo md_e($md_light['line']); ?>;
    --radius: <?php echo (int) $md_config['theme']['radius']; ?>px;
}
html[data-mode="dark"] {
    --bg: <?php echo md_e($md_dark['bg']); ?>;
    --surface: <?php echo md_e($md_dark['surface']); ?>;
    --ink: <?php echo md_e($md_dark['ink']); ?>;
    --muted: <?php echo md_e($md_dark['muted']); ?>;
    --accent: <?php echo md_e($md_dark['accent']); ?>;
    --accent-ink: <?php echo md_e($md_dark['accent_ink']); ?>;
    --line: <?php echo md_e($md_dark['line']); ?>;
}
</style>
<?php if (function_exists('exec_action')) { exec_action('theme-header'); } ?>
</head>
<body class="<?php echo md_e($md_body); ?>">
<a class="skip" href="#main"><?php echo md_e(md_str('skip', 'Skip to content')); ?></a>

<header class="site-head site-head--<?php echo md_e($md_nav); ?>" data-head>
    <div class="site-head__bar">
        <div class="<?php echo md_e(md_container_class()); ?> site-head__inner">

            <?php if ($md_nav === 'split'): ?>
            <nav class="site-nav site-nav--left" aria-label="Main">
                <?php echo md_nav_list($md_left, $md_current, 'nav'); ?>
            </nav>
            <?php echo md_brand_html('brand'); ?>
            <nav class="site-nav site-nav--right" aria-label="Secondary">
                <?php echo md_nav_list($md_right, $md_current, 'nav'); ?>
            </nav>
            <div class="site-head__end">
            <?php elseif ($md_nav === 'centered'): ?>
            <div class="site-head__lead"><?php echo md_brand_html('brand'); ?></div>
            <nav class="site-nav site-nav--stack" aria-label="Main">
                <?php echo md_nav_list($md_items, $md_current, 'nav'); ?>
            </nav>
            <div class="site-head__end">
            <?php else: ?>
            <div class="site-head__lead"><?php echo md_brand_html('brand'); ?></div>
            <nav class="site-nav" aria-label="Main">
                <?php echo md_nav_list($md_items, $md_current, 'nav'); ?>
            </nav>
            <div class="site-head__end">
            <?php endif; ?>

                <button class="icon-btn mode-toggle" type="button" data-mode-toggle aria-label="<?php echo md_e(md_str('light', 'Switch colour mode')); ?>" aria-pressed="false">
                    <span class="mode-toggle__sun"><?php echo md_icon('sun'); ?></span>
                    <span class="mode-toggle__moon"><?php echo md_icon('moon'); ?></span>
                </button>
                <?php if ($md_cta_on): ?>
                <a class="btn btn--primary btn--sm head-cta" href="<?php echo md_e(md_contact_url()); ?>"><?php echo md_e($md_cta_lbl); ?></a>
                <?php endif; ?>
                <button class="icon-btn burger" type="button" data-drawer-open aria-label="<?php echo md_e(md_str('menu', 'Menu')); ?>" aria-expanded="false" aria-controls="site-drawer">
                    <?php echo md_icon('menu'); ?>
                </button>
            </div>
        </div>
    </div>
</header>

<div class="drawer" id="site-drawer" data-drawer hidden>
    <div class="drawer__panel" role="dialog" aria-modal="true" aria-label="<?php echo md_e(md_str('menu', 'Menu')); ?>">
        <div class="drawer__top">
            <?php echo md_brand_html('brand brand--drawer'); ?>
            <button class="icon-btn" type="button" data-drawer-close aria-label="<?php echo md_e(md_str('close', 'Close')); ?>"><?php echo md_icon('close'); ?></button>
        </div>
        <nav class="drawer__nav" aria-label="Mobile">
            <?php echo md_nav_list($md_items, $md_current, 'nav nav--drawer'); ?>
        </nav>
        <div class="drawer__foot">
            <?php if (!empty($md_contact['email'])): ?><a href="mailto:<?php echo md_e($md_contact['email']); ?>"><?php echo md_e($md_contact['email']); ?></a><?php endif; ?>
            <?php if (!empty($md_contact['phone'])): ?><a href="tel:<?php echo md_e(preg_replace('/[^0-9+]/', '', $md_contact['phone'])); ?>"><?php echo md_e($md_contact['phone']); ?></a><?php endif; ?>
            <?php if ($md_cta_on): ?>
            <a class="btn btn--primary" href="<?php echo md_e(md_contact_url()); ?>"><?php echo md_e($md_cta_lbl); ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>

<main id="main">
