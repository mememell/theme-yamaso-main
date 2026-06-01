# ファイル対応表

URL とテーマ内 PHP / SCSS の対応。MVP 時点では骨組み（スタブ）のみ。

## ルートテンプレート

| URL | テンプレート | 備考 |
| --- | --- | --- |
| `/` | [front-page.php](../front-page.php) | Template Name: トップページ |
| `/news/` | [archive.php](../archive.php) | 標準投稿 `post` のアーカイブ |
| `/news/{slug}/` | [single.php](../single.php) | 標準投稿詳細 |
| `/product/` | [archive-product.php](../archive-product.php) | CPT `product` |
| `/product/{slug}/` | [single-product.php](../single-product.php) | |
| `/catalog/` | [archive-catalog.php](../archive-catalog.php) | CPT `catalog` |
| `/recruit/` | [archive-recruit.php](../archive-recruit.php) | CPT `recruit`（採用トップ兼アーカイブ） |
| `/recruit/{slug}/` | [single-recruit.php](../single-recruit.php) | 社員の声 |
| `/contact/faq/` | [archive-faq.php](../archive-faq.php) | CPT `faq` |

## 固定ページテンプレート

WordPress 管理画面で固定ページを作成し、スラッグ・親子関係を設定する。

| URL | 固定ページスラッグ | テンプレート |
| --- | --- | --- |
| `/simulation/` | `simulation` | [page-simulation.php](../page-simulation.php) |
| `/company/` | `company` | [page-company.php](../page-company.php) |
| `/document01/` | `document01` | [page-document01.php](../page-document01.php) |
| `/document01/confirm/` | `confirm`（親: document01） | [page-document01-confirm.php](../page-document01-confirm.php) |
| `/document01/confirm/download/` | `download`（親: confirm） | [page-document01-download.php](../page-document01-download.php) |
| `/document02/` | `document02` | [page-document02.php](../page-document02.php) |
| `/document02/confirm/` | `confirm`（親: document02） | [page-document02-confirm.php](../page-document02-confirm.php) |
| `/document02/confirm/complete/` | `complete`（親: confirm） | [page-document02-complete.php](../page-document02-complete.php) |
| `/document03/` | `document03` | [page-document03.php](../page-document03.php) |
| `/document03/confirm/` | `confirm`（親: document03） | [page-document03-confirm.php](../page-document03-confirm.php) |
| `/document03/confirm/complete/` | `complete`（親: confirm） | [page-document03-complete.php](../page-document03-complete.php) |
| `/document04/` | `document04` | [page-document04.php](../page-document04.php) |
| `/document04/confirm/` | `confirm`（親: document04） | [page-document04-confirm.php](../page-document04-confirm.php) |
| `/document04/confirm/complete/` | `complete`（親: confirm） | [page-document04-complete.php](../page-document04-complete.php) |
| `/contact/` | `contact` | [page-contact.php](../page-contact.php) |
| `/contact/confirm/` | `confirm`（親: contact） | [page-contact-confirm.php](../page-contact-confirm.php) |
| `/contact/confirm/complete/` | `complete`（親: confirm） | [page-contact-complete.php](../page-contact-complete.php) |

## トップページパーツ

| セクション | template-parts |
| --- | --- |
| メインビジュアル | [template-parts/fv.php](../template-parts/fv.php) |
| お知らせ | [template-parts/top/information.php](../template-parts/top/information.php) |
| 製品案内 | [template-parts/top/product.php](../template-parts/top/product.php) |
| 各種書類 | [template-parts/top/documents.php](../template-parts/top/documents.php) |
| 会社情報 | [template-parts/top/about-us.php](../template-parts/top/about-us.php) |
| CTA | [template-parts/cta.php](../template-parts/cta.php) |

## PHP ロジック

| ファイル | 役割 |
| --- | --- |
| [inc/yamaso-post-types.php](../inc/yamaso-post-types.php) | 山装向け CPT 登録 |
| [inc/yamaso-helpers.php](../inc/yamaso-helpers.php) | URL ヘルパー・MVP ページラッパー |

## SCSS

[assets/scss/page/_index.scss](../assets/scss/page/_index.scss) から各ページモジュールを `@forward`。  
URL ツリーと同じ階層構成。

```
page/
├── top/                    … トップ各セクション
├── news/                   … /news/
├── product/                … /product/
├── catalog/                … /catalog/
├── simulation/             … /simulation/
├── document01/             … /document01/ → confirm/ → download/
├── document02/             … /document02/ → confirm/ → complete/
├── document03/             … /document03/ → confirm/ → complete/
├── document04/             … /document04/ → confirm/ → complete/
├── company/                … /company/
├── recruit/                … /recruit/（legacy/ に旧求人スタイル）
└── contact/                … /contact/ → confirm/ → complete/、faq/
```

| URL | SCSS |
| --- | --- |
| `/` 各セクション | [assets/scss/page/top/](../assets/scss/page/top/) |
| `/news/` | [assets/scss/page/news/](../assets/scss/page/news/) |
| `/product/` | [assets/scss/page/product/](../assets/scss/page/product/) |
| `/catalog/` | [assets/scss/page/catalog/](../assets/scss/page/catalog/) |
| `/simulation/` | [assets/scss/page/simulation/_index.scss](../assets/scss/page/simulation/_index.scss) |
| `/document01/` | [assets/scss/page/document01/](../assets/scss/page/document01/) |
| `/document02/` | [assets/scss/page/document02/](../assets/scss/page/document02/) |
| `/document03/` | [assets/scss/page/document03/](../assets/scss/page/document03/) |
| `/document04/` | [assets/scss/page/document04/](../assets/scss/page/document04/) |
| `/company/` | [assets/scss/page/company/_index.scss](../assets/scss/page/company/_index.scss) |
| `/recruit/` | [assets/scss/page/recruit/](../assets/scss/page/recruit/) |
| `/contact/` | [assets/scss/page/contact/_index.scss](../assets/scss/page/contact/_index.scss) |
| `/contact/faq/` | [assets/scss/page/contact/faq/_index.scss](../assets/scss/page/contact/faq/_index.scss) |
