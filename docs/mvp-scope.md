# MVP 実装範囲

## 今回（MVP）で行うこと

- [x] ディレクトリマップに基づく docs 整備
- [x] 全 URL に対応する PHP テンプレートの骨組み作成
- [x] 山装向け CPT（`product` / `catalog` / `recruit` / `faq`）の登録
- [x] トップページ各セクション用 `template-parts` のスタブ
- [x] ページ別 SCSS ファイルのスタブ

## 後続フェーズ（MVP 外）

| 項目 | 備考 |
| --- | --- |
| 簡易シミュレーション | 製品登録システム連携 ※ |
| document01〜04 フォーム | CF7 / 外部 API 連携 ※ |
| ヘッダー・フッターナビ更新 | 現行は旧テーマ（求人・コラム）のまま |
| デザインカンプ反映 | SCSS・画像の本実装 |
| 会社案内 沿革 | 一部投稿（CPT または ACF） |
| SEO・構造化データ | SSP 設定・schema 追加 |

## WordPress 管理画面セットアップ

テーマ有効化後、以下を実施する。

### 1. パーマリンク

「設定 → パーマリンク」で **投稿名** を選択し、保存（リライトルール flush）。

### 2. 固定ページ

[file-map.md](./file-map.md) の表に従い、固定ページを作成する。  
確認・完了・ダウンロードは **親子関係** を必ず設定する。

例: お問い合わせ

```
contact（親）
├── confirm（子）
│   └── complete（孫）
└── faq … CPT アーカイブのため固定ページ不要
```

### 3. フロントページ

「設定 → 表示設定」で、静的フロントページに **トップ**（`front-page.php`）を指定。

### 4. お知らせ

標準投稿 `post` が `/news/` にアーカイブされる（[inc/post-types.php](../inc/post-types.php)）。

### 5. カスタム投稿タイプ

[inc/yamaso-post-types.php](../inc/yamaso-post-types.php) で自動登録。

| CPT | 管理画面ラベル | 公開 URL |
| --- | --- | --- |
| `product` | 製品案内 | `/product/` |
| `catalog` | カタログ | `/catalog/` |
| `recruit` | 採用・社員の声 | `/recruit/` |
| `faq` | よくある質問 | `/contact/faq/` |

## 動作確認チェックリスト

- [ ] `/` トップが表示される
- [ ] `/news/` お知らせ一覧（投稿0件でも 404 にならない）
- [ ] `/product/` `/catalog/` `/recruit/` アーカイブ表示
- [ ] `/company/` `/simulation/` `/contact/` 固定ページ表示
- [ ] `/contact/faq/` FAQ アーカイブ表示
- [ ] document01〜04 の confirm / complete / download URL が 404 にならない
