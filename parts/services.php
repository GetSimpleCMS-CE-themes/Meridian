<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section" id="<?php echo md_e($anchor); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <?php echo md_section_head(get_defined_vars()); ?>
        <div class="services__grid">
            <?php foreach ($items as $item): if (empty($item['title'])) { continue; } ?>
            <article class="service" data-reveal>
                <span class="service__icon"><?php echo md_icon(isset($item['icon']) ? $item['icon'] : 'target'); ?></span>
                <h3 class="service__title"><?php echo md_e($item['title']); ?></h3>
                <?php if (!empty($item['text'])): ?><p class="service__text"><?php echo md_e($item['text']); ?></p><?php endif; ?>
                <?php if (!empty($item['link'])): ?><a class="lead-link" href="<?php echo md_e($item['link']); ?>"><?php echo md_e(md_str('read_more', 'Read more')); ?><?php echo md_icon('arrow'); ?></a><?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
