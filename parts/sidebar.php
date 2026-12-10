<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$md_config  = md_config();
$md_contact = $md_config['contact'];
?>
<aside class="side">
    <?php $links = md_sidebar_links(); if ($links !== ''): ?>
    <div class="side__block">
        <p class="side__title"><?php echo md_e(md_str('pages', 'Pages')); ?></p>
        <?php echo $links; ?>
    </div>
    <?php endif; ?>
    <div class="side__block">
        <p class="side__title"><?php echo md_e(md_str('contact', 'Contact')); ?></p>
        <div class="side__contact">
            <?php if (!empty($md_contact['email'])): ?><a href="mailto:<?php echo md_e($md_contact['email']); ?>"><?php echo md_e($md_contact['email']); ?></a><?php endif; ?>
            <?php if (!empty($md_contact['phone'])): ?><a href="tel:<?php echo md_e(preg_replace('/[^0-9+]/', '', $md_contact['phone'])); ?>"><?php echo md_e($md_contact['phone']); ?></a><?php endif; ?>
            <?php if (!empty($md_contact['address'])): ?><span><?php echo md_e($md_contact['address']); ?></span><?php endif; ?>
        </div>
        <div class="side__cta"><?php echo md_button(md_str('contact', 'Book a call'), '', 'primary btn--sm'); ?></div>
    </div>
</aside>
