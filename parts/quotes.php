<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section" id="<?php echo md_e($anchor); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <?php echo md_section_head(get_defined_vars()); ?>
        <div class="quotes__grid">
            <?php foreach ($items as $item): if (empty($item['quote'])) { continue; } ?>
            <figure class="quote" data-reveal>
                <span class="quote__mark"><?php echo md_icon('quote'); ?></span>
                <blockquote class="quote__text"><?php echo md_e($item['quote']); ?></blockquote>
                <figcaption class="quote__who">
                    <p class="quote__name"><?php echo md_e(isset($item['name']) ? $item['name'] : ''); ?></p>
                    <?php if (!empty($item['role'])): ?><p class="quote__role"><?php echo md_e($item['role']); ?></p><?php endif; ?>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
