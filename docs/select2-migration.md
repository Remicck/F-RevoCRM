# select2 3.5.2 → 4.x 移行メモ

現状は 3.5.2 に `patches/select2+3.5.2-browserify.patch` を当てて使っている。

## 移行先の条件

| 版 | 3.x 向け互換機能 | 影響 |
|---|---|---|
| 4.0.13 (`select2.full.js`) | `compat/` がある（hidden input、`initSelection`、`query` など） | 段階的に書き換えられる |
| 4.2.0 (最新) | なし | 下記をすべて同時に書き換える必要がある |

`$.fn.select2` は 1 つしか読み込めないため、3.x と 4.x の併用はできない。

## 書き換えが必要な箇所

- `input`（hidden / text）への適用を `select` に変える
  - `AdvanceFilter.js`、一覧の検索欄（`*FieldSearchView.tpl` の `select2_input_element`）、
    `ComposeEmailForm.tpl` の `#emailField`、`Settings/LayoutEditor/FieldCreate.tpl`、`Settings/Picklist/CreateView.tpl`
- `tags` / `tokenSeparators` / `createSearchChoice`: メール宛先、選択肢の追加、タグ、条件の値
- 並べ替え (`onSortStart` / `onSortEnd`、選択順の保持): メール宛先、リストの列、レポートの列、Webform の項目
- `select2('data', ...)` の設定: 4.x にはない
- `maximumSelectionSize` → `maximumSelectionLength`、`formatResult` → `templateResult` など
- `select2-selecting` / `select2-removed` / `select2-open` などのイベント名
- `s2id_` の ID と `.select2-choices` などのクラス名（`validation.js`、各画面の JS）
- LESS の select2 向けの調整（Bootstrap 3 向けテーマを含めて作り直し）

## patch の差分と理由

| 差分 | 経緯 |
|---|---|
| 元の要素を `hide()` せず `select2-offscreen` にする | `d50be0da3`: 入力チェックが効かない不具合の修正 |
| `closeOnSelect: false` のとき検索結果を残す | `a841f48eb`: メール入力欄の仕様変更 |
| 先頭の候補を常に強調する | initial commit 以前（理由の記録なし） |

## 確認項目

移行前（3.5.2）と移行後で同じ結果になることを確認する。

- [ ] 編集画面・クイック作成: 単一選択、複数選択、担当者の選択
- [ ] 必須の選択項目を空で保存するとエラーが表示される
- [ ] 一覧の検索欄: 選択肢、複数選択項目、担当者で絞り込める
- [ ] 詳細画面: 項目のインライン編集、タグの追加
- [ ] メール作成: 宛先の検索、手入力、重複の除外、並べ替え、削除、下書きの再表示
- [ ] リストの作成: 列の選択（上限 15）、並べ替えた順で保存される、条件の値の複数入力
- [ ] レポート: 列の選択と並び順、関連モジュール（上限 4）、グラフの軸（上限 3）
- [ ] 設定: 選択肢の追加・削除、項目の作成、ワークフローの条件、グループのメンバー、Webform の項目順
- [ ] カレンダー: 予定の関連担当者、共有カレンダーの利用者
- [ ] インポート: 項目の対応付け
- [ ] ダイアログ内で開いた選択肢が手前に表示される

## 進捗（4.2.0）

4.2.0（最新）に更新し、patch は廃止した。3.x の呼び方は `public/resources/select2-v3-bridge.js` で橋渡ししている。
テーマは同梱の default を使い、`skins/vtiger/style.less` で 3.x のときの色と枠に合わせている。

画面で確認済み: 編集画面の単一選択（旧版の計算済みスタイルと比較）、リスト作成の列の並べ替え（ドラッグ）、
メール作成の宛先の手入力、橋渡し層の値の取得・設定・タグ・破棄。

未確認: 宛先の検索候補からの選択と削除、詳細画面のインライン編集とタグ、ワークフローの条件、
レポートと Webフォームの列の並べ替え、カレンダーの予定作成、設定の各画面、インストーラーとユーザー初期設定。

後で片付けるもの: 未使用になった依存 `select2-bootstrap-theme`・`select2-bootstrap-css`、`patch-package`（`postinstall`）。
橋渡し層（呼び出し側を 4.x の書き方に直して廃止する）。
