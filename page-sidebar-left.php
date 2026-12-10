<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Meridian - article with a sidebar on the left.
 */
include __DIR__ . '/header.inc.php';
md_part('page-head');
?>
<section class="section section--page">
    <div class="<?php echo md_e(md_container_class()); ?>">
        <div class="with-side with-side--left">
            <div class="with-side__main"><?php md_part('article'); ?></div>
            <div class="with-side__side"><?php md_part('sidebar'); ?></div>
        </div>
    </div>
</section>
<?php echo md_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php';
