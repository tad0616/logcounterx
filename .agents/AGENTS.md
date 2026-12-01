# logcounterx 模組專屬規範

> XOOPS 通用規則（核心物件、安全性、架構鐵則、TadTools、CodeGraph 邊界）
> 由全域 Skill `xoops-core-dev` 提供，此處不重複。

---

## 1. 模組基本資訊

| 項目 | 值 |
|---|---|
| 模組名稱 | `logcounterx`（網站計數器：訪客計數與存取記錄報表） |
| 命名空間 | `XoopsModules\Logcounterx`（`preloads/autoloader.php`；入口與區塊以 `class_exists` 判斷後 require）。舊 `class/admin.php`（全域 `ModuleAdmin`）待第 4 階段移除 |
| 架構書 | `docs/logcounterx_architecture.md`（TadTools 重構規劃，分支 `refactor-tadtools`） |
| 管理員 Session | 無自訂 key；後台權限靠核心 cp_header（`admin/admin_header.php` 引入），前台 `index.php` 以 `$xoopsUser->isAdmin()` 分三級報表筆數 |
| 資料表 | `logcounterx_ip`, `logcounterx_count`, `logcounterx_log`, `logcounterx_cfg`, `logcounterx_hours` |

---

## 2. 檔案結構速查

```text
入口分發：admin/about.php, admin/admin_footer.php, admin/admin_header.php, admin/genadm.php, admin/imgslct.php, admin/index.php, admin/logadm.php, admin/main.php, admin/menu.php, admin/qwords.php, admin/rebuild.php, admin/repadm.php, admin/uaos.php, index.php；安裝／升級：include/onInstall.php、onUpdate.php、onUninstall.php
業務邏輯：class/Config.php（設定）、Counter.php（每頁計數、計數器區塊）、Log.php（記錄解析、忽略標記、攻擊紀錄檔）、Parser.php（UA／Referer 解析）、Report.php（報表）、Update.php（安裝升級）、Tools.php
樣板：（無）
前端 JS：（無）
語言包：language/english/admin.php, language/english/blocks.php, language/english/main.php, language/english/modinfo.php, language/tchinese_utf8/admin.php, language/tchinese_utf8/blocks.php, language/tchinese_utf8/main.php, language/tchinese_utf8/modinfo.php
```

---

## 3. 模組特有注意事項

- **設定存放**：模組設定不用 XOOPS config，存在 `logcounterx_cfg`（`cfgname`/`cfgvalue` 鍵值列；`IGNORE_HOST`、`IGNORE_REFERER` 可多列），一律經 `Config` 讀寫。
- **計數寫入點**：`blocks/count_up.php` → `Counter::hit()`，網站每一頁都執行，任何例外都在 `hit()` 內攔下。SQL 與 3.0 版逐句對應；修改 `Counter`、`Parser`、`Log::evaluate()` 前後要跑新舊等價比對（mock DB 錄 SQL）。攻擊紀錄檔在 `XOOPS_CACHE_PATH/logcounterx_<md5>.txt`（`Log::attackLogFile()`）。
- **前台 `index.php`** → `Report::build()`：每次瀏覽先解析新記錄、更新 `LAST_REPORT_RECID`，忽略標記只重算上次報表之後的記錄；忽略清單或 `REP_ROBOT` 變更時由後台呼叫 `Log::refreshIgnoreFlags()` 全部重算。
- **高風險後台入口**：`admin/logadm.php`（`RESETCOUNT`、`TIMEOFFSET` 會 DELETE `logcounterx_ip`）、`admin/rebuild.php`（GET 分頁重建，第 4 階段改 POST）。自寫表單頁的 POST token 由 `admin/admin_header.php` 的 `$lcxTokenPages` 集中驗證。
- 無 AJAX、檔案上傳、匯出入口。
