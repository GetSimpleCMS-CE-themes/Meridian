<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$image = isset($image) ? (string) $image : '';
?>
<section class="section section--cta" id="<?php echo md_e($anchor); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <div class="cta<?php echo $image !== '' ? ' cta--image' : ''; ?>" data-reveal>
            <?php if ($image !== ''): ?>
            <div class="cta__bg" aria-hidden="true"><img src="<?php echo md_e(md_media_url($image)); ?>" alt="" loading="lazy" width="1600" height="900"></div>
            <?php endif; ?>
            <div class="cta__inner">
                <p class="eyebrow"><?php echo md_e(isset($eyebrow) && $eyebrow !== '' ? $eyebrow : md_str('next_step', 'Next step')); ?></p>
                <?php if (!empty($title)): ?><h2 class="cta__title"><?php echo md_e($title); ?></h2><?php endif; ?>
                <?php if (!empty($text)): ?><p class="cta__text"><?php echo md_e($text); ?></p><?php endif; ?>
                <?php echo md_button(isset($label) && $label !== '' ? $label : md_str('contact', 'Book a call'), isset($url) ? $url : '', 'primary'); ?>
            </div>
        </div>
    </div>
</section>
