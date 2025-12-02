<?php
require 'common.php';
$e = $_SESSION['e'] ?? null;

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage; //1ページ目・・・0番目から　2ページ目・・・10番目から

$stmt = $pdo->query("SELECT COUNT(*) FROM report");
$total = $stmt->fetchColumn();
$totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare("SELECT * FROM report ORDER BY id DESC LIMIT :limit OFFSET :offset ");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>従業員用日報管理画面</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <style>
        .name {
            font-size: 2rem;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
    </style>
</head>

<body class="text-center mx-auto p-4 ">
    <h1 class="mt-3 mb-5">日報管理画面</h1>
    <div class="grid">
        <div><?php if (!empty($e)): ?>
                <p class="text-danger"><?= h($e) ?></p>
            <?php endif; ?>
            <p><span class="name"><?= $_SESSION['name'] ?></span>としてログイン中</p>
            <p><a href="employee.php" class="btn btn-primary">従業員ページtopに戻る</a></p>
            <form action="report_insert.php" method="post" class="">
                <p><label for="report">日報</p>
                <textarea name="report" id="report" required class="form-control mb-3" style="height: 150px;">

                </textarea></label>
                <input type="submit" value="送信" class="btn btn-primary mb-3">
            </form>
        </div>

        <div>
            <!-- ここで取得した日報を掲示板のような形で閲覧可能にする -->
            <?php foreach ($reports as $r): ?>
                <div class=" border">
                    <p>ユーザーID:<?= $r['user_id'] ?>　<?= $r['name'] ?>　
                        <?= $r['timestamp'] ?>
                    </p>
                    <p class="px-5"><?= $r['report'] ?></p>
                </div>
            <?php endforeach; ?>

            <nav aria-label="ページネーション">
                <ul class="pagination justify-content-center mt-1">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    </div>


</body>

</html>