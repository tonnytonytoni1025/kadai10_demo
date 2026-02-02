<?php
// ========================================
// 共通関数ファイル
// ========================================

// XSS対策（echoする場所で使用）
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// DB接続
function db_conn()
{
    // env.phpの変数をグローバルスコープから取得
    global $db_name, $db_id, $db_pw, $db_host;

    // まだ定義されていない場合のみenv.phpを読み込む
    if (!isset($db_name)) {
        require_once('env.php');
    }

    try {
        $pdo = new PDO(
            'mysql:dbname=' . $db_name . ';charset=utf8;host=' . $db_host,
            $db_id,
            $db_pw
        );
        return $pdo;
    } catch (PDOException $e) {
        exit('DB Connection Error:' . $e->getMessage());
    }
}

// SQLエラー表示
function sql_error($stmt)
{
    $error = $stmt->errorInfo();
    exit("SQLError:" . $error[2]);
}

// リダイレクト
function redirect($file_name)
{
    header("Location: " . $file_name);
    exit();
}

// セッションチェック
function sschk()
{
    if (!isset($_SESSION["chk_ssid"]) || $_SESSION["chk_ssid"] != session_id()) {
?>
        <!DOCTYPE html>
        <html lang="ja">

        <head>
            <meta charset="UTF-8">
            <title>ログインが必要です</title>
            <link rel="stylesheet" href="style.css">
            <style>
                .error-wrapper {
                    max-width: 500px;
                    margin: 100px auto;
                    padding: 30px;
                    background-color: #fff3cd;
                    border: 2px solid #ffc107;
                    border-radius: 10px;
                    text-align: center;
                }

                .error-wrapper h2 {
                    color: #856404;
                    margin-bottom: 20px;
                }

                .error-wrapper p {
                    margin-bottom: 20px;
                    font-size: 16px;
                }

                .error-wrapper a {
                    display: inline-block;
                    padding: 12px 30px;
                    background-color: #4CAF50;
                    color: white;
                    text-decoration: none;
                    border-radius: 5px;
                    font-size: 16px;
                }

                .error-wrapper a:hover {
                    background-color: #45a049;
                }
            </style>
        </head>

        <body>
            <h1 class="title">一国一城の主の旅</h1>
            <hr>

            <div class="error-wrapper">
                <h2>🔒 ログインが必要です</h2>
                <p>この機能を使うにはログインしてください。</p>
                <a href="login.php">ログイン画面へ移動</a>
            </div>
        </body>

        </html>
<?php
        exit();
    }

    // ログイン済みの場合は続行
    session_regenerate_id(true);
    $_SESSION["chk_ssid"] = session_id();
}
