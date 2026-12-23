<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5 就緒檢查');
define('_XOOPS_SMARTY5_BADTOKEN', '安全權杖不符 — 要求已被忽略。請重新掃描後再試。');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', '未掃描任何範本 — 目錄或副檔名無效。未記錄任何內容；請修正後重新掃描。');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5 就緒檢查 — 掃描結果');
define('_XOOPS_SMARTY5_SCANNER_RULE', '規則');
define('_XOOPS_SMARTY5_SCANNER_TIER', '等級');
define('_XOOPS_SMARTY5_SCANNER_MATCH', '符合項目');
define('_XOOPS_SMARTY5_SCANNER_FILE', '檔案');
define('_XOOPS_SMARTY5_SCANNER_FIXED', '修復數量');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', '無法寫入 — 請修正檔案權限以便自動修復。');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', '向前相容 — 可自動修復（在 Smarty 4 與 5 上皆有效）。');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 阻礙項目 — 無法編譯。請將 PHP 邏輯移到模組控制器中並以 assign() 傳遞結果，或註冊一個外掛。');
define('_XOOPS_SMARTY5_NOTE_WARN', '可能是字面標記（例如行內 JS/ASP）— 請檢查；不會自動修復。');
define('_XOOPS_SMARTY5_NOTE_MANUAL', '升級到 Smarty 5 之前需要手動處理 — 不會自動修復。');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Smarty 5 就緒檢查摘要');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', '已檢查的檔案');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 阻礙項目（必須修復）');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', '向前相容（可自動修復）');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', '需手動處理（為 Smarty 5 預先規劃）');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5 就緒檢查 — 已套用的修復');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', '備份');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', '重新掃描選項');
define('_XOOPS_SMARTY5_SCANNER_RUN', '執行掃描');
define('_XOOPS_SMARTY5_SCANNER_END', '結束掃描 / 繼續');
define('_XOOPS_SMARTY5_SCAN_MODE', '掃描模式');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4（3→4 先決條件）');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5 就緒');
define('_XOOPS_SMARTY5_MODE_BOTH', '兩者皆檢查（建議）');
define('_XOOPS_SMARTY5_FIX_BUTTON', '勾選「是」並按下「執行掃描」，即可套用向前相容的自動修復（區塊繼承與 date_format）。使用者自訂的範本會先備份為 *.preflight-bak。');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', '繼續升級之前，請先執行 Smarty 5 就緒掃描。');
define('_XOOPS_SMARTY5_GATE_BLOCKED', '範本中含有與 Smarty 4 不相容且無法呈現的標籤，因此無法開始升級。');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', '以下範本包含在 Smarty 4 中已被移除的 &lt;{php}&gt; / &lt;{include_php}&gt; 標籤：');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', '請將 PHP 邏輯移到模組控制器中，並以 assign() 把結果傳給範本，或註冊一個 Smarty 外掛。然後重新掃描。');
define('_XOOPS_SMARTY5_GATE_RESCAN', '重新掃描');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', '我了解上方列出的範本含有與 Smarty 4 不相容且無法呈現的標籤，但我仍選擇繼續。');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', '忽略阻礙項目並繼續');
define('_XOOPS_SMARTY5_GATE_PROCEED', '未發現阻礙項目 — 您可以繼續升級。');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>為 Smarty 5 準備您的範本</h3>

<p>XOOPS 2.7.x 執行於 <strong>Smarty 4</strong> 之上。此就緒掃描讓您的網站今天繼續在 Smarty 4 上正常運作，同時為未來的 Smarty 5 引擎做好準備，日後不會再有意外：</p>
<ul>
<li><strong>阻礙項目</strong>（<code>&lt;{php}&gt;</code>、<code>&lt;{include_php}&gt;</code>）以紅色回報 — 必須先移除，才能開始升級。</li>
<li><strong>向前相容</strong>項目（區塊繼承、<code>date_format</code>）可依需求自動修復 — 先備份，在 Smarty 4 上輸出完全相同。</li>
<li><strong>需手動處理</strong>的項目（<code>{insert}</code>、<code>{make_nocache}</code>、地區設定日期格式、原生修飾器）只做回報，供您規劃 — 絕不會被悄悄改寫。</li>
</ul>
EOT,
);
