<?php
require 'common.php';

$user_id = h($_SESSION['id']) ?? null;
$report = trim(h($_POST['report'])) ?? '';
$name = h($_SESSION['name']) ?? null;
$_SESSION['e'] = null;
// 投稿ページに飛んできた時点で、本人の名前がsession nameに入っているから、それを使う。

if ($report == '　' || $report == '') {
    $_SESSION['e'] = '空白のまま送信しています。';
    header("Location:report.php");
    exit;
}

$stmt = $pdo->prepare("INSERT INTO report (user_id,name,report,timestamp) VALUES (:user_id,:name,:report,CURRENT_TIMESTAMP)");
// SQLインジェクション対策
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':report', $report, PDO::PARAM_STR);
$stmt->execute();
header("Location:report.php");
