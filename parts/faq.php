<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section" id="<?php echo md_e($anchor); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <div class="with-side">
            <div class="with-side__main">
                <?php echo md_section_head(get_defined_vars()); ?>
            </div>
            <div class="with-side__side">
                <?php echo md_button(md_str('contact', 'Book a call'), '', 'ghost'); ?>
            </div>
        </div>
        <div class="faq__list">
            <?php foreach ($items as $item): if (empty($item['q'])) { continue; } ?>
            <details class="faq__item">
                <summary class="faq__q"><?php echo md_e($item['q']); ?><?php echo md_icon('plus'); ?></summary>
                <?php if (!empty($item['a'])): ?><div class="faq__a"><?php echo md_e($item['a']); ?></div><?php endif; ?>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
