# XOOPS 模組修補追蹤

## 目前問題清單

| 編號 | 嚴重度／分類 | 位置 | 問題與依據 | 狀態 | 下一步／驗證結果 |
|---|---|---|---|---|---|
| MC-001 | 中／相容性（MySQL） | `class/Report.php` `build()` referer／referer2、`userAgents()` | `GROUP BY` 查詢的 `ORDER BY acccnt` 與 `agent`、`os` 未聚合，開啟 `ONLY_FULL_GROUP_BY` 的 MySQL 5.7+／8.0 會報 Error 1055，前台報表與 `admin/stats.php?op=browser` 整頁出錯 | 已修正且已驗證 | `af61322` 改用 `MAX()`。MariaDB 11.8 開 `ONLY_FULL_GROUP_BY` 實測：`userAgents()` 舊 SQL 報錯、新 SQL 正常；referer 新 SQL 正常。僅 SQL 層實測，頁面未渲染；MySQL 8.0 未測 |
| MC-002 | 中／升級 | `class/Update.php` `OBSOLETE_DIRS`、`removeObsoleteFiles()` | 3.0 版 `language/tchinese/help/` 子目錄未清，`rmdir` 靜默失敗，升級後殘留舊語系目錄 | 已修正但未驗證 | `af61322` 先列 `language/tchinese/help`。待從 3.0 版實際升級確認目錄已刪 |
| MC-003 | 中／功能 | `class/Tools.php` `clearBlockCache()`、`admin/header.php`、`admin/config.php` | 清區塊快取在 `xoops_cp_header()` 前呼叫，`class/template.php` 尚未載入，函式不存在而整段不作用；且早於驗證與寫入 | 已修正但未驗證 | `af61322` 先載入 `class/template.php`，改在 6 個寫入 op 完成後清。待區塊設快取時間後實測存檔即更新 |
| MC-004 | 中／輸入驗證 | `class/Config.php` `saveInts()`、`admin/config.php` `save_count`、`op_config_*.tpl` | 數值設定可存負數：`REP_ROWLIMIT*` 負值使報表 SQL `LIMIT -N` 出錯，`IP_INTERVAL` 負值每頁清空 IP 表，計數初期值超出 `int unsigned` | 已修正但未驗證 | `af61322` 後端 `max(0, …)`、表單 `min="0"`（0 保留 3.0 版「不限」語意）。待後台送出負數確認存為 0 |
| MC-005 | 低／效能 | `class/Report.php` `build()` | 沒有新記錄時每次前台瀏覽仍寫 `LAST_REPORT_RECID` 並跑忽略標記 UPDATE | 已修正但未驗證 | `cd8f96b`。待連續瀏覽前台報表確認無多餘 UPDATE |
| MC-006 | 低／介面 | `admin/rebuild.php`、`templates/op_rebuild_progress.tpl` | recid 有斷號時進度顯示 from > to | 已修正但未驗證 | `cd8f96b` 改顯示 recid 區間。待實際跑一次重建 |
| MC-007 | 低／資安硬化 | `class/Log.php` `recordAttack()` | 攻擊紀錄 TSV 欄位未去除 Tab／換行、寫檔無鎖、主機欄空白 | 已修正但未驗證 | `cd8f96b`。後台顯示原已 `escape`，非 XSS。待以含換行的請求確認紀錄只佔一列 |
| MC-008 | 低／相容性 | `language/tchinese_utf8/admin.php` | 以相對路徑引入未使用的 `admin_common.php`，依賴目前工作目錄 | 已修正但未驗證 | `cd8f96b` 移除並補 `XOOPS_ROOT_PATH` 防護。待開後台各頁確認無未定義常數 |
| MC-009 | 低／防禦縱深 | `templates/op_config_image.tpl`、`class/Counter.php` `blockData()`、`blocks/*.php`、`class/Config.php` `addIgnore()`、`admin/config.php` `save_char_style` | `$current` 未跳脫；`theme_set` 空字串誤中根目錄圖檔；區塊缺 TadTools autoloader fallback；`varchar(254)` 寫入未截斷 | 已修正但未驗證 | `cd8f96b`。待後台圖檔設定、忽略清單輸入超長字串實測 |

## 稽核紀錄

### 2026-12-01｜全模組（class、admin、blocks、include、templates、language、sql、xoops_version.php）

- 新發現：無新的資安問題。訪客可控的 referer、UA、搜尋字、路徑寫入時已 `escape` 並依欄寬截斷；前台報表在 `Report::logData()`／`refererData()` 以 `htmlspecialchars` 跳脫，連結限 http/https 且排除內網；後台樣板皆 `|escape`；寫入型 op 皆限 POST + `xoops_security_check()`；`now_op` 由程式設定，不受請求控制
- 已修正：MC-001～MC-009（`af61322`、`cd8f96b`，本次稽核前完成）
- 已驗證：MC-001（SQL 層）；PHP 8.3.36／8.4.27／8.5.12 對 31 個 PHP 檔 `-l` 全過；xlint 0 error／0 warn；verify.php A／B／C 三項皆無
- 重新開啟：無
- 未執行的驗證與原因：無 `~/.config/xoops-module-check/local.json`，未連資料庫做 `EXPLAIN`；未在瀏覽器渲染前後台頁面；Smarty 3／4／5、XOOPS 2.5.11 未實測；MySQL 8.0 未測
- 建議接手順序：MC-003 → MC-004 → MC-001（MySQL 8.0 頁面）→ MC-002（3.0 升級）→ 其餘
