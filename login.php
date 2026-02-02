<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            /* 変更: 紫グラデーション → 落ち着いたベージュ */
            background-color: #f5ebe0;
            color: #5a4a42;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            /* 縦並びにする */
            justify-content: space-between;
            /* 上・中・下を均等に離す */
        }

        .login-container {
            background: white;
            border-radius: 16px;
            padding: 60px 50px;
            max-width: 400px;
            width: 100%;
            /* 変更: 影を少し柔らかく */
            box-shadow: 0 10px 40px rgba(90, 74, 66, 0.1);
        }

        h1 {
            font-size: 28px;
            font-weight: 600;
            /* 変更: 文字色を焦げ茶に */
            color: #5a4a42;
            margin-bottom: 40px;
            text-align: center;
            letter-spacing: -0.5px;
        }

        .form-group {
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            /* 変更: ラベル色 */
            color: #8b7355;
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s ease;
            background: #fafafa;
            color: #5a4a42;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            /* 変更: フォーカス時の枠線をブロンズに */
            border-color: #8b7355;
            background: white;
            box-shadow: 0 0 0 3px rgba(139, 115, 85, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            /* 変更: ボタンを紫グラデ → 焦げ茶のグラデーションに */
            background: linear-gradient(135deg, #5a4a42 0%, #4a3b36 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(90, 74, 66, 0.3);
        }

        .divider span {
            background: white;
            padding: 0 15px;
            font-size: 12px;
            color: #999;
        }

        .register-link {
            text-align: center;
            margin-top: 30px;
        }

        .register-link a {
            /* 変更: リンク色をブロンズに */
            color: #8b7355;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .register-link a:hover {
            color: #5a4a42;
            text-decoration: underline;
        }

        .test-info {
            margin-top: 30px;
            padding: 20px;
            background: #f8f6f4;
            border-radius: 8px;
            font-size: 13px;
            color: #8b7355;
            line-height: 1.6;
        }

        /* 共通フッターのデザイン */
        .site-footer {
            width: 100%;
            background: #5a4a42;
            /* 焦げ茶 */
            color: #f5ebe0;
            /* ベージュ */
            padding: 20px 0;
            text-align: center;
            margin-top: auto;
            /* 画面下部に押し下げる */
        }

        .footer-content {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .footer-link {
            color: #f5ebe0;
            text-decoration: none;
            font-size: 14px;
            transition: opacity 0.3s;
        }

        .footer-link:hover {
            opacity: 0.7;
            text-decoration: underline;
        }

        .copyright {
            font-size: 12px;
            opacity: 0.6;
        }

        /* レスポンシブ対応 */
        @media (max-width: 600px) {
            .footer-content {
                flex-direction: column;
                gap: 15px;
            }
        }

        /* スマホ対応などはそのまま維持 */
    </style>
</head>

<body>
    <div class="login-container">
        <h1>ログイン</h1>

        <form action="login_act.php" method="POST">
            <div class="form-group">
                <label>ログインID</label>
                <input type="text" name="lid" placeholder="test1" required autofocus>
            </div>

            <div class="form-group">
                <label>パスワード</label>
                <input type="password" name="lpw" placeholder="••••••••" required>
            </div>

            <button type="submit" class="submit-btn">ログイン</button>
        </form>

        <div class="divider">
            <span>または</span>
        </div>

        <div class="register-link">
            <a href="user_register.php">新規アカウント作成</a>
        </div>

        <div class="test-info">
            <strong>テスト用アカウント</strong><br>
            管理者: test1 / test1<br>
            一般: test2 / test2
        </div>
    </div>
    <footer class="site-footer">
        <div class="footer-content">
            <a href="index.php" class="footer-link">🏠 トップページ</a>

            <a href="#" class="footer-link">利用規約</a>
            <a href="#" class="footer-link">プライバシーポリシー</a>
        </div>
        <p class="copyright">© 2026 土地価格相場.com All rights reserved.</p>
    </footer>
</body>

</html>