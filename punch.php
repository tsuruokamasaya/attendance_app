<?php
require 'common.php';
$id = $_SESSION['id'] ?? null;
$name = $_SESSION['name'] ?? null;
$action = $_SESSION['action'] ?? null; //出勤or退勤を取得
$role = $_SESSION['role'] ?? null;


$stmt = $pdo->prepare("INSERT INTO log (user_id,name,log_type,timestamp) VALUES (?,?,?,CURRENT_TIMESTAMP)");
if ($id) {   //SESSIONを空にしないとリロードした時に再度INSERTされるので、SESSIONを空にしてリロード対策
    $stmt->execute([$id, $name, $action,]);
    $_SESSION = [];
    echo '勤怠完了しました。';
} else {
    echo '勤怠完了しました。'; //リロードしても、同じメッセージが画面に出るように
};


?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="text-center mx-auto m-5 js-4">
    <p><a href="session_reset.php" class="btn btn-primary mt-5">topに戻る</a></p>
</body>

</html>