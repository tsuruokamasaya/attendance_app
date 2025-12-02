<?php
require 'common.php';

$name = trim(h($_POST['name']) ?? null);
// $birth = trim(h($_POST['birth']) ?? null);
$role = $_POST['role'] ?? null;
$y = (int)($_POST['y'] ?? null);
$m = (int)($_POST['m'] ?? null);
$d = (int)($_POST['d'] ?? null);
if ($m <= 9) {
    $m = '0' . $m;
};

if ($d <= 9) {
    $d = '0' . $d;
};
$birth = $y . '-' . $m . '-' . $d;

try {

    $stmt = $pdo->prepare("INSERT INTO attendance (name,birth,role) VALUES (?,?,?)");
    $stmt->execute([$name, $birth, $role]);

    header('Location:id.php');
    exit;
} catch (PDOException $e) {
    if ($name == null || $role == null) { //いずれかを選択されていなかったら、
        $_SESSION['error'] = '項目を全て選択して下さい';
        header('Location: register.php');
        exit;
    } else {
        // その他のエラーはそのまま表示
        echo "データ取得エラー：" . $e->getMessage();
    }
}
