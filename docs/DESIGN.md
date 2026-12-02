---
name: LogCounterX 4.0
description: XOOPS 2.7.4 訪客計數與存取記錄報表模組視覺系統
colors:
  primary: "#1f5f8b"
  secondary: "#475569"
  neutral-ink: "#1e293b"
  neutral-paper: "#ffffff"
  accent: "#0d6efd"
  robot: "#94a3b8"
typography:
  display:
    fontFamily: "inherit"
    fontSize: "1.375rem"
    fontWeight: 700
    lineHeight: 1.35
  body:
    fontFamily: "inherit"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.6
rounded:
  sm: "4px"
  md: "8px"
spacing:
  sm: "8px"
  md: "16px"
  lg: "24px"
components:
  card:
    backgroundColor: "{colors.neutral-paper}"
    borderColor: "rgba(15, 23, 42, 0.14)"
    rounded: "{rounded.md}"
    padding: "16px"
---

# LogCounterX 4.0 設計系統（DESIGN.md）

## Overview

以「校園佈告欄式統計儀表」為核心隱喻：資訊清楚、結構穩定、不喧賓奪主。

- **前台（區塊＋報表）**：採 `.lcx-*` 獨立樣式（`css/module.css`），字體與頁面底色直接繼承 XOOPS 佈景（`school2022` 等），零外部 JS 依賴，支援所有 Bootstrap 5 與 Tailwind 佈景。
- **後台管理**：使用 TadTools 內建 Bootstrap 5.3.8 ＋ FontAwesome 6 ＋ `.lcx-adm` 作用域輔助樣式（`css/admin.css`）。

## Colors

| 角色 | 變數 / 色碼 | 用途 |
|---|---|---|
| Primary (Graphic) | `--lcx-primary`（`var(--bs-primary, #1f5f8b)`） | 圓環、一般訪客進度條、SVG 面積折線與純裝飾圖示（跟隨佈景主色） |
| Ink / Text Accent | `--lcx-ink`（`#111827`）／`--lcx-text-accent`（`#0b3d6b`） | 主內文（17.7:1）、強調數據、連結與焦點外框（11.1:1，達 WCAG AAA） |
| Secondary | `--lcx-robot`（`#5b6778`） | 機器人堆疊長條與虛線折線（5.75:1） |
| Neutral Surface | `--lcx-surface`（`var(--bs-tertiary-bg, rgba(15, 23, 42, 0.04))`） | 總計主角底塊、進度條軌道與圖表背景 |
| Neutral Border | `--lcx-border`（`var(--bs-border-color, rgba(15, 23, 42, 0.12))`） | 卡片框線與清單分隔線 |
| Muted Text | `--lcx-muted`（`#374151`） | 輔助說明與圖例標籤（10.3:1，達 WCAG AAA ≥ 7:1 對比） |

- **單一主聲規則**：同一個表單區塊只使用一個主按鈕（`btn-primary`），高風險調整與刪除明確區隔。

## Typography

佈景外框已佔用 `<h1>`（站名）與 `<h2>`（區塊標題），模組內標題一律從 `<h3>` 起跳：

| 層級 | 標籤 | 字級 | 字重 | 行高 | 用途 |
|---|---|---|---|---|---|
| Headline | `<h3>` | `1.375rem` | `700` | `1.35` | 報表頁主標題、後台各頁主標題 |
| Title | `<h4>` | `1.0625rem` | `600` | `1.4` | 報表各區段卡片標題、設定分組標題 |
| Body | `<p>`, `<td>`, `<dd>` | `1rem` | `400` | `1.6` | 一般統計標籤、表單說明、連結項目 |
| Numeric | `.lcx-num` | `1rem` | `600` | `1.4` | 統計次數與百分比，強制 `font-variant-numeric: tabular-nums` |
| Label | `.lcx-label` | `0.875rem` | `500` | `1.4` | 圖例、時間軸刻度、表單輔助提示 |

## Layout

- **前台計數器區塊**：垂直單欄緊湊版面；「總計」獨立為頂部視覺主角，其餘統計列（今日／昨日／本週／本月／平均）採左右對齊 `<dl>`，底部保留低調的「完整統計報表」連結。
- **前台報表頁（四層儀表板＋Container Queries）**：淡灰底板（`--lcx-canvas`）搭配純白圓角卡片（`10px`），依 `.lcx-report` 容器寬度以 `@container` 自動切換欄數：
  1. 第 1 層：4 張純 CSS `conic-gradient` 圓環進度卡（一般訪客佔比／今日流量比／記錄空間／主力佔比）。
  2. 第 2 層：單張 `Overview` 總覽大卡（2～3 欄輕量指標格＋右上角線條 FA6 圖示）。
  3. 第 3 層：左卡「訪客環境一覽」（OS／瀏覽器品牌圖示磚＋折疊排行），右卡「近日每日流量趨勢」（4 格摘要列＋純 PHP 座標產出的 SVG 平滑面積折線圖＋折疊明細表）。
  4. 第 4 層：24 小時垂直柱狀圖與其餘詳細報表卡片（依權限自動顯隱、無重複項目）。
- **後台管理**：首頁頂部採單條精簡狀態列（不用同尺寸三連 KPI 卡），功能入口採多欄平層卡片；設定頁拆為獨立單層 `.card`，不使用 `<th>` 承載深底說明文字。

## Elevation & Depth

- 全模組採**扁平＋細邊框分層**：使用 `1px solid var(--lcx-border)` 搭配微弱背景色差區分層級，不使用大面積投影或玻璃擬態。

## Shapes

- 卡片與區塊容器圓角 `8px`（`--lcx-radius`）；進度條軌道、柱狀圖柱體、膠囊連結與預覽框圓角 `4px`（`--lcx-radius-sm`）。

## Components

- **純 CSS 圓環進度卡（`.lcx-ring`）**：以 `conic-gradient(var(--lcx-primary) ...)` 繪製 96×96px 圓環與等寬百分比，零 JS。
- **純 SVG 平滑面積折線圖（`.lcx-svg-chart`）**：PHP 端計算安全邊界與水平切線三次貝茲曲線，於頁面內嵌 `<svg role="img">` 與原生 `<details>` 明細表。
- **純 CSS 進度條（`.lcx-bar-track`）**：高 `8px` 圓角軌道，內嵌一般訪客（Primary）與機器人（Robot）雙段色條，附 `role="progressbar"` 與 `aria-valuenow`。
- **24 小時純 CSS 柱狀圖（`.lcx-hours-grid`）**：固定 24 欄底部對齊堆疊柱，下方以原生 `<details>` 收合完整數據表。
- **計數器圖檔深淺底預覽**：以純 CSS checkbox 切換深色（`#1e293b`）／淺色（`#f8fafc`）預覽底，便於檢查透明 GIF 數字圖檔。

## Do's and Don'ts

- **Don't**：禁止巢狀卡片（卡片內不包卡片）。
- **Don't**：禁止同尺寸三連 KPI 大卡片（改用單條緊湊狀態列）。
- **Don't**：禁止單側裝飾粗色條、標題上方小標籤／徽章、圖示方塊疊在標題上方。
- **Don't**：禁止紫藍漸層、放射光暈、暖米色預設、彩底灰字、呼吸燈或 hover 位移抖動。
- **Don't**：後台禁止在 `<th>` 內使用 `.text-muted`（受 `xoops_adm5.css` 深灰底白字影響），`<a class="btn">` 禁止使用 `btn-outline-*`。
- **Do**：模組標題從 `<h3>` 起跳，互動目標高度達 `44px`（或搭配足夠點擊內距），前台文字與背景對比度達 WCAG 2.2 AAA（≥ 7:1），鍵盤焦點維持 `3px` 高對比外框（`outline-offset: 2px`），資料表皆具備 `scope="col"`／`scope="row"`。
- **Do**：長網址與 User-Agent 強制允許斷行（`overflow-wrap: anywhere` / `text-break`），禁止使用 `nowrap` 撐爆手機版面。
