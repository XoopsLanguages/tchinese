<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', '無法讀取 information_schema，因此無法檢查 user_2fa 資料表');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', '無法讀取 information_schema；user_2fa 資料表未建立');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', '無法讀取 config 資料表，因此無法檢查 twofactor_mode 偏好設定');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', '無法讀取 configoption 資料表，因此無法檢查 twofactor_mode 選項');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', '無法讀取 config 資料表；twofactor_mode 偏好設定未插入');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', '插入後找不到 twofactor_mode 偏好設定列');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', '無法讀取 configoption 資料表；twofactor_mode 選項未插入');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', '無法讀取 smiles 資料表，因此無法檢查 SCEditor 表情符號');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', '無法檢查編輯器偏好設定');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', '編輯器偏好設定未插入');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', '找不到其選項所屬的 %s 偏好設定');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', '偏好設定分類 %d 已被其他分類使用；編輯器偏好設定需要該 ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', '無法取得 %s 遷移鎖；請重試升級');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', '無法釋放 %s 遷移鎖');
