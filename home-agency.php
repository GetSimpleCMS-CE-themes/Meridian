<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Meridian - "agency" home page layout.
 */
include __DIR__ . '/header.inc.php';
md_render_sections(md_home_variant('agency'));
include __DIR__ . '/footer.inc.php';
