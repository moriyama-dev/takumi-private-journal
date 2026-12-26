[English](README.md) | 日本語

# Takumi Private Journal

WordPress に、日記を書くためだけのアプリを足すプラグインと、それをサイトのトップページにするテーマです。開くといきなり今日の日記が出て、そのまま書き始められます。

WordPress.org で公開しています: <https://wordpress.org/plugins/takumi-private-journal/>

不具合の報告や要望は [GitHub の Issues](https://github.com/moriyama-dev/takumi-private-journal/issues) へどうぞ。アプリの設定画面の「問題を報告」「要望を伝える」からも送れます。

- **プラグイン `takumi-private-journal`**：これだけで動きます。どのテーマでも `/journal/` で日記アプリが開きます。データ、REST API（`tkjournal/v1`）、アプリの画面（PWA）、写真、検索、通知、書き出し・取り込み
- **テーマ `takumi-private-journal-theme`**（任意）：アプリをサイトのトップページにし、画面を `/calendar/` のようにサイト直下に置きます

![今日の画面](theme/screenshot.png)

## できること

- 1日1ページ。日付の区切りは朝4時（深夜に書いても前の日の日記になる。設定で変更可）
- 開いた瞬間に書ける。保存ボタンはなく、入力が止まって1.5秒で自動保存。日本語の変換中は保存しない
- オフラインで書いた内容は端末（IndexedDB）に保存し、接続が戻ったら送る
- 別の端末で同じ日を書き換えていたら、上書きせずに「この端末の内容／もう一方／両方」を選ばせる
- 気分（5段階）、タグ、その日の天気（Open-Meteo）、写真
- カレンダー（点の色が気分、大きさが文字数）、年間のヒートマップ、タイムライン、全文検索、1年前の今日
- 書いていない日だけ、決めた時刻に1回届くリマインダー（Web Push）
- すべてを ZIP（JSON、日ごとの Markdown、写真）で書き出し、同じ形式で取り込み
- 画面は翻訳可能（英語が基準）。表示言語はユーザーの言語設定に従う

## プライバシー

- 日記は常に「非公開」の投稿として保存し、他のユーザーからは見えません
- 写真は Web サーバーが直接配信しないフォルダに置き、ログインと持ち主を確認してから返します。保存時に再エンコードし、位置情報（GPS）を消します
- サイト全体のログイン必須は、別のプラグイン [Takumi Private Gate](https://github.com/moriyama-dev/takumi-private-gate) に任せています
- 暗号化はしていません

## 動作環境

- WordPress 6.6 以上、PHP 8.2 以上
- HTTPS（Service Worker、通知、現在地の取得に必要）
- PHP 拡張：`openssl`、`gmp` または `bcmath`（通知）、`zip`（書き出し・取り込み）、`imagick`（HEIC の写真。無くても JPEG / PNG / WebP は扱える）
- サーバーの cron から5分ごとに `wp takumi-journal send-reminders` を実行（リマインダー）

## インストール

WordPress のプラグインなので、OS（macOS、Ubuntu、Windows）による違いはありません。

- **WordPress.org から入れる（簡単で、自動更新も楽）**：管理画面の「プラグイン → 新規追加」で `Takumi Private Journal` を検索して入れ、有効にします。更新は WordPress の通常の更新（自動更新も可）で届きます
- **このリポジトリから入れる（まだ公開していない変更を試すとき）**：このリポジトリで `bin/build.sh` を実行し、できた `dist-zip/takumi-private-journal-<版>.zip` を「プラグイン → 新規追加 → プラグインのアップロード」から入れます。この方法では自動更新されません
- テーマ（任意）は `dist-zip/takumi-private-journal-theme-<版>.zip` を「外観 → テーマ → 新規追加 → テーマのアップロード」から入れます。テーマは WordPress.org には出していません

有効にしたら、`https://<サイト>/journal/` を開くと今日の日記が出ます。

## リポジトリの構成

```
plugin/          プラグイン takumi-private-journal
  app/src/       アプリのソース（TypeScript + Preact + Vite）
  assets/app/    ビルド済みのアプリ
  vendor-prefixed/  web-push とその依存（名前空間を TKJournal\Vendor に付け替え済み）
theme/           テーマ takumi-private-journal-theme（トップページをアプリにするだけの薄いテーマ）
tests/php/       PHPUnit
tests/e2e/       Playwright
bin/             開発用スクリプト
docs/            進捗の記録、本番への反映手順
```

## 開発

必要なもの：Docker、Node.js、Composer（PHPUnit 用。Docker の `composer` イメージでも可）、Subversion（WordPress のテスト用ライブラリの取得）。

```bash
npm install
composer install                 # リポジトリ直下：PHPUnit
bin/prefix-vendor.sh             # プラグインの web-push を入れて名前空間を付け替える（composer.json を変えたときだけ）

npm run build                    # plugin/app/src → plugin/assets/app
npm run dev                      # 変更を監視してビルド
```

開発用のサイトは Docker で立てます（MySQL 8.0 と WordPress、`127.0.0.1:18083` だけで受ける）。

```bash
bin/dev-site.sh up               # サイトを立て、プラグインとテーマを入れて有効にする
bin/dev-site.sh deploy           # 変更を入れ直す（テストの前に必ず）
bin/dev-site.sh wp <コマンド>     # WP-CLI
bin/dev-site.sh down             # コンテナとボリュームを消す
```

### テスト

```bash
bin/dev-site.sh phpunit          # PHPUnit（テスト用の別のデータベースを使う）
npx playwright install chromium
bin/dev-site.sh e2e              # E2E（PC とスマホの画面サイズ）
bin/dev-site.sh check            # Plugin Check と debug.log
```

E2E は、テーマ `takumi-private-journal-theme` が有効な開発用サイトに対して、専用のユーザー `tkjournal-e2e` で動き、終わったらそのユーザーごと消します。開発用サイトが http でも Service Worker を試せるよう、Chromium に安全な接続として扱う設定を渡しています。

### WP-CLI

```bash
wp takumi-journal seed --days=3000         # テスト用ユーザー tkjournal-seed に日記を生成
wp takumi-journal seed --clean             # そのユーザーと日記を削除
wp takumi-journal export --user=<ログイン名>   # wp-content/uploads/takumi-private-journal/exports/ に ZIP を作る。別の場所へ写したら消す
wp takumi-journal import journal.zip --user=<ログイン名>
wp takumi-journal send-reminders           # 時刻を過ぎた未記入のユーザーに通知
```

### 配布用の zip

```bash
bin/build.sh                     # dist-zip/ にプラグインとテーマの zip を作る
```

## ライセンス

GPLv2 以降。同梱しているライブラリのライセンスは `plugin/vendor-prefixed` と `theme/readme.txt` を参照してください。
