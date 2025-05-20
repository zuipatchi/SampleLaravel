# sample_laravel

## 環境構築 (Docker)

1. .envファイルを作成する

```
# cp .env.example .env
```

2. Dockerコンテナを起動

```
# docker compose up
```

初回起動の場合、composer, nodeパッケージは自動にインストールされる。
DBも自動にマイグレーションが実行される。

3. `package.json`が更新された場合、以下のようにパッケージをインストールする。

```
# docker compose exec web bash
/var/www/html # npm install
```

4. 疎通確認
    http://localhost にアクセスして確認する

## キャッシュをクリアする方法

```
# docker compose exec web bash
/var/www/html # php artisan config:clear && php artisan cache:clear && php artisan view:clear
```

## 基本設計
https://drive.google.com/drive/u/0/folders/1yV0OgWrv8y4uPLx7C61kKnF2G5PwICfE

## 使い方
- ユーザー登録をしてログインする
- タスク一覧からタスクを登録してみる -> タスク一覧にタスクが表示される
- タスク一覧に表示されたタスクをクリックしてみる -> タスクの詳細が表示される
- タスク詳細画面から編集や削除を試してみる

## シーダーを使ってマスタデータを登録する方法
```
# docker compose exec web bash
/var/www/html # php artisan db:seed
```