<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="logos" aria-label="<?php echo md_e(isset($title) ? $title : 'Clients'); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <?php if (!empty($title)): ?><p class="logos__title"><?php echo md_e($title); ?></p><?php endif; ?>
        <div class="logos__row">
            <?php foreach ($items as $item): ?>
            <span class="logos__item"><?php echo md_e($item); ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>
