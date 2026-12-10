<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Meridian - narrow column for long reading.
 */
include __DIR__ . '/header.inc.php';
md_part('page-head');
?>
<section class="section section--page">
    <div class="shell shell--narrow"><?php md_part('article'); ?></div>
</section>
<?php echo md_page_cta(); ?>
<?php include __DIR__ . '/footer.inc.php';
