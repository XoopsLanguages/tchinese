<?php
/**
 * Second-factor challenge strings.
 *
 * A file of their own, apart from user.php: xoops_loadLanguage() falls back
 * to English for a missing file but never fills gaps in a present one, so
 * a language pack that predates the challenge renders it in English rather
 * than failing on an undefined constant.
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package             core
 * @since               2.7.4
 */

// XOOPS 2.7.4: two-factor challenge
define('_US_2FA_TITLE', '第二步');
define('_US_2FA_PROMPT', '請輸入身分驗證器應用程式中的代碼');
define('_US_2FA_CODE', '身分驗證碼');
define('_US_2FA_PROMPT_EMAIL', '我們已將六位數代碼傳送至 %s，請在下方輸入。');
define('_US_2FA_CODE_EMAIL', '來自您電子郵件的代碼');
define('_US_2FA_SEND', '傳送新代碼');
define('_US_2FA_SENT', '新代碼已傳送至 %s，十分鐘內有效。');
define('_US_2FA_SEND_WAIT', '一分鐘內已傳送過代碼。請先檢查收件匣及垃圾郵件資料夾，再要求新的代碼。');
define('_US_2FA_SEND_FAILED', '目前無法傳送代碼。請稍後再試，或使用復原代碼。');
define('_US_2FA_EMAIL_SUBJECT', '%s：您的登入代碼');
define('_US_2FA_EMAIL_BODY', '您用於 %s 的登入代碼是：

%s

此代碼 %d 分鐘內有效，且僅可使用一次。若非您本人要求，請忽略此訊息，並考慮變更密碼。');
define('_US_2FA_RECOVERY', '改用復原代碼');
define('_US_2FA_RECOVERY_HINT', '每組復原代碼僅能使用一次。使用後將寄送一封電子郵件給您。');
define('_US_2FA_SUBMIT', '繼續');
define('_US_2FA_STARTAGAIN', '此次登入已逾期或已中斷，請重新開始。');
define('_US_2FA_BACKTOLOGIN', '返回登入表單');
define('_US_2FA_BADCODE', '該代碼未被接受。');
define('_US_2FA_LOCKED', '嘗試次數過多。第二步已鎖定十五分鐘；復原代碼仍可使用。');
define('_US_2FA_UNAVAILABLE', '第二步目前無法使用。復原代碼仍可使用，或請聯絡網站管理員。');
define('_US_2FA_REQUIRED', '此帳戶已啟用兩步驟驗證，請透過網站的登入頁面登入。');
define('_US_2FA_HTTP_LOGIN', '由於您的密碼將以未加密方式傳送，此彈出視窗無法透過 HTTP 完成兩步驟登入。請改用網站登入，或請管理員為網站啟用 HTTPS。');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s：第二步已鎖定');
define('_US_2FA_LOCKED_MAIL_BODY', '您在 %s 的帳戶從 %s 收到五次錯誤的第二步代碼。第二步已鎖定十五分鐘。若非您本人操作，請變更密碼。');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s：已使用復原代碼');
define('_US_2FA_RECOVERY_MAIL_BODY', '有人從 %s 使用復原代碼登入了您在 %s 的帳戶。該代碼已失效。若非您本人操作，請變更密碼並重設您的復原代碼。');
