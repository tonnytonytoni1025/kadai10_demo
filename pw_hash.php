<?php
// パスワードハッシュ化ツール
// 使い方: ブラウザでこのファイルにアクセスするだけ

$passwords = [
    'admin' => 'admin123',  // 管理者用パスワード
    'user'  => 'user123',   // 一般ユーザー用パスワード
];

echo "<h2>パスワードハッシュ生成結果</h2>";
echo "<pre>";

foreach ($passwords as $username => $password) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    echo "【{$username}】\n";
    echo "元パスワード: {$password}\n";
    echo "ハッシュ化: {$hashed}\n\n";
}

echo "</pre>";

echo "<hr>";
echo "<h3>次のステップ:</h3>";
echo "<p>上記のハッシュ化されたパスワードをコピーして、下のINSERT文に貼り付けてください。</p>";
