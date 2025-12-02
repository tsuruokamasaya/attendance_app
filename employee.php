<?php
require 'common.php';
$_SESSION['check_id'] = null;
$_SESSION['check_month'] = null;
$role = h($_SESSION['role']);


if ($role !== 'employee') {
    $_SESSION['error'] = '適切な順序を踏んで、従業員ページにアクセスしていません。';
    header("Location:top.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>従業員用管理画面</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="text-center mx-auto m-3 fs-4">
    <h1>従業員用管理画面</h1>
    <p><?= $_SESSION['name'] ?>としてログイン</p>
    <p><a href="log_check.php" class="btn btn-primary">スタッフの勤怠ログ確認</a></p>
    <p><a href="id_check.php" class="btn btn-primary">スタッフのID番号確認</a></p>
    <p><a href="report.php" class="btn btn-primary">日報</a></p>
    <p><a href="session_reset.php" class="btn btn-primary">topページに戻る</a></p>
</body>

</html>