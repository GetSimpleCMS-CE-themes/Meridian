<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
?>
<header class="page-head">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <?php echo md_breadcrumbs(); ?>
        <?php if (!empty($eyebrow)): ?><p class="eyebrow"><?php echo md_e($eyebrow); ?></p><?php endif; ?>
        <h1 class="page-head__title"><?php echo md_e(return_page_title(false)); ?></h1>
        <?php if (!empty($lead)): ?><p class="page-head__lead"><?php echo md_e($lead); ?></p><?php endif; ?>
    </div>
</header>
