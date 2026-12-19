<?php
/**
 * SCEditor (BBCode) Editor for XOOPS
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              XOOPS Development Team
 * @since               2.7.3
 * @package             xoopseditor
 */
/*
 * Associated with editor_registry.php
 */
define('_XOOPS_EDITOR_SCEDITOR', 'SCEditor (BBCode)');

/*
 * Toolbar command labels and prompts, published to the browser as
 * window.xoopsSCEditorLang by sceditor.php and consumed by js/xoops-bbcode.js
 * (which falls back to English when a key is missing).
 */
define('_XOOPS_EDITOR_SCEDITOR_STRIKE', '刪除線');
define('_XOOPS_EDITOR_SCEDITOR_LEFT', '靠左對齊');
define('_XOOPS_EDITOR_SCEDITOR_CENTER', '置中對齊');
define('_XOOPS_EDITOR_SCEDITOR_RIGHT', '靠右對齊');
define('_XOOPS_EDITOR_SCEDITOR_SIZE', '字型大小');
define('_XOOPS_EDITOR_SCEDITOR_SIZE_PROMPT', '大小 (%s):');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL', '電子郵件');
define('_XOOPS_EDITOR_SCEDITOR_EMAIL_PROMPT', '電子郵件地址:');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL', '網站網址');
define('_XOOPS_EDITOR_SCEDITOR_SITEURL_PROMPT', '網站相對路徑:');
define('_XOOPS_EDITOR_SCEDITOR_QUOTE', '引用');
define('_XOOPS_EDITOR_SCEDITOR_CODE', '程式碼');
define('_XOOPS_EDITOR_SCEDITOR_LIST', '項目符號清單');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE', '圖片');
define('_XOOPS_EDITOR_SCEDITOR_IMAGE_PROMPT', '圖片網址:');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE', 'YouTube');
define('_XOOPS_EDITOR_SCEDITOR_YOUTUBE_PROMPT', 'YouTube網址或影片ID:');
define('_XOOPS_EDITOR_SCEDITOR_WIDTH_PROMPT', '寬度:');
define('_XOOPS_EDITOR_SCEDITOR_HEIGHT_PROMPT', '高度:');
define('_XOOPS_EDITOR_SCEDITOR_WIKI', 'Wiki連結');
define('_XOOPS_EDITOR_SCEDITOR_WIKI_PROMPT', 'Wiki頁面:');

// ---- scaffolded for [tchinese] from english/htdocs/class/xoopseditor/sceditor/language/english.php ----
define('_XOOPS_EDITOR_SCEDITOR_MP3', 'MP3 音訊');
define('_XOOPS_EDITOR_SCEDITOR_MP3_PROMPT', 'MP3 網址 (https://.../file.mp3)：');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_FAILED', '無法上傳圖片：');
define('_XOOPS_EDITOR_SCEDITOR_UPLOAD_TOOBIG', '圖片超出此圖片分類允許的大小。');
