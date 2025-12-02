<?php
require 'common.php';
$id = h($_POST['id']) ?? null;

try {
    // 入力されたidがあっているかの確認
    $stmt = $pdo->prepare("SELECT * FROM attendance WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {         //ここでスタッフor従業員を振り分けて、処理を行う。
        if ($user['role'] == 'staff') {
            $_SESSION['role'] = 'staff';
            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            header('Location:staff.php'); //もしパスワードがあってて、登録者のroleがスタッフだったら、専用ページに飛ばして、
            // セッションにroleとIDを記憶させる。勤怠時に名前も欲しいので、取得しておく。
            exit;
        } else {
            $_SESSION['role'] = 'employee';
            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            header('Location:employee.php'); //上の処理を突破した時点で、従業員確定だから、専用ページに飛ばして、
            // セッションに従業員とIDを記憶させる。日報サイトで名前を使いたいのでここで取得しておく。
            exit;
        }
    }
} catch (PDOException $e) {
    echo "データ取得エラー：" . $e->getMessage();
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
    <p>指定された値を入力してください。</p>
    <p><a href="top.php" class="btn btn-primary">topへ戻る</a></p>
</body>

</html>