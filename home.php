<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Meridian - home page built from the "sections" list in config.inc.php.
 */
include __DIR__ . '/header.inc.php';
md_render_sections();
include __DIR__ . '/footer.inc.php';
