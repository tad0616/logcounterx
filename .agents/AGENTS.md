# logcounterx 模組專屬規範

> XOOPS 通用規則（核心物件、安全性、架構鐵則、TadTools、CodeGraph 邊界）
> 由全域 Skill `xoops-core-dev` 提供，此處不重複。

---

## 1. 模組基本資訊

| 項目 | 值 |
|---|---|
| 模組名稱 | `logcounterx`（網站計數器：訪客計數與存取記錄報表） |
| 命名空間 | 無（舊式程序化模組；`class/admin.php` 為全域類別 `ModuleAdmin`） |
| 架構書 | `docs/logcounterx_architecture.md`（TadTools 重構規劃，分支 `refactor-tadtools`） |
| 管理員 Session | 無自訂 key；後台權限靠核心 cp_header（`admin/admin_header.php` 引入），前台 `index.php` 以 `$xoopsUser->isAdmin()` 分三級報表筆數 |
| 資料表 | `logcounterx_ip`, `logcounterx_count`, `logcounterx_log`, `logcounterx_cfg`, `logcounterx_hours` |

---

## 2. 檔案結構速查

```text
入口分發（無 SQL）：admin/about.php, admin/admin_footer.php, admin/admin_header.php, admin/default_conf.php, admin/genadm.php, admin/imgslct.php, admin/index.php, admin/lcx_install.php, admin/lcx_uninstall.php, admin/lcx_update.php, admin/logadm.php, admin/main.php, admin/menu.php, admin/qwords.php, admin/rebuild.php, admin/repadm.php, admin/uaos.php, index.php
業務邏輯：class/admin.php
樣板：（無）
前端 JS：（無）
語言包：language/english/admin.php, language/english/blocks.php, language/english/main.php, language/english/modinfo.php, language/tchinese_utf8/admin.php, language/tchinese_utf8/blocks.php, language/tchinese_utf8/main.php, language/tchinese_utf8/modinfo.php
```

---

## 3. 模組特有注意事項

- **設定存放**：模組設定不用 XOOPS config，存在 `logcounterx_cfg`（`cfgname`/`cfgvalue` 鍵值列；`IGNORE_HOST`、`IGNORE_REFERER` 可多列）。後台 `admin/genadm.php`、`admin/logadm.php`、`admin/repadm.php`、`admin/imgslct.php` 直接 UPDATE 此表。
- **計數寫入點**：`blocks/count_up.php`（`b_logcounterx_inc_counter`）每次前台載入寫 `logcounterx_ip`／`logcounterx_count`／`logcounterx_log`，輸入全來自 `$_SERVER`（REFERER、UA、REQUEST_URI、QUERY_STRING），另把疑似 XSS 請求寫入 `XOOPS_CACHE_PATH/logcounterx_<md5>.txt`；`admin/main.php` 讀取並可刪除該檔。
- **前台 `index.php`** 每次瀏覽都會 `queryF` 更新 `LAST_REPORT_RECID` 並補算 log 的 agent/os 欄位。
- **高風險後台入口**：`admin/logadm.php`（`RESETCOUNT`、`TIMEOFFSET` 會 DELETE `logcounterx_ip`）、`admin/rebuild.php`（GET 分頁重建，第 4 階段改 POST）。自寫表單頁的 POST token 由 `admin/admin_header.php` 的 `$lcxTokenPages` 集中驗證。
- 無 AJAX、檔案上傳、匯出入口。
