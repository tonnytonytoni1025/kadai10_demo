<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規アカウント作成 - 土地価格相場.com</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            /* 背景: 落ち着いたミルクティー色 */
            background-color: #f5ebe0;
            color: #5a4a42;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            /* 縦並びにする */
            justify-content: space-between;
            /* 上・中・下を均等に離す */
        }

        .register-container {
            background: white;
            border-radius: 16px;
            padding: 50px 40px;
            max-width: 500px;
            width: 100%;
            /* 影: 柔らかいブラウン系 */
            box-shadow: 0 10px 40px rgba(90, 74, 66, 0.1);
        }

        h1 {
            font-size: 24px;
            font-weight: 700;
            color: #5a4a42;
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 2px solid #e8d5c4;
            padding-bottom: 15px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #8b7355;
            /* ブロンズ */
            margin-bottom: 8px;
        }

        /* 必須マーク */
        .required::after {
            content: "必須";
            background: #8b7355;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 8px;
            vertical-align: middle;
        }

        .optional::after {
            content: "任意";
            background: #e0e0e0;
            color: #666;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 8px;
            vertical-align: middle;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="date"],
        select {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s ease;
            background: #fafafa;
            color: #5a4a42;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #8b7355;
            background: white;
            box-shadow: 0 0 0 3px rgba(139, 115, 85, 0.1);
        }

        .helper-text {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #999;
        }

        /* 動的フィールドのスタイル */
        .dynamic-field {
            display: none;
            /* 初期状態は非表示 */
            background: #f8f6f4;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            border-left: 3px solid #8b7355;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            /* グラデーション: 焦げ茶系 */
            background: linear-gradient(135deg, #5a4a42 0%, #4a3b36 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(90, 74, 66, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
        }

        .login-link a {
            color: #8b7355;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
            color: #5a4a42;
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
    </style>
</head>

<body>
    <div class="register-container">
        <h1>新規アカウント作成</h1>

        <form action="user_register_act.php" method="POST">
            <div class="form-group">
                <label class="required">お名前</label>
                <input type="text" name="name" placeholder="例：福岡 太郎" required>
            </div>

            <div class="form-group">
                <label class="required">メールアドレス</label>
                <input type="email" name="email" placeholder="example@email.com" required>
            </div>

            <div class="form-group">
                <label class="required">生年月日</label>
                <input type="date" name="birth_date" required>
                <span class="helper-text">※未成年の方のご利用は保護者の同意が必要です</span>
            </div>

            <div class="form-group">
                <label class="required">ご利用目的</label>
                <select name="user_type" id="userType" required onchange="toggleFields()">
                    <option value="">選択してください</option>
                    <option value="1">自分が住むため</option>
                    <option value="2">親族が住むため</option>
                    <option value="3">事業用・投資用（宅建業者含む）</option>
                    <option value="4">その他</option>
                </select>
            </div>

            <div id="relativeField" class="dynamic-field">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="required">居住予定者の生年月日</label>
                    <input type="date" name="buyer_birth_date">
                    <span class="helper-text">お子様やご両親の生年月日を入力してください</span>
                </div>
            </div>

            <div id="companyField" class="dynamic-field">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="required">会社名・屋号</label>
                    <input type="text" name="company_name" placeholder="例：株式会社〇〇不動産">
                </div>
            </div>

            <div class="form-group">
                <label class="required">ログインID</label>
                <input type="text" name="lid" placeholder="半角英数字" pattern="^[a-zA-Z0-9_]+$" required>
                <span class="helper-text">※半角英数字とアンダーバーのみ使用可能</span>
            </div>

            <div class="form-group">
                <label class="required">パスワード</label>
                <input type="password" name="lpw" placeholder="4文字以上" minlength="4" required>
            </div>

            <div class="form-group">
                <label class="required">パスワード（確認）</label>
                <input type="password" name="lpw_confirm" placeholder="もう一度入力してください" required>
            </div>

            <button type="submit" class="submit-btn">アカウントを作成する</button>
        </form>

        <div class="login-link">
            アカウントをお持ちの方は <a href="login.php">ログイン</a>
        </div>
    </div>

    <script>
        // 利用目的に応じて入力欄を出し分ける関数
        function toggleFields() {
            const userType = document.getElementById('userType').value;
            const relativeField = document.getElementById('relativeField');
            const companyField = document.getElementById('companyField');

            // 一旦すべて隠す
            relativeField.style.display = 'none';
            companyField.style.display = 'none';

            // 必須属性も外す（バリデーションエラー回避のため）
            relativeField.querySelector('input').required = false;
            companyField.querySelector('input').required = false;

            if (userType === '2') {
                // 親族の場合
                relativeField.style.display = 'block';
                relativeField.querySelector('input').required = true;
            } else if (userType === '3') {
                // 事業用の場合
                companyField.style.display = 'block';
                companyField.querySelector('input').required = true;
            }
        }
    </script>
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