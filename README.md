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