# winwin — WordPress オリジナルテーマ

大阪市住吉区のドッグサロン **Dog Salon Win-Win** のサイトを、**WordPress のオリジナルテーマとして PHP からゼロで組んだもの**です。

- テーマ購入・親テーマ・ページビルダー（Elementor / VC など）・ページ生成プラグインは**一切使っていません**
- スタイルも Tailwind などのフレームワークを使わず、**素の CSS を手で書いています**
- 稼働中の Next.js 版 → <https://dogsalon-winwin.com>（同じ設計をそのまま WordPress に置き換えたのが本リポジトリ）

制作: [maru（大阪・住吉のweb工房）](https://maru-sumiyoshi.com/)

---

## 1分で動かす

WordPress のインストールもデータベースの用意も要りません。Node.js があれば動きます。

```bash
npm install
npm start
```

→ <http://127.0.0.1:9400> が開きます。管理画面は <http://127.0.0.1:9400/wp-admin/>（自動でログイン済み）。

WordPress 本体・PHP 8.3・見本データ（料金25犬種・写真25枚・スパ5種）は
`demo/blueprint.json` が起動のたびに自動で用意します。停止すると跡形なく消えるので、
環境を汚しません。

既存の WordPress で試す場合は `winwin/` フォルダごと `wp-content/themes/` に置いて有効化してください。

---

## 何を見ていただけるか

| 見どころ | ファイル |
|---|---|
| テンプレート階層の使い分け（front-page / archive-{CPT} / single / page / 404 / index） | ルート直下の `.php` |
| 固定ページ用テンプレート（Template Name） | `winwin/template-menu.php` |
| カスタム投稿タイプ6種の設計 | `winwin/inc/post-types.php` |
| 入力欄の定義を1か所にまとめ、描画・保存・一覧の列を自動生成 | `winwin/inc/meta-boxes.php` |
| nonce 検証・権限確認・型ごとのサニタイズ | `winwin/inc/meta-boxes.php` の `winwin_save_meta()` |
| テーマカスタマイザー（店舗情報を1か所で管理） | `winwin/inc/customizer.php` |
| `filemtime()` によるキャッシュ対策つきの読み込み | `winwin/inc/enqueue.php` |
| 出力のエスケープ（`esc_html` / `esc_url` / `esc_attr` / `wp_kses_post`） | 全テンプレート |
| 素の CSS（Grid・カスタムプロパティ・`prefers-reduced-motion` 対応） | `winwin/assets/css/main.css` |
| 依存ライブラリなしの JavaScript（jQuery 不使用） | `winwin/assets/js/main.js` |

---

## 構成

```
winwin/                     ← テーマ本体（これだけを wp-content/themes/ に置けば動く）
├ style.css                 テーマ宣言
├ functions.php             読み込み口
├ header.php / footer.php
├ front-page.php            ホーム
├ template-menu.php         料金・メニュー（固定ページ用テンプレート）
├ archive-winwin_smile.php  みんなの笑顔
├ archive-winwin_staff.php  スタッフ紹介
├ single.php / page.php / index.php / 404.php
├ template-parts/
│  └ hero.php               トップの大きな写真
├ inc/
│  ├ setup.php              テーマサポート・メニュー・画像サイズ
│  ├ enqueue.php            CSS / JS / フォント
│  ├ post-types.php         カスタム投稿タイプとタクソノミー
│  ├ meta-boxes.php         入力欄・保存・一覧の列
│  ├ customizer.php         店舗情報
│  ├ template-tags.php      テンプレートから呼ぶ部品
│  └ admin-ux.php           管理画面の言い換えと片付け
└ assets/
   ├ css/main.css, css/editor.css
   ├ js/main.js
   └ images/

demo/                       ← 見本データ（テーマの動作には不要）
├ blueprint.json            起動時の手順
├ seed.php                  見本データの投入
└ media/                    写真
```

---

## お店の方が更新できるところ

「納品して終わり」にしないため、**文章・写真・料金の全部を管理画面から直せる**ようにしています。
WordPress の言葉づかいに慣れていない方が触るので、管理画面のラベルは日本語に言い換え、
各画面の上に「ここで何をするか」を一言だけ出しています（`inc/admin-ux.php`）。

| 更新するもの | 置き場所 |
|---|---|
| お知らせ | 投稿（管理画面では「お知らせ」と表示） |
| 犬種別の料金 | 料金（犬種名＋シャンプー／カットの2欄。並び順は「順序」） |
| スパ・ケアのオプション | オプション（区分で振り分け・写真つき） |
| スタッフ紹介 | スタッフ（資格・愛犬・一言・人柄） |
| 笑顔の壁の写真 | 笑顔の壁（アイキャッチ1枚＝1件） |
| お休みの日 | 休業日（日付を1件ずつ。過ぎた日は自動で表示から外れる） |
| トップの大きな写真 | トップ写真（順序の数字の順に入れ替わる） |
| 住所・電話・営業時間・LINE | 外観 → カスタマイズ → お店の情報 |

---

## デザインの根拠

色はすべて実店舗の写真から採取した実測値です。

| トークン | 値 | 出どころ |
|---|---|---|
| セージ（メイン） | `#546656` / `#6A7D6A` | 店舗のドア塗装 |
| 紙（ベース） | `#FBFAF6` | 腰壁の木部 `#E8E2D6` を白へ寄せた暖白 |
| 茶（アクセント） | `#402A1D` / 金茶 `#8C6A42` | ロゴ |

書体は4種とも Google Fonts（SIL Open Font License 1.1・商用利用可）です。
Zen Kaku Gothic New（見出し）／ Zen Maru Gothic（トップの看板一行だけ）／
Noto Sans JP（本文）／ Cormorant Garamond（英字ラベルと価格）。

動きは「ふんわり、もたつかない」を基準にしています。トップの写真は
静止4秒 → 1.4秒かけて溶けるように入れ替わり、黒や白を経由しません。
`prefers-reduced-motion: reduce` の環境では、自動送りそのものを止めています
（CSS で時間だけ0にすると、ふんわりではなく5.4秒ごとのハードカットになるため）。

---

## 写真と掲載について

写真はすべて Dog Salon Win-Win の実写で、**店主の許諾を得て掲載しています**。
料金・営業情報は公開情報にもとづく実データで、作り話は入れていません。

## ライセンス

テーマのコード: GPL-2.0-or-later（WordPress テーマの慣例に合わせています）
写真: 上記のとおり許諾に基づく掲載のため、再配布・転用はご遠慮ください。
