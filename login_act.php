<?php
// 最初にSESSIONを開始！
session_start();

// POST値取得
$lid = $_POST["lid"];
$lpw = $_POST["lpw"];

// 1. DB接続
include("funcs.php");
$pdo = db_conn();

// 2. データ取得SQL作成
// PasswordがHash化されているので、条件はlidのみ
// life_flg=0 は「使用中のユーザー」という条件
$stmt = $pdo->prepare("SELECT * FROM gs_user_table WHERE lid=:lid AND life_flg=0");
$stmt->bindValue(':lid', $lid, PDO::PARAM_STR);
$status = $stmt->execute();

// 3. SQL実行時にエラーがある場合STOP
if ($status == false) {
    sql_error($stmt);
}

// 4. 抽出データを取得
$val = $stmt->fetch();

// 5. 該当レコードがあればSESSIONに値を代入
// 入力したPasswordと暗号化されたPasswordを比較
if ($val && password_verify($lpw, $val["lpw"])) {
    // Login成功時
    $_SESSION["chk_ssid"]  = session_id();
    $_SESSION["kanri_flg"] = $val['kanri_flg'];
    $_SESSION["name"]      = $val['name'];

    // map.phpへリダイレクト
    redirect("map.php");
} else {
    // Login失敗時
    redirect("login.php");
}

exit();
