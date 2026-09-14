<?php
/**
 * Two-factor management strings.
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

define('_US_2FAM_TITLE', '兩步驟驗證');
define('_US_2FAM_PASSWORD', '您目前的密碼');
define('_US_2FAM_ENABLE', '設定身分驗證器');
define('_US_2FAM_CONFIRM', '確認身分驗證器');
define('_US_2FAM_CHOOSE', '選擇您希望如何接收第二步驗證：身分驗證器應用程式，或透過電子郵件接收代碼。');
define('_US_2FAM_ENABLE_EMAIL', '使用電子郵件代碼');
define('_US_2FAM_EMAIL_HELP', '電子郵件代碼：每次登入時都會將六位數代碼傳送至 %s。安全性低於身分驗證器應用程式，因為任何能讀取您電子郵件的人都可通過此步驟。');
define('_US_2FAM_EMAIL_STEP', '我們已將六位數代碼傳送至 %s。請在下方輸入以確認。十分鐘內有效。');
define('_US_2FAM_CONFIRM_EMAIL', '確認電子郵件代碼');
define('_US_2FAM_CODE_HELP_EMAIL', '我們剛傳送給您的電子郵件中的六位數代碼。');
define('_US_2FAM_ENABLED_EMAIL', '已註冊電子郵件代碼。若要進行變更，請輸入您目前的密碼及我們以電子郵件傳送的代碼，或復原代碼。使用下方按鈕可要求取得代碼。');
define('_US_2FAM_SEND', '傳送代碼給我');
define('_US_2FAM_MANUAL', '手動設定金鑰');
define('_US_2FAM_SCAN', '身分驗證器應用程式的 QR code');
define('_US_2FAM_STEP_APP', '您需要一個身分驗證器：任何能產生以時間為基礎的一次性密碼（TOTP）的應用程式或密碼管理員皆可，無論是在手機或電腦上。若您尚未安裝，請先安裝您選擇的一款（例如 Google Authenticator、Microsoft Authenticator、Aegis 或 FreeOTP）。');
define('_US_2FAM_STEP_ADD', '在應用程式中新增一個帳戶：掃描此 QR code，或選擇手動輸入並鍵入下方顯示的設定金鑰。');
define('_US_2FAM_STEP_CODE', '應用程式現在會顯示一組每 30 秒變更一次的六位數代碼。請將目前顯示的代碼輸入下方欄位並確認。');
define('_US_2FAM_CODE_HELP', '您的身分驗證器應用程式目前顯示的六位數代碼。');
define('_US_2FAM_HTTP', '此連線使用未加密的 HTTP。您的密碼、工作階段、身分驗證器設定金鑰及復原代碼皆可能被攔截。請盡可能使用 HTTPS。');
define('_US_2FAM_CODES', '請立即儲存這些復原代碼');
define('_US_2FAM_CODES_HELP', '每組代碼僅能使用一次。這些代碼將不會再次顯示。請將其妥善保存於與此帳戶分開的安全位置。');
define('_US_2FAM_DISABLE', '停用兩步驟驗證');
define('_US_2FAM_REGENERATE', '更換復原代碼');
define('_US_2FAM_ENABLED', '已註冊身分驗證器。若要進行變更，請輸入您目前的密碼及身分驗證碼或復原代碼。');
define('_US_2FAM_DISABLED', '兩步驟驗證已停用。');
define('_US_2FAM_PAUSED', '網站已暫停兩步驟驗證的挑戰。您的驗證因子仍會保留，且已註冊帳戶仍無法使用「記住我」功能。');
define('_US_2FAM_UNAVAILABLE', '兩步驟驗證的設定或管理目前無法使用。請聯絡網站管理員。');
define('_US_2FAM_STARTAGAIN', '設定已逾期，或帳戶已變更。請輸入密碼以重新開始設定。');
define('_US_2FAM_BADPASSWORD', '您目前的密碼未被接受。');
define('_US_2FAM_RESET', '重設此使用者的兩步驟驗證');
define('_US_2FAM_STATUS_NONE', '未註冊');
define('_US_2FAM_STATUS_TOTP', '已註冊身分驗證器應用程式');
define('_US_2FAM_STATUS_EMAIL', '已註冊電子郵件代碼');
define('_US_2FAM_STATUS_UNAVAILABLE', '狀態無法取得');
define('_US_2FAM_RESET_HELP', '這將停用該使用者的第二驗證因子（無論其註冊的是哪種方式），並撤銷其復原代碼及「記住我」Cookie。已登入的現有工作階段仍會維持有效。請輸入您自己的管理員密碼以確認。');
define('_US_2FAM_RESET_DONE', '該使用者的兩步驟驗證已重設。');
define('_US_2FAM_BACK', '返回帳戶');
define('_US_2FAM_DONE', '兩步驟驗證已啟用。');
define('_US_2FAM_REPLACED', '先前的復原代碼已被撤銷。');
define('_US_2FAM_NOTICE_SUBJECT', '%s：兩步驟驗證已變更');
define('_US_2FAM_NOTICE_BODY', '您在 %s 的帳戶的兩步驟驗證或復原代碼已從 %s 變更。若非您本人操作，請聯絡網站管理員。');
define('_US_2FAM_RESET_SUBJECT', '%s：管理員已重設您的兩步驟驗證');
define('_US_2FAM_RESET_BODY', '管理員已在 %s 從 %s 停用您的第二驗證因子並撤銷其復原代碼。已登入的現有工作階段仍會維持有效。請登入並重新設定兩步驟驗證。若此非您所預期，請聯絡網站管理員。');
