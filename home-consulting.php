<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Meridian - "consulting" home page layout.
 */
include __DIR__ . '/header.inc.php';
md_render_sections(md_home_variant('consulting'));
include __DIR__ . '/footer.inc.php';
