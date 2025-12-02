<?php
require 'common.php';
$_SESSION = [];
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>勤怠アプリホーム</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="text-center mx-auto m-3 fs-4">
    <h1>勤怠管理TOP画面</h1>
    <?php if ($error): ?>
        <p style="color:red;"><?= h($error) ?></p>
    <?php endif; ?>
    <p>仮表示</p>
    <p>スタッフー＞鶴岡雅也：1</p>
    <p>従業員ー＞鶴岡雅也：2</p>
    <form action="auth.php" method="post">
        <p><input type="number" name="id" id="id" maxlength=10 placeholder="スタッフid入力"></p>
        <!-- 今回はサイトレビューのux向上の為autocomplete="off"を外すが、セキュリティ対策の観点から基本はパスワード入力フォームには入れるべき。 -->
        <p><input type="submit" value="確認" class="btn btn-primary"></p>
    </form>
    <p><a href="register.php" class="btn btn-primary ">新規スタッフ登録</a></p>
    <p>※もし自分のIDがわからなくなった場合は、従業員に連絡してください。</p>
</body>

</html>