<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>サンプルトップページ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', 'ヒラギノ角ゴ ProN', 'Hiragino Kaku Gothic ProN', 'メイリオ', Meiryo, sans-serif;
            background: linear-gradient(120deg, #f0f4f8 0%, #c9e7ff 100%);
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 40px 32px;
            text-align: center;
        }
        h1 {
            color: #2196f3;
            margin-bottom: 16px;
            font-size: 2.4rem;
        }
        p {
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 32px;
        }
        .btn {
            display: inline-block;
            background: #2196f3;
            color: #fff;
            padding: 12px 32px;
            border-radius: 24px;
            text-decoration: none;
            font-size: 1.1rem;
            transition: background 0.2s;
        }
        .btn:hover {
            background: #1769aa;
        }
        .footer {
            margin-top: 40px;
            color: #aaa;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ようこそ！</h1>
        <p>
            これはLaravelのサンプルトップページです。<br>
            プロジェクトのスタートをお手伝いします。
        </p>
        <a href="https://laravel.com/docs" class="btn" target="_blank" rel="noopener">Laravel ドキュメントを見る</a>
        <div class="footer">
            &copy; {{ date('Y') }} サンプルアプリケーション
        </div>
    </div>
</body>
</html>
