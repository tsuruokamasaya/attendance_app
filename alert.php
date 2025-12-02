<?php
require 'common.php';
// このページで、前回のアクションとの符号を見て、問題なければpunch.phpに飛ばす
$action = h($_POST['action']); //飛んできた出勤or退勤を獲得
$id = h($_SESSION['id']);
$_SESSION['action'] = $action;


$stmt = $pdo->prepare("SELECT * FROM log WHERE user_id = ? ORDER BY timestamp DESC LIMIT 1");
//SESSIONにあるidを用いて識別し、選択したスタッフのタイムスタンプ最新の行(直近の勤怠)を取得。
$stmt->execute([$id]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row == null) {
    header("Location:punch.php"); //初回の勤怠には前回のlogがないから、そのままpunch.phpに飛ばす
    exit;
}

// 前回の処理とアクションが同じだった場合、警告を出す。最新のlogをfetchで取り出して、今回のアクションと符号を見る
if ($row['log_type'] !== $action) {
    header("Location:punch.php");
    exit;
} else {
    echo "前回{$action}を押したまま、もう一度{$action}を押そうとしていますが、よろしいでしょうか？";
}

?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="text-center mx-auto m-3">
    <p><a href="punch.php" class="btn btn-danger">はい</a></p>
    <p><a href="staff.php" class="btn btn-danger">いいえ</a></p>
</body>

</html>