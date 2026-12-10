<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$items = isset($items) && is_array($items) ? $items : [];
if (!$items) { return; }
?>
<section class="section" id="<?php echo md_e($anchor); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <div class="section-top">
            <?php echo md_section_head(get_defined_vars()); ?>
            <a class="lead-link" href="<?php echo md_e(md_url_for_slug('services')); ?>"><?php echo md_e(md_str('all_work', 'All work')); ?><?php echo md_icon('arrow'); ?></a>
        </div>
        <div class="cases__grid">
            <?php foreach ($items as $item): if (empty($item['title'])) { continue; } ?>
            <article class="case" data-reveal>
                <?php if (!empty($item['image'])): ?>
                <div class="case__media">
                    <img src="<?php echo md_e(md_media_url($item['image'])); ?>" alt="" loading="lazy" width="800" height="600">
                    <?php if (!empty($item['result'])): ?><span class="case__result"><?php echo md_e($item['result']); ?></span><?php endif; ?>
                </div>
                <?php endif; ?>
                <div class="case__body">
                    <?php if (!empty($item['tag'])): ?><p class="case__tag"><?php echo md_e($item['tag']); ?></p><?php endif; ?>
                    <h3 class="case__title"><?php echo md_e($item['title']); ?></h3>
                    <?php if (!empty($item['text'])): ?><p class="case__text"><?php echo md_e($item['text']); ?></p><?php endif; ?>
                    <a class="case__link" href="<?php echo md_e(!empty($item['url']) ? md_media_url($item['url']) : md_contact_url()); ?>"><?php echo md_e(md_str('read_more', 'Read more')); ?><?php echo md_icon('arrow'); ?></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
