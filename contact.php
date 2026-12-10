<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Meridian - contact page: details, map and the page content.
 */
include __DIR__ . '/header.inc.php';
$md_config  = md_config();
$md_contact = $md_config['contact'];
md_part('page-head');
?>
<section class="section section--page">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <div class="contact-grid">
            <div>
                <div class="contact-cards">
                    <?php if (!empty($md_contact['email'])): ?>
                    <div class="contact-card">
                        <span class="contact-card__icon"><?php echo md_icon('mail'); ?></span>
                        <div><p class="contact-card__label"><?php echo md_e(md_str('email_label', 'Email')); ?></p><p class="contact-card__value"><a href="mailto:<?php echo md_e($md_contact['email']); ?>"><?php echo md_e($md_contact['email']); ?></a></p></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($md_contact['phone'])): ?>
                    <div class="contact-card">
                        <span class="contact-card__icon"><?php echo md_icon('phone'); ?></span>
                        <div><p class="contact-card__label"><?php echo md_e(md_str('call_label', 'Phone')); ?></p><p class="contact-card__value"><a href="tel:<?php echo md_e(preg_replace('/[^0-9+]/', '', $md_contact['phone'])); ?>"><?php echo md_e($md_contact['phone']); ?></a></p></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($md_contact['address'])): ?>
                    <div class="contact-card">
                        <span class="contact-card__icon"><?php echo md_icon('pin'); ?></span>
                        <div><p class="contact-card__label"><?php echo md_e(md_str('address_label', 'Studio')); ?></p><p class="contact-card__value"><?php echo md_e($md_contact['address']); ?></p></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($md_contact['hours'])): ?>
                    <div class="contact-card">
                        <span class="contact-card__icon"><?php echo md_icon('clock'); ?></span>
                        <div><p class="contact-card__label"><?php echo md_e(md_str('hours_label', 'Hours')); ?></p><p class="contact-card__value"><?php echo md_e($md_contact['hours']); ?></p></div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="prose" style="margin-top: 1.6rem"><?php get_page_content(); ?></div>
            </div>
            <?php if (!empty($md_contact['map'])): ?>
            <div class="contact-map">
                <iframe src="<?php echo md_e($md_contact['map']); ?>" title="<?php echo md_e(md_str('map', 'Map')); ?>" loading="lazy"></iframe>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/footer.inc.php';
