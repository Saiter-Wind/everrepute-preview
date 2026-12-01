# 乘譽國際有限公司 (Ever Repute) 官網改版專案

本專案清楚區分為 **「SAMPLE 主管演示版」** 與 **「WordPress 正式上線版」** 兩套版本，方便先向主管提案展示，確認後即可無縫安裝到智邦 WordPress 主機正式上線。

---

## 一、SAMPLE 版本（給主管／老闆演示專用）

直接點開以下兩個公開網址即可瀏覽與互動測試（免登入、免安裝）：

- **官網前台預覽**：https://saiter-wind.github.io/everrepute-preview/
  - 含完整繁中／英文切換、八大服務項目篩選與詳情視窗、2026–2027 開課公告、聯絡表單與示範版合作迴響。
- **WordPress 後台操作示意**：https://saiter-wind.github.io/everrepute-preview/wp-admin-demo.html
  - 可實際試用客服人員如何「新增開課公告」、「查看客戶諮詢紀錄」、「修改電話與 LINE@ 設定」。

---

## 二、正式版本（智邦 WordPress 正式上線專用）

主管確認改版方向後，請下載以下佈景主題安裝包至智邦 WordPress 主機：

- **正式版主題安裝檔**：[`everrepute-corporate.zip`](https://github.com/Saiter-Wind/everrepute-preview/raw/main/everrepute-corporate.zip)

### 正式版與 SAMPLE 版的關鍵差異（上線安全設計）
1. **真實資料庫與寄信串接**：
   - 聯絡表單送出與頁尾電子報訂閱皆會**真實寄信**至 `sales@everrepute.com.tw`，並同步存檔至 WordPress 後台 **「客戶諮詢紀錄」**。
2. **動態公告連動**：
   - 後台「文章 → 新增文章」發佈後，首頁「即時資訊與開課公告」即自動更新並產生獨立內頁。
3. **示意客戶評價預設隱藏**：
   - 正式版在「外觀 → 自訂 → 乘譽企業聯絡資訊設定」中，預設**不顯示**示範用的「合作迴響」區塊，避免將示意文字當成真實客戶對外呈現；待填入真實客戶見證後可隨時勾選開啟。
4. **帳號密碼與權限分級**：
   - 透過 WordPress 原生帳號體系，老闆可設為「管理員」，客服人員設為「編輯」（僅能發公告與看留言，不會誤動系統設定）。

### 正式上線 3 步驟
1. 登入智邦後台 `https://hosting.url.com.tw/vhadmin/`，開通並安裝 WordPress（保留原企業信箱設定）。
2. 登入 `您的網址/wp-admin` → **外觀 → 佈景主題 → 安裝佈景主題 → 上傳佈景主題** → 上傳 `everrepute-corporate.zip` 並啟用。
3. （建議）於外掛安裝免費的 **WP Mail SMTP** 綁定智邦企業信箱發信，並於完成後刪除 GitHub 上的演示專案或改為私人。
