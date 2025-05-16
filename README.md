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