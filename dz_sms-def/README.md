# 大力簡訊 形象網站+簡訊發送平台（網站前台）

![專案封面圖](https://www.sms-dz1952888.com/img/share.jpg)

> 此專案是一個形象網站+簡訊發送平台，提供一般形象網站展示資訊功能與各式手機簡訊發送相關功能。

- [網站連結](https://www.sms-dz1952888.com/)

## 開發環境

開發環境 Node.js 版本：`16.17.0`
開發環境 Vue CLI 版本：`5.0.8`

### 安裝套件

```bash
npm install
```

### 環境變數設定

本地開發時使用 `.env.dev`
正式環境時使用 `.env.prod`

## 環境變數說明

```env
VUE_APP_BASEURL= # 前台網址
VUE_APP_BASE_API= # 後端API網址
```

### 運行專案

```bash
npm run serve
```

在瀏覽器網址列輸入以下即可看到畫面

```bash
http://localhost:8080/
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

- `src/views/Home` - 首頁
- `src/views/About` - 關於我們
- `src/views/APICenter` - API 串接申請
- `src/views/DownloadCenter` - 下載中心
- `src/views/NewsList` - 最新消息列表
- `src/views/NewsPage` - 最新消息文章
- `src/views/Programs` - 儲值說明/點數方案介紹
- `src/views/ErrorPage` - 錯誤頁面
- `src/views/RepairedPage` - 維修中頁面

### 會員相關

- `src/views/ForgotPassword` - 忘記密碼
- `src/views/SignUp` - 會員註冊
- `src/views/Login` - 會員登入
- `src/views/MID` - MID 身份驗證結果
- `src/views/Member/BillSendStatus` - 發票寄送作業查詢
- `src/views/Member/BuyHistory` - 點數購買紀錄
- `src/views/Member/BuyPoints` - 購買點數/點數儲值
- `src/views/Member/EditMemberInfo` - 修改會員資料
- `src/views/Member/EditPassword` - 修改會員密碼
- `src/views/Member/MessageHistory` - 訊息發送記錄細節
- `src/views/Member/MessageHistoryList` - 訊息發送記錄清單
- `src/views/Member/PointHistory` - 點數使用紀錄
- `src/views/Member/SetNotify` - 點數不足通知

### 簡訊發送相關

- `src/views/SMS/ManageDirectoryContact` - 通訊錄聯絡人管理
- `src/views/SMS/ManageDirectoryGroup` - 通訊錄群組管理
- `src/views/SMS/UploadDirectory` - 上傳通訊錄
- `src/views/SMS/ManageCanMessage` - 罐頭簡訊管理
- `src/views/SMS/ManageCycleMessage` - 週期性簡訊管理
- `src/views/SMS/ManageReservationMessage` - 預約簡訊管理
- `src/views/SMS/SendAdvSms` - 進階參數簡訊發送
- `src/views/SMS/SendCycleSms` - 週期性簡訊發送
- `src/views/SMS/SendMMS` - 申請 MMS 簡訊發送
- `src/views/SMS/SendSms` - 簡訊發送

## 串接第三方服務

- Google Tag Manager
- Google Analytics
