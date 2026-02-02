<?php
// 1. POST値取得
$name           = $_POST["name"] ?? '';
$lid            = $_POST["lid"] ?? '';
$lpw            = $_POST["lpw"] ?? '';
$lpw_confirm    = $_POST["lpw_confirm"] ?? '';
$user_type      = $_POST["user_type"] ?? '';
$email          = $_POST["email"] ?? '';
$birth_date     = $_POST["birth_date"] ?? '';
$buyer_birth_date = $_POST["buyer_birth_date"] ?? ''; // 親族の場合のみ
$company_name   = $_POST["company_name"] ?? ''; // 宅建業者の場合のみ

// 2. バリデーション
$errors = [];

// 基本情報チェック
if (empty($name)) {
    $errors[] = "名前を入力してください";
}

if (empty($lid)) {
    $errors[] = "ログインIDを入力してください";
} elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $lid)) {
    $errors[] = "ログインIDは半角英数字とアンダースコアのみで入力してください";
}

if (empty($lpw)) {
    $errors[] = "パスワードを入力してください";
} elseif (strlen($lpw) < 4) {
    $errors[] = "パスワードは4文字以上で入力してください";
}

if ($lpw !== $lpw_confirm) {
    $errors[] = "パスワードが一致しません";
}

if (empty($user_type)) {
    $errors[] = "ご利用目的を選択してください";
}

// ユーザー属性ごとのバリデーション
if (!empty($user_type)) {
    if (in_array($user_type, ['1', '2', '3', '4'])) {
        // 全員共通：メールアドレスと生年月日
        if (empty($email)) {
            $errors[] = "メールアドレスを入力してください";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "有効なメールアドレスを入力してください";
        }

        if (empty($birth_date)) {
            $errors[] = "生年月日を入力してください";
        }

        // 親族の場合：購入検討者の生年月日
        if ($user_type === '2' && empty($buyer_birth_date)) {
            $errors[] = "購入検討者（お子様など）の生年月日を入力してください";
        }

        // 宅建業者の場合：会社名
        if ($user_type === '3' && empty($company_name)) {
            $errors[] = "勤務先（社名）を入力してください";
        }
    }
}

// エラーがあれば表示して終了
if (!empty($errors)) {
    echo "<!DOCTYPE html>";
    echo "<html lang='ja'>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<title>登録エラー</title>";
    echo "<style>";
    echo "body { font-family: sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }";
    echo ".error-box { background: #fff3cd; border: 1px solid #ffc107; padding: 20px; border-radius: 8px; }";
    echo "h2 { color: #856404; }";
    echo "ul { color: #856404; }";
    echo "a { display: inline-block; margin-top: 20px; color: #667eea; text-decoration: none; }";
    echo "</style>";
    echo "</head>";
    echo "<body>";
    echo "<div class='error-box'>";
    echo "<h2>❌ 入力エラー</h2>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error, ENT_QUOTES) . "</li>";
    }
    echo "</ul>";
    echo "<a href='user_register.php'>← 戻る</a>";
    echo "</div>";
    echo "</body>";
    echo "</html>";
    exit();
}

// 3. DB接続
include("funcs.php");
$pdo = db_conn();

// 4. 同じログインIDが存在しないかチェック
$stmt = $pdo->prepare("SELECT * FROM gs_user_table WHERE lid=:lid");
$stmt->bindValue(':lid', $lid, PDO::PARAM_STR);
$stmt->execute();
$existing_user = $stmt->fetch();

if ($existing_user) {
    echo "<!DOCTYPE html>";
    echo "<html lang='ja'>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<title>登録エラー</title>";
    echo "<style>";
    echo "body { font-family: sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }";
    echo ".error-box { background: #fff3cd; border: 1px solid #ffc107; padding: 20px; border-radius: 8px; }";
    echo "h2 { color: #856404; }";
    echo "a { display: inline-block; margin-top: 20px; color: #667eea; text-decoration: none; }";
    echo "</style>";
    echo "</head>";
    echo "<body>";
    echo "<div class='error-box'>";
    echo "<h2>❌ 登録エラー</h2>";
    echo "<p>このログインIDは既に使用されています。</p>";
    echo "<a href='user_register.php'>← 戻る</a>";
    echo "</div>";
    echo "</body>";
    echo "</html>";
    exit();
}

// 5. パスワードをハッシュ化
$lpw_hash = password_hash($lpw, PASSWORD_DEFAULT);

// 6. データ登録SQL作成
$stmt = $pdo->prepare("
    INSERT INTO gs_user_table(
        name, lid, lpw, kanri_flg, life_flg, 
        user_type, email, birth_date, buyer_birth_date, company_name
    ) VALUES(
        :name, :lid, :lpw, 0, 0, 
        :user_type, :email, :birth_date, :buyer_birth_date, :company_name
    )
");

$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':lid', $lid, PDO::PARAM_STR);
$stmt->bindValue(':lpw', $lpw_hash, PDO::PARAM_STR);
$stmt->bindValue(':user_type', $user_type, PDO::PARAM_INT);
$stmt->bindValue(':email', $email, PDO::PARAM_STR);
$stmt->bindValue(':birth_date', $birth_date, PDO::PARAM_STR);
$stmt->bindValue(':buyer_birth_date', $buyer_birth_date ? $buyer_birth_date : null, PDO::PARAM_STR);
$stmt->bindValue(':company_name', $company_name ? $company_name : null, PDO::PARAM_STR);

$status = $stmt->execute();

// 7. データ登録処理後
if ($status == false) {
    sql_error($stmt);
} else {
    // 登録成功
?>
    <!DOCTYPE html>
    <html lang="ja">

    <head>
        <meta charset="UTF-8">
        <title>登録完了 - 土地価格相場.com</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                /* 背景色変更 */
                background-color: #f5ebe0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .success-container {
                background: white;
                border-radius: 16px;
                padding: 50px 40px;
                max-width: 500px;
                width: 100%;
                text-align: center;
                box-shadow: 0 20px 60px rgba(90, 74, 66, 0.1);
                /* 影を茶系に */
            }

            .success-icon {
                font-size: 60px;
                margin-bottom: 20px;
            }

            h2 {
                font-size: 26px;
                color: #5a4a42;
                /* 焦げ茶 */
                margin-bottom: 15px;
                font-weight: 600;
            }

            p {
                color: #8b7355;
                /* ブロンズ */
                font-size: 15px;
                line-height: 1.6;
                margin-bottom: 30px;
            }

            .login-btn {
                display: inline-block;
                padding: 16px 40px;
                /* ボタン色変更 */
                background: #5a4a42;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .login-btn:hover {
                background: #4a3a32;
                transform: translateY(-2px);
            }
        </style>
    </head>

    <body>
        <div class="success-container">
            <div class="success-icon">✅</div>
            <h2>登録完了！</h2>
            <p>アカウントの登録が完了しました。<br>ログインIDとパスワードでログインしてください。</p>
            <a href="login.php" class="login-btn">ログイン画面へ</a>
        </div>
    </body>

    </html>
<?php
}
?>