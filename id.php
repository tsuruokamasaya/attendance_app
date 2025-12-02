<?php
require 'common.php';

$stmt = $pdo->query("SELECT * FROM attendance ORDER BY id DESC LIMIT 1");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$id = $row['id'];
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="text-center mx-auto m-3 fs-4 mt-5">
    <p>あなたのIDは、<span class="text-danger fs-1"><?= $id ?></span>です。以後この番号を使って手続き、処理を行いますので、忘れずメモしてください。</p>
    <p>もし忘れた場合は、従業員に連絡してください。</p>
    <a href="top.php" class="btn btn-primary">topに戻る</a>
</body>

</html>