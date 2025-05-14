# sample_laravel

#環境構築 (Docker)

1. .envファイルを作成する
    cp .env.example .env

2. パッケージのインストール
    ./vendor/bin/sail composer install
    ./vendor/bin/sail npm install

3. アプリキーを生成
    ./vendor/bin/sail artisan key:generate

4. データベースのマイグレージョン
    ./vendor/bin/sail artisan migrate

5. Dockerコンテナを起動
    ./vendor/bin/sail up -d

6. 疎通確認
    http://localhost にアクセスして確認する