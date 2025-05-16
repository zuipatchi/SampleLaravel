# sample_laravel

## 環境構築 (Docker)

1. .envファイルを作成する
    cp .env.example .env

2. PHPパッケージのインストール
    composer install

5. Dockerコンテナを起動
    ./vendor/bin/sail up -d

4. NPMパッケージのインストール    
    ./vendor/bin/sail npm install

3. アプリキーを生成
    ./vendor/bin/sail artisan key:generate

4. データベースのマイグレージョン
    ./vendor/bin/sail artisan migrate

6. 疎通確認
    http://localhost にアクセスして確認する

## キャッシュをクリアする方法
```
./vendor/bin/sail artisan config:clear && ./vendor/bin/sail artisan cache:clear && ./vendor/bin/sail artisan view:clear
```

## 基本設計
https://drive.google.com/drive/u/0/folders/1yV0OgWrv8y4uPLx7C61kKnF2G5PwICfE

## 使い方
- ユーザー登録をしてログインする
- タスク一覧からタスクを登録してみる -> タスク一覧にタスクが表示される
- タスク一覧に表示されたタスクをクリックしてみる -> タスクの詳細が表示される
- タスク詳細画面から編集や削除を試してみる