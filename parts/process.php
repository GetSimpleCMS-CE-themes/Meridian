<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section" id="<?php echo md_e($anchor); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <div class="section-top">
            <?php echo md_section_head(get_defined_vars()); ?>
            <?php echo md_button(md_str('contact', 'Book a call'), '', 'ghost btn--sm'); ?>
        </div>
        <div class="process__grid">
            <?php $i = 0; foreach ($items as $item): if (empty($item['title'])) { continue; } $i++; ?>
            <div class="step" data-reveal>
                <span class="step__num"><?php echo md_e(str_pad((string) $i, 2, '0', STR_PAD_LEFT)); ?></span>
                <h3 class="step__title"><?php echo md_e($item['title']); ?></h3>
                <?php if (!empty($item['text'])): ?><p class="step__text"><?php echo md_e($item['text']); ?></p><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
