# `logcounterx` 模組重構規劃架構書
> 依《XOOPS 模組開發規範（dinfo / TadTools 模式）》將舊式程序化模組改寫為 namespace + 靜態方法架構。
> 分支：`refactor-tadtools`（基準 commit `df7d842`：安全修補）。

## 1. 專案基本資訊
| 欄位 | 設定值 |
|------|--------|
| **模組名稱** | `logcounterx`（網站計數器：訪客計數、存取記錄報表） |
| **版本** | 3.0 → **4.0.0** |
| **XOOPS 版本** | 2.7.4（相容 2.5.11，`min_xoops` = 2.5.11） |
| **PHP 版本** | 8.3 為下限，需通過 8.3 / 8.4 / 8.5 |
| **Smarty** | 樣板相容 Smarty 3 / 4 / 5 |
| **MySQL** | 沿用現有結構，Engine `MyISAM` |
| **核心依賴** | `tadtools`（`Utility`、`SweetAlert2`、`FormValidator`） |
| **命名空間** | `XoopsModules\Logcounterx\`（`preloads/autoloader.php` PSR-4） |
| **對外釋出** | 是：介面文字一律用語系常數（`english`、`tchinese_utf8`） |

---

## 2. 資料庫設計（已確認：結構不動）
現有計數資料直接沿用，升級**不搬資料、不改欄位、不加索引**。

| 資料表 | 用途 | 主鍵 / 特殊列 |
|--------|------|---------------|
| `logcounterx_count` | 每日計數 | `ymd`；`1111-11-11` 列存「總計」 |
| `logcounterx_hours` | 24 小時累計 | `hour`（`00`～`23`，安裝時預建） |
| `logcounterx_ip` | 重複造訪判斷（`IP_INTERVAL` 秒內不重算） | `accip` |
| `logcounterx_log` | 存取記錄（Referer、UA、路徑、帳號） | `recid`；`agent`/`os`/`qword` 等為延後解析欄位 |
| `logcounterx_cfg` | 模組設定（鍵值列） | `recid`；`IGNORE_HOST`、`IGNORE_REFERER` 可多列 |

**設定鍵**（`logcounterx_cfg.cfgname`，不改為 XOOPS config，避免搬資料）：
- 區塊顯示：`SHOW_DAY`、`SHOW_YESTERDAY`、`SHOW_WEEK`、`SHOW_MONTH`、`SHOW_AVE`、`USE_IMGORCHR`、`USE_CHR_STYLE`、`IMG_DIR`
- 記錄：`IP_INTERVAL`、`LOG_LIMIT`、`TIME_OFFSET`、`USE_GET_HOST`、`NO_ROBOT_COUNT`、`NO_HOST_COUNT`、`USER_COOKIE`、`IGNORE_HOST`*、`IGNORE_REFERER`*
- 報表權限（0 訪客／1 會員／2 管理員／3 不顯示）：`REP_R2`、`REP_QW`、`REP_OS`、`REP_BR`、`REP_RC`、`REP_DR`、`REP_WD`、`REP_TM`、`REP_HN`、`REP_UN`、`REP_RF`、`REP_PI`、`REP_LINK`、`REP_ROBOT`
- 報表筆數：`REP_ROWLIMIT`、`REP_ROWLIMIT_USR`、`REP_ROWLIMIT_ADM`、`MAX_WIDTH`
- 內部：`LAST_REPORT_RECID`、`COUNT_BLOCK_SETUP`

> 既有 bug 一併修：`repadm.php` 寫入 `REP_ROWLIMIT_USER`，但讀取用 `REP_ROWLIMIT_USR`，導致會員筆數設定從未生效。統一用 `REP_ROWLIMIT_USR`。

---

## 3. 目錄結構（改寫後）
```text
modules/logcounterx/
├── xoops_version.php          # 版本 4.0.0；樣板改 .tpl；tables / blocks / 選單宣告
├── header.php                 # require mainfile.php + autoloader
├── footer.php                 # 引入 XOOPS footer
├── index.php                  # 前台入口：訪客報表（只有一個功能，不設 op）
├── admin/
│   ├── header.php / footer.php# cp_header + TadTools 後台樣式
│   ├── index.php              # 後台首頁：功能說明 + 攻擊紀錄（op：list / delete_attack_log）
│   ├── config.php             # 設定（op：general / log / report / image 及各自 save_*）
│   ├── stats.php              # 統計（op：browser / qwords）
│   ├── rebuild.php            # 重新解析記錄（POST 啟動，分批續跑）
│   ├── about.php              # 模組資訊
│   └── menu.php               # 後台選單（XOOPS 系統選單）
├── class/                     # namespace XoopsModules\Logcounterx，全 public static
│   ├── Tools.php              # filter 規則、通用輔助
│   ├── Config.php             # logcounterx_cfg 讀寫、預設值、忽略清單
│   ├── Counter.php            # 每頁計數（原 count_up.php 主體）、計數區塊資料
│   ├── Parser.php             # UA→瀏覽器/OS、Referer→搜尋字、主機縮寫（原 functions.php + query_word.php）
│   ├── Log.php                # 記錄延後解析（原 lcx_LogEval）、記錄清理、攻擊紀錄檔
│   ├── Report.php             # 前台報表各段查詢
│   └── Update.php             # 安裝 / 升級 / 移除邏輯
├── preloads/
│   ├── autoloader.php         # PSR-4
│   └── core.php               # 核心預載（必要時）
├── include/
│   ├── onInstall.php          # 轉呼 Update::install()
│   ├── onUpdate.php           # 轉呼 Update::update()
│   └── onUninstall.php        # 轉呼 Update::uninstall()（目前無事可做時可不建）
├── blocks/
│   ├── display.php            # 計數器區塊：b_logcounterx_show_counter → Counter::blockData()
│   └── count_up.php           # 計數觸發區塊：b_logcounterx_inc_counter → Counter::hit()
├── templates/
│   ├── logcounterx_index.tpl         # 前台報表
│   ├── logcounterx_admin.tpl         # 後台各 op 共用外框
│   └── blocks/logcounterx_block_display.tpl
├── images/                    # 數字圖檔（沿用）
├── language/english, language/tchinese_utf8/
└── sql/mysql.sql              # 結構不動
```

**將刪除**（第 2 階段，每檔先 grep 確認無引用）：
`admin/myblocksadmin.php`、`myblocksadmin2.php`、`myblockform.php`、`mygroupperm.php`、`mygrouppermform.php`、`lcxblocksadmin.php`、`admin.php`、`setup_count_block.php`、`code_test.php`、`db_check.php`、`admin_header.php`、`admin_footer.php`、`default_conf.php`（併入 `Config`）、`lcx_install.php`／`lcx_update.php`／`lcx_uninstall.php`（併入 `Update`）、`genadm.php`／`logadm.php`／`repadm.php`／`imgslct.php`（併入 `config.php`）、`uaos.php`／`qwords.php`（併入 `stats.php`）、`main.php`（併入 `index.php`）；`include/blocksadmin.inc.php`、`gtickets.php`、`onupdate.inc.php`、`updateblock.inc.php`（XOOPS 2.1 以前用）、`functions.php`、`query_word.php`（併入 `Parser`）；`class/admin.php`（舊 `ModuleAdmin`，改用核心 `Xmf\Module\Admin`）。

---

## 4. 請求生命週期
```text
[前台 index.php]
  header.php → $op = Request::getString('op') → switch ($op) { default: Report::show($usrLevel) } → footer.php
[後台 admin/config.php]
  admin/header.php → $op = Request::getString('op')
  → switch ($op)
       case 'save_*': POST + Utility::xoops_security_check() → Config::save*() → header('location') + exit
       default:       Config::form*() → $xoopsTpl->assign() → break
  → admin/footer.php
[每頁 blocks/count_up.php]
  b_logcounterx_inc_counter() → Counter::hit() → return ''（不輸出任何內容）
```

---

## 5. 功能劃分

### 5.1 計數觸發（`blocks/count_up.php` → `Counter::hit()`）⚠ 每頁執行
- 行為與現行完全相同：攻擊紀錄 → 站內跳轉略過 → IP 間隔判斷 → 忽略主機 → 機器人判斷 → 更新 `count` / `hours` / `ip` → 寫 `log` → 超量清理。
- 函式名稱 `b_logcounterx_inc_counter` 與檔名不變，升級後既有區塊設定（顯示於所有頁面）不受影響。
- 任何例外都在 `hit()` 內攔下，不得讓整站白畫面。
- 改寫後以「同一組 `$_SERVER` 輸入，新舊版寫入的資料列相同」為驗收依據。

### 5.2 計數器區塊（`blocks/display.php` → `Counter::blockData()`）
- 今日、昨日、本週、本月、總計、日平均；數字圖片或文字樣式。

### 5.3 前台報表（`index.php` → `Report`）
- 依目前使用者層級（訪客／會員／管理員）與 `REP_*` 決定顯示哪些段落與筆數。
- 進報表前先呼叫 `Log::evaluatePending()` 解析尚未解析的記錄（保留現行行為）。
- `igflag` 全表重算改為：只在後台改忽略清單／機器人設定時執行（`Config` 存檔後呼叫 `Log::refreshIgnoreFlags()`），前台不再每次瀏覽都全表 `UPDATE`。
- 外部連結一律跳脫（已於基準修正）。

### 5.4 後台
| 入口 | op | Class |
|------|----|-------|
| `admin/index.php` | `list`（預設）、`delete_attack_log` | `Log::attackLog()`、`Log::deleteAttackLog()` |
| `admin/config.php` | `general` / `save_general` | `Config` |
| | `log` / `save_count`、`save_time_offset`、`save_robot`、`add_ignore_host`、`del_ignore_host`、`add_ignore_referer`、`del_ignore_referer`、`save_log` | `Config`、`Log::refreshIgnoreFlags()` |
| | `report` / `save_report` | `Config` |
| | `image` / `save_image_mode`、`save_image_dir`、`save_char_style` | `Config`（圖檔目錄限 `images/` 下含 0～9.gif 的子目錄） |
| `admin/stats.php` | `browser`、`qwords` | `Report::userAgents()`、`Report::queryWords()` |
| `admin/rebuild.php` | `start`（POST）、`step`（分批續跑，每批 POST + 新 token） | `Log::range()`、`Log::resetParsed()`、`Log::rebuildStep()` |

- 所有 `save_*` / `add_*` / `del_*` / `delete_*`：限 POST + `Utility::xoops_security_check()`；表單用 `Utility::token_form()`；刪除確認用 `SweetAlert2` POST 模式。
- `rebuild` 由 GET 改為 POST 啟動；續跑頁帶 token。

### 5.5 安裝 / 升級（`Update`）
- `install()`：建總計列、24 小時列、預設設定；設定計數觸發區塊顯示於所有頁面（現行 `lcx_install.php` 行為）。
- `update()`：
  1. 補齊缺少的設定鍵（不覆蓋既有值）。（3.0 版寫入 `REP_ROWLIMIT_USER` 的 `UPDATE` 從未命中任何列，無舊資料需轉換。）
  2. 刪除舊樣板紀錄（`report.html`、`logcounterx_adm_main.html`、`lcx_block_display.html`，各樣板組）：XOOPS 更新模組時不會刪除已不列在 `xoops_version.php` 的模組樣板。舊編譯檔不會再被載入，不另清。
  3. 刪除已移除的舊檔（第 2 階段刪掉的檔案若仍留在站上，避免被直接存取）。
  4. 保留 2.3／2.6 版的歷史遷移判斷，但 `$prev_version` 先正規化（2.7.4 可能傳入 `3.0.0-Stable` 字串）。
- 所有 `queryF` 檢查回傳值；例外在 callback 內攔下並 `$module->setErrors()`、`return false`。

---

## 6. 開發鐵則
1. `class/` 一律 `namespace XoopsModules\Logcounterx;`、`public static`。
2. 入口用 `Xmf\Request`；寫入值經 `Tools::filter()` 或 `(int)` / `$xoopsDB->escape()`。
3. 寫入型 op：POST + `Utility::xoops_security_check()`，結尾 `header('location: …'); exit;`；顯示型 op 結尾 `break`。
4. Class 不 `echo`，只 `$xoopsTpl->assign()`；入口檔不寫 SQL。
5. 介面文字一律語系常數；沿用既有 `_LCX_*` 常數名，新增常數同前綴。
6. 每個查詢檢查回傳值；`fetchRow` 迴圈改 `while ($row = $xoopsDB->fetchRow($res))`，避免 PHP 8.5 `list()` 警告（不可寫 `false !==`：2.5.11 讀完回傳 `null`，會無窮迴圈）。
7. `blocks/count_up.php` 的改動須附新舊行為對照驗證，任何錯誤不得中斷頁面。

---

## 7. Roadmap（每階段一個 commit）
| 階段 | 內容 | 驗收 |
|------|------|------|
| 0 準備 | 基準數字：xlint **249 errors / 132 warnings**、verify.php A/B/C = 0；測試站確認舊版可安裝運作 | 數字已記錄；測試站待開站 |
| 1 架構書 | 本文件 | 使用者確認 |
| 2 刪除過時檔 | 第 3 節「將刪除」中與新架構無關的檔（區塊管理、GTicket、測試頁、2.1 前相容檔） | verify.php A = 0 |
| 3 Class 層 | `Tools`、`Config`、`Parser`、`Log`、`Counter`、`Report`、`Update`；`preloads/autoloader.php` | verify.php A/B/C = 0 |
| 4 入口瘦身 | `index.php`、`admin/*.php` 改 `switch($op)`；合併後台頁；token | xlint `ENTRY-SQL`、`RAW-SUPERGLOBAL`、`NO-TOKEN` = 0 |
| 5 樣板與區塊 | `.tpl`、Smarty 5 相容、`xoops_version.php` 版本改 `4.0.0`、onUpdate 清舊樣板 | xlint 0 error |
| 6 實測與稽核 | 測試站「從 3.0 升級」：計數連續累加、報表與後台各頁正常；跑 `xoops-module-check` | PHP error log 無新錯誤 |

### 待使用者確認
1. **後台合併**：原 8 頁合併為 `index` / `config` / `stats` / `rebuild` 四個入口（選單項目數不變，連結改為 `config.php?op=…`）。
2. **刪除 `language/tchinese/`**（Big5 編碼，2.7.4 已不用），只保留 `english`、`tchinese_utf8`。
3. **移除 `setup_count_block.php`**：其功能（把計數觸發區塊設為所有頁面顯示）已在安裝時執行，升級時不再重做。
4. **前台不再每次瀏覽重算 `igflag`**（5.3），屬行為調整：忽略清單變更後才重算，報表結果相同。
