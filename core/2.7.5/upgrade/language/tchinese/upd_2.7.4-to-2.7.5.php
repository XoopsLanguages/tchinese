<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '已更新 %s，使 Apache 2.4 能像 Apache 2.2 一樣拒絕對其的存取');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '無法寫入 %s。該檔案仍使用 Apache 2.2 語法，Apache 2.4 會回傳伺服器錯誤，而不是拒絕存取。請以本版本中的 xoops_data/.htaccess 取代它。');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', '無法刪除過時的資源檔案 %s。請手動刪除，或修正其目錄權限後重試。');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '無法檢查 %s。請檢查檔案和目錄權限後重試。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', '封存未使用的佈景主題 Bootstrap 檔案');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', '針對 xBootstrap5 和 xSwatch5 的選用清理。僅當您的樣板和自訂頁面不再從其佈景主題資料夾載入 Bootstrap 時才選擇此項。辨識出的原始檔案將移動到 xoops_data 下的復原資料夾中。選擇繼續則維持原樣。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', '復原資料夾：%s。若要還原已封存的檔案，請將其複製回對應的佈景主題路徑。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '無法安全封存 %s。請檢查 xoops_data 和佈景主題目錄是否可寫入，並且在同一檔案系統上支援硬連結。');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', '無法完成對 %s 的清理。手動還原之前，請檢查保留在 %s 的項目。');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', '無法從 information_schema 讀取 %1$s 的索引，因此無法檢查或新增用於刪除過期登入權杖的索引。請檢查資料庫錯誤記錄，並確認資料庫使用者對該資料表擁有權限，然後重試；即使您自行新增了索引，在能夠讀取索引之前升級也無法完成 (%2$s)。');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', '無法向 %1$s 新增用於刪除過期登入權杖的索引。請自行新增後重試：%2$s');
