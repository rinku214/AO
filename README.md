# 碧（AO）サウナ WordPressテーマ

都心の隠れ家サウナ「碧（AO）」を紹介するための、レスポンシブ対応のWordPressテーマです。

## 主な機能

- フロントページの構成
  - ファーストビュー
  - サウナのこだわり
  - 施設・サービス
  - 料金プラン
  - アクセス・Googleマップ
- スマートフォン用ドロワーメニュー
- スクロール連動のヘッダー背景切り替え
- 要素のフェードインアニメーション
- Flatpickrを利用した予約カレンダー
- モーダル形式の予約画面
- 曜日指定の選択制限（毎週水曜日を選択不可）

## 動作要件

- WordPress
- Contact Form 7
- jQuery（WordPressに同梱されたjQueryを利用）

予約カレンダーには以下のライブラリをCDN経由で読み込みます。

- Flatpickr
- flatpickr Japanese locale

## インストール

1. このディレクトリをWordPressのテーマフォルダーへ配置します。

   ```text
   wp-content/themes/ao/
   ```

2. WordPress管理画面の「外観」→「テーマ」から「碧（AO）」を有効化します。
3. 「設定」→「表示設定」でフロントページを固定ページへ設定し、テンプレートを「Front Page」に設定します。
4. このテーマはフロントページとして`front-page.php`を使用します。

## 必要な設定

### Contact Form 7

ヘッダーでは次のショートコードで予約フォームを表示します。

```php
[contact-form-7 id="あなたのフォームID" title="予約フォーム"]
```

実際に作成したフォームのIDへ置き換えてください。

```php
[contact-form-7 id="123" title="予約フォーム"]
```

なお、Contact Form 7のバージョンによってはショートコードの仕様が異なる場合があります。管理画面で生成されたショートコードを使用することを推奨します。

### Googleマップ

`front-page.php`内の埋め込みコードは、公開用サイトに合わせて表示先のGoogleマップURLへ変更してください。

### 店舗情報

店舗名、住所、営業時間、電話番号、メールアドレス、料金、交通アクセスは次のファイルを編集します。

- [`front-page.php`](front-page.php)
- [`header.php`](header.php)
- [`footer.php`](footer.php)

## ファイル構成

```text
.
├── css/
│   ├── reset.css       # リセットCSS
│   └── style.css       # WordPressが読み込むメインCSS
├── img/                # サイト内で使用するSVG画像
├── js/
│   └── script.js       # メニュー、モーダル、カレンダー、フェードイン処理
├── sass/
│   ├── style.scss      # Sassメインファイル
│   ├── _breakpoints.scss
│   ├── _calendar.scss
│   └── _color.scss
├── template/
│   └── calendar.php    # 予約モーダルのテンプレート
├── footer.php
├── front-page.php      # フロントページ
├── functions.php       # テーマ設定とアセット読み込み
├── header.php
├── index.php
└── style.css           # テーマヘッダー
```

## スタイルの編集

編集元は通常、`sass/`内の`.scss`ファイルです。

テーマで読み込むのは生成済みの`css/style.css`です。環境にSassコマンドがある場合は、次のようにコンパイルできます。

```bash
sass sass/style.scss css/style.css
```

ウォッチモードで自動コンパイルする場合は以下を使用します。

```bash
sass --watch sass/style.scss:css/style.css
```

## 注意事項

- このテーマは架空の店舗情報を含むデモ用コンテンツです。公開前に店舗情報や連絡先を実在の内容へ変更してください。
- `functions.php`で読み込むGoogle Fonts、Flatpickr、Googleマップは外部サービスへの接続が必要です。
- ローカル環境ではWordPressのテーマとして配置し、管理画面から有効化する必要があります。

## ライセンス

このリポジトリにはライセンス情報が明示されていません。公開・再配布する場合は、プロジェクトオーナー([rinku213](https://github.com/rinku214))へライセンスを確認してください。