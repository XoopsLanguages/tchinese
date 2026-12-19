<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', '選單管理');
define('_AM_SYSTEM_MENUS_NAV_BACK', '返回選單列表');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', '分類檢視');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>提示：</strong><ul><li>使用語言常數（例如 MENUS_HOME）作為標題，以便翻譯。</li><li>在您的語言資料夾中建立自訂的 menus.php，可覆寫常數的值。</li><li>拖曳項目即可重新排序。最多支援 3 層巢狀結構。</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', '啟用狀態');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', '已啟用');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', '已停用');
define('_AM_SYSTEM_MENUS_SAVED', '儲存成功');
define('_AM_SYSTEM_MENUS_DELETED', '刪除成功');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', '排序已儲存');
define('_AM_SYSTEM_MENUS_LISTCAT', '分類列表');
define('_AM_SYSTEM_MENUS_LISTITEM', '項目列表');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', '新增分類');
define('_AM_SYSTEM_MENUS_EDITCAT', '編輯分類');
define('_AM_SYSTEM_MENUS_DELCAT', '刪除分類');
define('_AM_SYSTEM_MENUS_CATTITLE', '分類標題');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', '此處可使用語言常數名稱（例如 MENUS_HOME），讓標籤可被翻譯。');
define('_AM_SYSTEM_MENUS_CATPREFIX', '前綴 (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', '顯示在分類標題之前的選用標記，例如 Font Awesome 圖示。');
define('_AM_SYSTEM_MENUS_CATSUFFIX', '後綴 (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', '顯示在分類標題之後的選用標記。');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', '分類本身的連結，例如「index.php」或絕對 URL。');
define('_AM_SYSTEM_MENUS_CATTARGET', '連結開啟方式');
define('_AM_SYSTEM_MENUS_CATPOSITION', '位置');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', '確定要刪除分類「%s」及其所有項目嗎？');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', '新增項目');
define('_AM_SYSTEM_MENUS_EDITITEM', '編輯項目');
define('_AM_SYSTEM_MENUS_DELITEM', '刪除項目');
define('_AM_SYSTEM_MENUS_ITEMTITLE', '項目標題');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', '此處可使用語言常數名稱，讓標籤可被翻譯。');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', '前綴 (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', '顯示在項目標題之前的選用標記，例如 Font Awesome 圖示。');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', '後綴 (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', '顯示在項目標題之後的選用標記。支援 <{xoInboxCount}> 預留位置。');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', '連結開啟方式');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', '位置');
define('_AM_SYSTEM_MENUS_ITEMPARENT', '上層項目');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', '分類');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', '確定要刪除項目「%s」及其子項目嗎？');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', '同一視窗');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', '新視窗');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', '可檢視此分類的群組');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', '使用者必須先具有分類的存取權限，其下的項目才會顯示。');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', '可檢視此項目的群組');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', '項目權限會在檢查上層分類權限之後再檢查。');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', '選單變更已儲存，但無法儲存群組權限。請檢查哪些群組具有存取權限。');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', '找不到分類');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', '無法刪除受保護的分類');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', '無法啟用：該分類未啟用');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', '找不到項目');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', '無法刪除受保護的項目');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', '選擇了無效的上層項目');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', '無法設定上層：這會造成循環參照');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', '超出最大巢狀深度（3 層）');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', '無法啟用：上層項目未啟用');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', '此分類中沒有子選單項目。');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', '請先啟用此項目再進行編輯');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', '請先啟用此項目再進行刪除');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
