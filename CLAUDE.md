# Project: 行動管理アプリ（Action Tracker）

## 目的（MVP）
ログインなしで使える、超シンプルな行動管理アプリを作る。

- ユーザーが「やる行動」を **1つだけ** 決める（行動名）
- ボタンを押すと「実施した」こととして記録される
- 統計として以下を確認できる
  - 今日の実施回数
  - 直近7日の日別実施回数
  - 平均実施間隔（performed_at の差分の平均）

## 技術要件・制約
- Laravel 12
- ローカル実行: Laravel Sail（Docker）
- データ: まず SQLite（後でMySQL/Postgres等へ差し替え可能な設計にする）
- 認証なし（単一ユーザー想定）
- UI は Blade を使う（SPAやフロントFWは導入しない）
- JSは不要（使っても最小限）

## DB（SQLite）前提
SQLiteファイル: `database/database.sqlite`

`.env` の想定:
- `DB_CONNECTION=sqlite`
- `DB_DATABASE=/var/www/html/database/database.sqlite`

## 実装ルール
- 最小で読みやすく、保守しやすい構成にする
- バリデーション、エラーハンドリング、フラッシュメッセージは最低限入れる
- `performed_at` は UTC で保存（表示はアプリのtimezoneでOK）
- migrations / views まで含めて、クローン直後に動く状態にする

## 動作確認コマンド（最低限）
- `./vendor/bin/sail artisan migrate:fresh`
- ブラウザで `/`, `/settings`, `/stats` が表示できること
- （テストを追加した場合） `./vendor/bin/sail artisan test`
