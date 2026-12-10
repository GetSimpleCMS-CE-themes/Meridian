<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section section--tight stats" id="<?php echo md_e($anchor); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <?php if (!empty($title)): ?><header class="section-head"><h2 class="section-head__title"><?php echo md_e($title); ?></h2></header><?php endif; ?>
        <div class="stats__grid">
            <?php foreach ($items as $item): if (!isset($item['value'])) { continue; } ?>
            <div class="stat" data-reveal>
                <p class="stat__value"><?php echo md_e($item['value']); ?></p>
                <p class="stat__label"><?php echo md_e(isset($item['label']) ? $item['label'] : ''); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
