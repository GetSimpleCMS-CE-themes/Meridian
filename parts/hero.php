<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$layout  = isset($layout) ? (string) $layout : 'split';
$layout  = in_array($layout, ['split', 'center', 'image'], true) ? $layout : 'split';
$image   = isset($image) ? (string) $image : '';
$badge   = isset($badge) && is_array($badge) ? $badge : [];
$metrics = isset($metrics) && is_array($metrics) ? $metrics : [];
$buttons = isset($buttons) && is_array($buttons) ? $buttons : [];
$title   = isset($title) ? (string) $title : '';
$lead    = isset($lead) ? (string) $lead : '';
?>
<section class="hero hero--<?php echo md_e($layout); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <div class="hero__inner">
            <div class="hero__copy" data-reveal>
                <?php if (!empty($eyebrow)): ?><p class="eyebrow"><?php echo md_e($eyebrow); ?></p><?php endif; ?>
                <h1 class="hero__title"><?php echo md_e($title); ?></h1>
                <?php if ($lead !== ''): ?><p class="hero__lead"><?php echo md_e($lead); ?></p><?php endif; ?>
                <?php echo md_buttons_html($buttons); ?>
                <?php if ($metrics): ?>
                <div class="hero__metrics">
                    <?php foreach ($metrics as $metric): if (empty($metric['value'])) { continue; } ?>
                    <div class="hero__metric">
                        <strong><?php echo md_e($metric['value']); ?></strong>
                        <span><?php echo md_e(isset($metric['label']) ? $metric['label'] : ''); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php if ($image !== ''): ?>
            <div class="hero__media" data-reveal>
                <img src="<?php echo md_e(md_media_url($image)); ?>" alt="<?php echo md_e(isset($image_alt) ? $image_alt : ''); ?>" width="1200" height="1000" fetchpriority="high">
                <?php if (!empty($badge['label'])): ?>
                <div class="hero__badge">
                    <span class="hero__dot"></span>
                    <div><strong><?php echo md_e($badge['label']); ?></strong><span><?php echo md_e(isset($badge['text']) ? $badge['text'] : ''); ?></span></div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
