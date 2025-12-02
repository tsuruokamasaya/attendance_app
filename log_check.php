<?php
require 'common.php';

if ($_SESSION['role'] !== 'employee') {
    $_SESSION['error'] = '適切な順序を踏んで、従業員ページにアクセスしていません。';
    header("Location:top.php");
    exit;
}

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1)); //1よりも下の値にならないように
$offset = ($page - 1) * $perPage; //1ページ目・・・0番目から　2ページ目・・・10番目から
$month = $_GET['month'] ?? date('Y-m');                       //後から月を選択した時の入れ物(初期値は当月の値)

$stmt = $pdo->prepare("SELECT COUNT(*) FROM log WHERE DATE_FORMAT(timestamp,'%Y-%m') = :month ");
$stmt->bindValue(':month', $month, PDO::PARAM_STR);
$stmt->execute();
$total = $stmt->fetchColumn();
$totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare(
    "SELECT * FROM log WHERE DATE_FORMAT(timestamp,'%Y-%m') = :month 
    ORDER BY id DESC LIMIT :limit OFFSET :offset "
);
$stmt->bindValue(':month', $month, PDO::PARAM_STR);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$log = $stmt->fetchAll(PDO::FETCH_ASSOC);
$x = [];

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>スタッフ勤怠ログ確認画面</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="text-center mx-auto m-3">
    <h1>全体月ごと勤怠確認(最新順)</h1>
    <p><a href="only_log_check.php" class="btn btn-primary">各従業員の月ごとの勤務時間を確認する</a></p>
    <p><a href="employee.php" class="btn btn-primary">従業員topページ</a></p>
    <form action="" method="get" class="mb-3">
        <input type="month" name="month" id="month" value="<?= $month ?>">
        <input type="submit" value="検索">
    </form>
    <table class="table table-striped mb-5">
        <tr>
            <th>スタッフid</th>
            <th>氏名</th>
            <th>ログ履歴</th>
            <th>時刻</th>
        </tr>

        <?php foreach ($log as $l): ?>
            <?php if ($l['log_type'] == 'clock_in') {
                $x[$l['user_id']] = $l;  //idごとに分けてログを保存。呼び出すときは、どのidかも書く必要がある。
            }
            ?>
            <tr>
                <td><?= h($l['user_id']) ?></td>
                <td><?= h($l['name']) ?></td>
                <td><?= h($l['log_type']) ?></td>
                <td><?= h($l['timestamp']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <nav aria-label="ページネーション">
        <ul class="pagination justify-content-center mt-1">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</body>

</html>