<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Meridian - full width page for tables, maps and grids.
 */
include __DIR__ . '/header.inc.php';
md_part('page-head');
?>
<section class="section section--page">
    <div class="shell shell--wide"><?php md_part('article'); ?></div>
</section>
<?php echo md_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php';
