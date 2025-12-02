<?php
require 'common.php';
$name = $_POST['name'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM attendance WHERE name = :name");

if (isset($name)) {
    $stmt->bindValue(':name', $name, PDO::PARAM_STR);
    $stmt->execute();
    $row = $stmt->fetchAll(pdo::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>従業員id確認</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="text-center mx-auto m-3 fs-4">
    <h1>従業員id確認</h1>
    <p><a href="employee.php" class="btn btn-primary">従業員topページへ戻る</a></p>
    <p>検索</p>
    <form method="post" class="mb-4">
        <input type="text" name="name" id="name" placeholder="名前を入力してください">
        <input type="submit" value="検索">
    </form>

    <?php if (isset($row)): ?>
        <?php foreach ($row as $r): ?>

            <p>氏名:<?= $r['name'] ?>　ID:<?= $r['id'] ?>　生年月日:<?= $r['birth'] ?></p>
        <?php endforeach ?>
    <?php endif; ?>

</body>

</html>