<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$plans = isset($plans) && is_array($plans) ? $plans : [];
if (!$plans) { return; }
?>
<section class="section section--muted" id="<?php echo md_e($anchor); ?>">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <?php echo md_section_head(get_defined_vars(), 'section-head--center'); ?>
        <div class="pricing__grid<?php echo count($plans) === 1 ? ' pricing__grid--solo' : ''; ?>">
            <?php foreach ($plans as $plan): if (empty($plan['name'])) { continue; } ?>
            <div class="plan<?php echo !empty($plan['featured']) ? ' plan--featured' : ''; ?>" data-reveal>
                <div class="plan__head">
                    <p class="plan__name"><?php echo md_e($plan['name']); ?></p>
                    <?php if (!empty($plan['featured'])): ?><span class="plan__badge"><?php echo md_e(md_str('popular', 'Popular')); ?></span><?php endif; ?>
                </div>
                <?php if (!empty($plan['price'])): ?><p class="plan__price"><?php echo md_e($plan['price']); ?></p><?php endif; ?>
                <?php if (!empty($plan['period'])): ?><p class="plan__period"><?php echo md_e($plan['period']); ?></p><?php endif; ?>
                <?php if (!empty($plan['text'])): ?><p class="plan__text"><?php echo md_e($plan['text']); ?></p><?php endif; ?>
                <?php if (!empty($plan['features']) && is_array($plan['features'])): ?>
                <ul class="plan__features">
                    <?php foreach ($plan['features'] as $feature): ?>
                    <li class="plan__feature"><?php echo md_icon('check'); ?><span><?php echo md_e($feature); ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <?php echo md_button(!empty($plan['cta']) ? $plan['cta'] : md_str('contact', 'Contact'), !empty($plan['url']) ? $plan['url'] : '', !empty($plan['featured']) ? 'primary' : 'ghost'); ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
