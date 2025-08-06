# 大力簡訊 簡訊發送平台（管理後台）

![專案封面圖](https://www.sms-dz1952888.com/img/share.jpg)

> 此專案是一個形象網站+簡訊發送平台的管理後台，提供形象網站內容編輯、網站會員管理、會員點數管理與簡訊紀錄查詢。

- [前台網站連結](https://www.sms-dz1952888.com/)
- [後台網站連結](https://www.sms-dz1952888.com/dazi_admin/)

## 開發環境

- 開發環境 Node.js 版本：`16.17.0`
- 開發環境 Vue CLI 版本：`5.0.8`

### 安裝套件

```bash
npm install
```

### 套件版本

- vuetify - `2.4.0`
- froala-editor - `3.2.1` (License 問題需自行處理)

### 環境變數設定

本地開發時使用 `.env.dev`
正式環境時使用 `.env.prod`

## 環境變數說明

```env
VUE_APP_IMAGE_URL= # 圖片網址前綴
VUE_APP_BASE_API= # 後端API網址
```

### 運行專案

```bash
npm run serve
```

在瀏覽器網址列輸入以下即可看到畫面

```bash
http://localhost:8080/dazi_admin/
```

### 建置專案

```bash
npm run build
```

完成建置的檔案會放在專案資料夾中的`dist`資料夾

## 資料夾說明

- views - 畫面放置處
- components - 組件放置處
- store - 狀態儲存套件放置處
- router - 路由套件放置處
- common - 通用函式放置處
- api - API 連結檔案放置處
- assets - 靜態資源放置處

## 頁面對應檔案說明

### 形象網站相關

- `src/views/Carousel` - 首頁輪播圖管理
- `src/views/CompanyInfo` - 關於我們/公司資訊管理
- `src/views/News` - 最新消息管理
- `src/views/NewsCreate` - 新增最新消息文章
- `src/views/NewsEdit` - 編輯最新消息文章

### 會員相關

- `src/views/Members` - 會員管理
- `src/views/CycleProgram` - 週期性發送簡訊管理
- `src/views/MessageHistory` - 會員訊息發送紀錄查詢
- `src/views/DirectoryGroup` - 會員通訊錄群組管理
- `src/views/DirectoryManagement` - 會員通訊錄管理
- `src/views/PointManagement` - 會員點數管理
- `src/views/PointsAudit` - 會員儲值審核

### 統計資料與其他相關

- `src/components/ChartDataDialog` - 每日發送量總計查詢
- `src/components/ChartDataDialog` - 刪除訊息紀錄數據（將會直接刪除指定日期當天與之至的所有訊息，請謹慎使用）
- `src/views/DateMessageCount` - 會員每日發送量查詢
- `src/views/Users` - 後台管理員帳號管理
- `src/views/Programs` - 點數方案管理
- `src/views/RuleSet` - 扣點規則管理
- `src/views/Invoice` - 發票管理
