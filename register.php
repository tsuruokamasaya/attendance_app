<?php
require 'common.php';

?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規スタッフ登録</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="text-center mx-auto m-3 fs-4">
    <h1>新規スタッフ登録画面</h1>
    <?php if (!empty($_SESSION['error'])): ?>
        <p style="color:red;">
            <?= h($_SESSION['error']) ?>
        </p>
        <?php unset($_SESSION['error']); // 一度表示したら消す 
        ?>
    <?php endif; ?>

    <form action="register_done.php" method="post">
        <p>
            <label for="name">名前：
                <input type="text" name="name" id="name" maxlength="10" required>
            </label>
        </p>

        <p>生年月日</p>
        西暦<select name="y" id="y">
            <?php for ($y = date('Y') - 100; $y <= date('Y') - 20; $y++) : ?>
                <option value="<?= $y ?>"><?= $y ?></option>
            <?php endfor; ?>
        </select>年

        <select name="m" id="m">
            <?php for ($m = 1; $m <= 12; $m++) : ?>
                <option value="<?= $m ?>"><?= $m ?></option>
            <?php endfor; ?>
        </select>月

        <select name="d" id="d" class="mb-3">
            <?php for ($d = 1; $d <= 31; $d++) : ?>
                <option value="<?= $d ?>"><?= $d ?></option>
            <?php endfor; ?>
        </select>日

        <p>役割</p>
        <label>
            <span>従業員</span><input type="radio" name="role" value="employee" required>　　
        </label>

        <label>
            <span>スタッフ(アルバイト含む)</span><input type="radio" name="role" value="staff" required>
        </label>

        <p><input type="submit" value="登録" class="btn btn-danger mt-4"></p>
    </form>
    <p"><a href="top.php" class="btn btn-primary">topに戻る</a></p>
</body>

</html>