# 鋼誠（Kousei）WordPressテーマ

包丁専門店「鋼誠」のWordPressテーマです。商品紹介、匠の技、オーダーメイド、店舗案内を中心に構成されており、SassとJavaScriptを使用したレスポンシブなフロントエンドを備えています。

## 主な機能

- 商品一覧と鋼材・商品名による絞り込み
- おすすめ商品・お知らせの表示
- オーダーメイド商品の仕様選択と3Dプレビュー
- ブラウザ内カート（Local Storage）
- 刻印プレビュー、電話番号の自動整形
- FullCalendarによる来店日カレンダー
- Flatpickrによる予約希望日の選択
- 商品・鋼材・お知らせのWordPress管理画面登録

## 必要環境

- WordPress
- PHP 7.4以上（推奨）
- Node.js 18以上（推奨）
- npm
- Advanced Custom Fields（ACF）

> テーマ内で `get_field()` を使用しているため、商品カスタムフィールドを表示する場合はACFプラグインが必要です。

## セットアップ

### 1. WordPressテーマとして配置

このディレクトリをWordPressのテーマディレクトリへ配置します。

```text
wp-content/themes/KOUSEI/
```

その後、WordPress管理画面から「外観」→「テーマ」で **Kousei** を有効化してください。

### 2. フロントエンドの依存関係をインストール

```bash
npm install
```

### 3. Sassのビルド

変更を監視してビルドする場合:

```bash
npm run dev
```

Sassを1回だけビルドする場合:

```bash
npm run build
```

ビルド結果は `public/assets/css/style.css` に出力されます。

## 固定ページの設定

テーマのテンプレートファイルとスラッグを対応させるため、次の固定ページを作成してください。

| 表示名 | 推奨スラッグ | テンプレート |
| --- | --- | --- |
| ホーム | `/` | front-page.php |
| 匠の技 | `craftsmanship` | page-Craftsmanship.php |
| オーダーメイド | `made-to-order` | page-Made-to-order.php |
| 商品一覧 | `products` | page-Products.php |
| 店舗・アクセス | `store-access` | page-Store-Access.php |

固定ページのスラッグは、ヘッダーのナビゲーション判定とページ限定スクリプトの読み込み判定に使用されます。

## 投稿・カスタムフィールド

テーマ有効化時に、次の投稿タイプとタクソノミーを登録します。

- 投稿タイプ: `news`（お知らせ）
- 投稿タイプ: `copper`（銅材の特徴）
- タクソノミー: `News_category`
- タクソノミー: `copper_category`
- タクソノミー: `material`（通常の投稿に紐付け）

ACFで次のフィールド名を登録すると、商品や匠の技の情報をテンプレートへ表示できます。

### 商品関連

- `card-price`: 商品価格
- `card-explanation`: 商品説明
- `card-sword-length`: 刃渡り（mm）
- `card-weight`: 重量（g）

### 匠の技・鋼材関連

- `explanation`: 説明文
- `sharpness-number`: 切れ味
- `durability-number`: 耐久性
- `rust-resistance-number`: 錆びにくさ
- `recommended_people`: おすすめのユーザー
- `main-features-list_1` ～ `main-features-list_5`: 主な特徴

各フィールドは、ACFフィールドグループの表示ルールで対象の投稿タイプやカテゴリーに紐付けてください。

## オーダーメイド機能

オーダーメイドページでは、`public/assets/models/knife.glb` を `<model-viewer>` で表示します。

仕様選択、刻印、カラー、カメラズームなどの操作は `src/js/MadeToOrder.js` が担当します。商品一覧ページと共通のカート処理は `src/js/cart.js`、その他の共通操作は `src/js/script.js` で実装されています。

## 外部ライブラリ

テーマが読み込む主な外部ライブラリは次のとおりです。

- Google Fonts
- Google model-viewer（オーダーメイドページ）
- Flatpickr（店舗・アクセスページ）
- FullCalendar（店舗・アクセスページ）

外部ライブラリは `functions.php` の `wp_enqueue_scripts` および `wp_head` 関連処理で読み込まれます。インターネット接続が必要です。

## ディレクトリ構成

```text
.
├── functions.php                  # テーマ設定・アセット読込・投稿タイプ登録
├── header.php / footer.php        # 共通ヘッダー・フッター
├── front-page.php                 # トップページ
├── page-Craftsmanship.php         # 匠の技
├── page-Made-to-order.php         # オーダーメイド
├── page-Products.php              # 商品一覧
├── page-Store-Access.php          # 店舗・アクセス
├── single.php                     # 投稿詳細
├── gulpfile.js                    # Sassビルド設定
├── src/
│   ├── assets/sass/               # Sassソース
│   └── js/                        # JavaScriptソース
└── public/
    └── assets/
        ├── css/style.css          # ビルド済みCSS
        ├── img/                   # 画像アセット
        └── models/knife.glb       # 3Dモデル
```

## 開発時の注意

- スタイルは `src/assets/sass/style.scss` と配下のSassファイルで管理します。
- JavaScriptは `src/js/` 配下で編集し、テーマ側から読み込むファイル名も維持してください。
- カスタム投稿タイプを追加・変更した場合は、WordPressのパーマリンク設定で「変更を保存」し、再生成してください。

## ライセンス

このリポジトリにはライセンス情報が明示されていません。公開・再配布する場合は、プロジェクトオーナー([rinku214](https://github.com/rinku214))へライセンスを確認してください。