<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'GD 函式庫支援： ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD 函式庫版本： ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>已停用</span>（無法使用縮圖）');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>已啟用</span>（可使用縮圖）');
$define('_CO_MTOOLS_IMAGEINFO', '伺服器狀態');
$define('_CO_MTOOLS_MAXPOSTSIZE', '允許的最大 POST 大小（php.ini 中的 post_max_size 指令）： ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', '允許的最大上傳大小（php.ini 中的 upload_max_filesize 指令）： ');
$define('_CO_MTOOLS_MEMORYLIMIT', '記憶體限制（php.ini 中的 memory_limit 指令）： ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>下載模組中繼資料版本：</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>關閉</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>開啟</span>');
$define('_CO_MTOOLS_SERVERPATH', 'XOOPS 根目錄的伺服器路徑： ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', '伺服器上傳狀態： ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>取自 PHP ini 檔案的資訊：</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', '注意：上傳路徑*必須*包含上傳資料夾的完整伺服器路徑。');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>列印</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>建立 PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', '更新失敗 - 無法重新命名欄位 \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', '更新失敗 - 無法新增欄位');
$define('_CO_MTOOLS_UPGRADEFAILED2', '更新失敗 - 無法重新命名資料表 \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', '無法在資料庫中建立欄位：%s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', '此模組需要 XOOPS %s 以上版本（目前安裝的是 %s）');
$define('_CO_MTOOLS_ERROR_BAD_PHP', '此模組需要 PHP %s 以上版本（目前安裝的是 %s）');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', '無法從 Tag 模組移除標籤');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', '上傳資料夾已刪除');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', '無法刪除目錄 %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '無法刪除 %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', '無法載入外掛程式');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', '返回管理頁面： ');
$define('_CO_MTOOLS_' . 'OVERVIEW', '概覽');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', '免責聲明');
$define('_CO_MTOOLS_' . 'LICENSE', '授權條款');
$define('_CO_MTOOLS_' . 'SUPPORT', '支援');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', '產生測試資料');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', '記錄筆數');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', '語言');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', '亂數種子（選填）');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', '新增');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', '取代');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', '此語言沒有文字產生器');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', '產生選項無效。');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', '表單無效或已過期。請重新開啟表單。');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', '「取代」會刪除這些資料表中的所有現有資料列。');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', '這些寫入操作無法復原。');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', '確認取代');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '已產生 %d 筆資料列，亂數種子為 %d。');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', '未變更任何資料列。無法將範例上傳檔案複製到 %s。');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', '請對照匯入前的備份，檢查這些已完成寫入的檔案，必要時予以還原：%s');
$define('_CO_MTOOLS_' . 'DATASET_SET', '資料集');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', '筆');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', '匯入範例資料');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', '匯出資料表為 YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', '匯出檔案儲存在模組的公開資料夾中，應僅包含範例資料。');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', '匯出標籤（選填）');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', '刪除此資料集');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', '表單無效或已過期。請重新開啟表單。');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', '只能刪除本機匯出的資料。');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '要刪除 %s 及其專屬的上傳檔案嗎？');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '要匯入 %s 嗎？這將刪除目前模組的所有資料。MyISAM 的變更無法復原。');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', '此範例使用的模組版本為 %s。目前安裝的版本為 %s。');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', '此資料集沒有上傳檔案。所參照的檔案可能會遺失。');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', '確認');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', '資料集已移除。');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', '重試刪除');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', '匯入範例資料（將刪除目前的所有資料）');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', '確定要匯入範例資料嗎？（這將刪除目前的所有資料）');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', '範例資料匯入成功');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', '範例資料列已匯入，但無法複製以下資料夾（複製檔案需要網站管理員權限）：%s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', '匯出資料表為 YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', '資料表已成功匯出為 YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', '清除範例資料');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', '範例資料已清除');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', '確定要清除範例資料嗎？（這將刪除目前的所有資料）');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', '匯出資料庫結構為 YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', '資料庫結構已成功匯出為 YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', '錯誤：資料庫結構匯出為 YAML 失敗');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', '顯示範例按鈕？');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', '若選「是」，管理員將看得到「新增範例資料」按鈕。首次安裝時預設為「是」。');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', '隱藏匯入按鈕');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', '顯示匯入按鈕');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', '範例資料匯入失敗');

$define('_CO_MTOOLS_' . 'CONFIRM', '確認');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>依字母順序瀏覽項目</span>');
$define('_CO_MTOOLS_' . 'OTHER', '其他');
$define('_CO_MTOOLS_' . 'ALL', '全部');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', '存取權限');
$define('_CO_MTOOLS_' . 'ACTION', '操作');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', '啟用權限');
$define('_CO_MTOOLS_' . 'BADMIN', '區塊管理');
$define('_CO_MTOOLS_' . 'BLKDESC', '描述');
$define('_CO_MTOOLS_' . 'CBCENTER', '中央中間');
$define('_CO_MTOOLS_' . 'CBLEFT', '中央左側');
$define('_CO_MTOOLS_' . 'CBRIGHT', '中央右側');
$define('_CO_MTOOLS_' . 'SBLEFT', '左側');
$define('_CO_MTOOLS_' . 'SBRIGHT', '右側');
$define('_CO_MTOOLS_' . 'SIDE', '對齊位置');
$define('_CO_MTOOLS_' . 'TITLE', '標題');
$define('_CO_MTOOLS_' . 'VISIBLE', '顯示');
$define('_CO_MTOOLS_' . 'VISIBLEIN', '顯示於');
$define('_CO_MTOOLS_' . 'WEIGHT', '權重');

$define('_CO_MTOOLS_' . 'PERMISSIONS', '權限');
$define('_CO_MTOOLS_' . 'BLOCKS', '區塊管理');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', '區塊／群組管理');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', '管理');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', '新增區塊');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', '編輯區塊');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', '複製區塊');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', '管理群組');
$define('_CO_MTOOLS_' . 'BCACHETIME', '快取時間');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', '區塊管理');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', '更新成功');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', '樣板管理');
$define('_CO_MTOOLS_' . 'GENERATE', '產生');
$define('_CO_MTOOLS_' . 'FILENAME', '檔案名稱');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', '遷移');
$define('_CO_MTOOLS_' . 'FOLDER_YES', '資料夾 "%s" 存在');
$define('_CO_MTOOLS_' . 'FOLDER_NO', '資料夾 "%s" 不存在。請以 CHMOD 777 權限建立指定的資料夾。');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', '顯示開發工具按鈕？');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', '若選「是」，管理員將看得到「遷移」分頁和其他開發工具。');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', '意見回饋');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', '資料庫已遷移至目前的結構。');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', '警告！此功能僅供開發人員使用。請確認要從目前的資料庫寫入結構檔案。');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', '目前的結構檔案已寫入');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', '新版本： ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>可用</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>無法使用</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>權限應為 ( %d )，但目前為 ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', '建立資料夾');
$define('_CO_MTOOLS_' . 'SETMPERM', '設定權限');
$define('_CO_MTOOLS_' . 'DIRCREATED', '目錄已建立');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', '無法建立目錄');
$define('_CO_MTOOLS_' . 'PERMSET', '權限已設定');
$define('_CO_MTOOLS_' . 'PERMNOTSET', '無法設定權限');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', '檔案已複製');
$define('_CO_MTOOLS_FILENOTCOPIED', '無法複製檔案');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', '外部圖片設定');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', '圖片顯示寬度');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', '圖片的顯示寬度');
$define('_CO_MTOOLS_IMAGE_HEIGHT', '圖片顯示高度');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', '圖片的顯示高度');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- 外部圖片設定 ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', '圖片上傳路徑');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', '上傳圖片的路徑');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', '圖片檔案大小（位元組）');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','圖片檔案的大小上限（位元組）');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', '模組統計');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', '類別：');
$define('_CO_MTOOLS_TOTAL_ITEMS', '項目');
$define('_CO_MTOOLS_TOTAL_OFFLINE', '未發佈');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', '已發佈');
$define('_CO_MTOOLS_TOTAL_REJECTED', '已退回');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', '待審核');

$define('_CO_MTOOLS_ERROR403', '您無權檢視此頁面！');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', '長文字欄位截斷的字元數');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', '設定長文字欄位截斷時的最大字元數');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', '確定要刪除此區塊嗎？');

//Cloning
$define('_CO_MTOOLS_CLONE', '複製');
$define('_CO_MTOOLS_CLONE_DSC', '複製模組從未如此簡單！只要輸入您想要的名稱，然後按下送出按鈕即可！');
$define('_CO_MTOOLS_CLONE_TITLE', '複製 %s');
$define('_CO_MTOOLS_CLONE_NAME', '為新模組選擇名稱');
$define('_CO_MTOOLS_CLONE_NAME_DSC', '請勿使用特殊字元！<br>請勿選用現有模組的目錄名稱或資料表名稱！');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', '錯誤：模組名稱無效，請嘗試其他名稱！');
$define('_CO_MTOOLS_CLONE_EXISTS', '錯誤：此模組名稱已被使用，請嘗試其他名稱！');
$define('_CO_MTOOLS_CLONE_CONGRAT', '恭喜！%s 已成功建立！<br>您可能需要修改語言檔案。');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', '注意，無法建立新模組的標誌。請考慮手動修改 assets/images/logo_module.png！');
$define('_CO_MTOOLS_CLONE_FAIL', '很抱歉，無法建立新的複本。您可能需要暫時為 \'modules\' 資料夾設定寫入權限（CHMOD 777），然後再試一次。');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', '透過 JSON LD 產生結構化資料標記');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', '以結構化資料標記您的模組，幫助搜尋引擎更了解您網頁的內容');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', '找不到儲存庫： ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', '找不到已發行的版本： ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', '無法重新命名上傳資料夾，請手動重新命名');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS 未安裝於 /class/libraries/vendor/tecnickcom/tcpdf/ <br> 請閱讀 /docs/readme.txt 或點選「說明」分頁，瞭解如何取得！');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', '匯出失敗，未匯出任何資料：%s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', '無法匯出資料庫結構。');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', '無法儲存區塊權限，且無法還原先前的權限。請檢查區塊權限。');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', '無法儲存區塊權限；已保留先前的權限。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', '已提交的資料表：%s。已完成寫入的檔案：%s。請重試複製失敗的資料夾，或從匯入前的備份還原所列的資料和檔案。請移除新建立的檔案。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', '此模組沒有權限範例檔案；其權限維持不變。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', '已略過的無效權限資料列：%d。');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', '資料表是在未使用交易的情況下變更的，原因是 %s：一旦失敗將無法復原。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', '權限範例檔案包含多個模組的授權，因此已略過；此模組的權限維持不變。');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', '無法完整讀取參照 %s 的外部索引鍵。請檢查刪除資料列是否影響了其他資料表。');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', '權限範例檔案不包含任何有效授權，因此已略過；此模組的權限維持不變。');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', '部分區塊權限已儲存，其他則無法儲存；這些區塊保留了先前的權限。請檢查區塊權限。');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', '區塊已刪除，但無法移除其權限。請檢查區塊權限。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', '必須由網站管理員匯出所參照的檔案 %s。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', '%s 中的檔案名稱或副檔名不被允許。請在匯出前修正該參照。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', '%s 缺少檔案。請將檔案放到該位置，或刪除參照它的記錄，然後重新匯出。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', '檔案 %s 解析後位於模組上傳資料夾之外。請將它放入該資料夾內。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', '%s 的檔案或上傳資料夾是連結。請使用一般的檔案和資料夾。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', '%s 的匯出目的地不安全。請檢查範例目錄及其中的連結。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', '無法為 %s 建立匯出資料夾。請檢查目錄權限和可用空間。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '無法讀取或複製 %s。請檢查檔案權限和可用空間。');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', '%s 的總和檢查碼在匯出期間發生變更。請等待檔案更新完成後再試一次。');
