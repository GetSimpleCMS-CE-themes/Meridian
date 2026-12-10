<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section section--muted" id="<?php echo md_e($anchor); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <?php echo md_section_head(get_defined_vars()); ?>
        <div class="team__grid">
            <?php foreach ($items as $item): if (empty($item['name'])) { continue; } ?>
            <article class="member" data-reveal>
                <?php if (!empty($item['image'])): ?>
                <div class="member__photo"><img src="<?php echo md_e(md_media_url($item['image'])); ?>" alt="<?php echo md_e($item['name']); ?>" loading="lazy" width="600" height="690"></div>
                <?php endif; ?>
                <p class="member__name"><?php echo md_e($item['name']); ?></p>
                <?php if (!empty($item['role'])): ?><p class="member__role"><?php echo md_e($item['role']); ?></p><?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
