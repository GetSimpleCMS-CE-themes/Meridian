<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Meridian - footer
 */
$md_config  = md_config();
$md_contact = $md_config['contact'];
$md_brand   = $md_config['brand'];
$md_social  = md_option('social', []);
$md_social  = is_array($md_social) ? $md_social : [];
$md_year    = date('Y');
$md_items   = array_slice(md_menu_tree(), 0, 6);
?>
</main>

<footer class="site-foot">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <div class="site-foot__top">
            <div class="site-foot__brand">
                <?php echo md_brand_html('brand brand--foot'); ?>
                <?php if (!empty($md_config['footer_note'])): ?>
                <p class="site-foot__note"><?php echo md_e($md_config['footer_note']); ?></p>
                <?php endif; ?>
                <?php if ($md_social): ?>
                <ul class="socials">
                    <?php foreach ($md_social as $item): ?>
                    <li><a href="<?php echo md_e($item['url']); ?>" rel="noopener noreferrer" target="_blank"><?php echo md_e($item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>

            <div class="site-foot__col">
                <p class="site-foot__label"><?php echo md_e(md_str('footer_menu', 'Studio')); ?></p>
                <ul class="site-foot__list">
                    <?php foreach ($md_items as $item): ?>
                    <li><a href="<?php echo md_e($item['url']); ?>"><?php echo md_e($item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="site-foot__col">
                <p class="site-foot__label"><?php echo md_e(md_str('footer_contact', 'Contact')); ?></p>
                <ul class="site-foot__list">
                    <?php if (!empty($md_contact['email'])): ?>
                    <li><a href="mailto:<?php echo md_e($md_contact['email']); ?>"><?php echo md_e($md_contact['email']); ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty($md_contact['phone'])): ?>
                    <li><a href="tel:<?php echo md_e(preg_replace('/[^0-9+]/', '', $md_contact['phone'])); ?>"><?php echo md_e($md_contact['phone']); ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty($md_contact['address'])): ?>
                    <li><?php echo md_e($md_contact['address']); ?></li>
                    <?php endif; ?>
                    <?php if (!empty($md_contact['hours'])): ?>
                    <li><?php echo md_e($md_contact['hours']); ?></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="site-foot__col site-foot__col--cta">
                <p class="site-foot__label"><?php echo md_e(md_str('footer_start', 'Start here')); ?></p>
                <p class="site-foot__cta-text"><?php echo md_e(md_str('footer_cta', 'Tell us what you are planning. We answer within one working day.')); ?></p>
                <?php echo md_button(md_str('contact', 'Book a call'), '', 'primary'); ?>
            </div>
        </div>

        <div class="site-foot__bottom">
            <p>&copy; <?php echo md_e($md_year); ?> <?php echo md_e($md_brand['name']); ?></p>
            <p class="site-foot__credit"><?php echo md_e(md_str('theme_by', 'Meridian theme for GetSimple CMS CE')); ?> &middot; <?php echo md_e(md_str('photos_by', 'Demo photos from Pexels')); ?></p>
        </div>
    </div>
</footer>

<button class="to-top" type="button" data-to-top aria-label="<?php echo md_e(md_str('back_to_top', 'Back to top')); ?>"><?php echo md_icon('arrow-up'); ?></button>

<script src="<?php echo md_e(md_theme_file('js/theme.js')); ?>" defer></script>
<?php if (function_exists('exec_action')) { exec_action('theme-footer'); } ?>
</body>
</html>
