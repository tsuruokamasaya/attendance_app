<?php
require 'common.php';

$total_time = 0;
$x = null; //勤怠計算の時に、一時的に値を入れる入れもの。
$t = null;

if ($_SESSION['role'] !== 'employee') {
    $_SESSION['error'] = '適切な順序を踏んで、従業員ページにアクセスしていません。';
    header("Location:top.php");
    exit;
}

//id検索時にセッションを更新する
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['check_id'] = $_POST['user_id'] ?? null;
    $_SESSION['check_month'] = $_POST['month'] ?? date('Y-m');
    $total_time = 0;
}
// セッションから値を取得。ページネーションをクリックしても値が持ちまわるように
$id = $_SESSION['check_id'] ?? null;
$month = $_SESSION['check_month'] ?? date('Y-m');

$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage; //1ページ目・・・0番目から　2ページ目・・・10番目から

$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM log WHERE user_id = ?
    AND DATE_FORMAT(timestamp, '%Y-%m')= ?
");
$stmt->execute([$id, $month]);
$total = $stmt->fetchColumn();
$totalPages = ceil($total / $perPage);

// 選択したidのログを、１０件($perPage分)取得する.

$stmt = $pdo->prepare("SELECT * FROM log
    WHERE user_id= :user_id
    AND DATE_FORMAT(timestamp, '%Y-%m')= :month
    ORDER BY timestamp ASC 
    LIMIT :limit OFFSET :offset ");
$stmt->bindValue(':user_id', $id, PDO::PARAM_INT);
$stmt->bindValue(':month', $month, PDO::PARAM_STR);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
if (isset($id)) {
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 月をまたいだ勤怠の処理を行いたい。strtotime関数を使う。
$next_month = date('Y-m', strtotime($month . '-01 +1 month'));

$stmt = $pdo->prepare( //選択した月の翌月の最初のデータを１つだけ取得ーーーーーーーーーーーーーーーーーー
    "SELECT * FROM log WHERE user_id = ? AND DATE_FORMAT(timestamp, '%Y-%m') = ?
    ORDER BY timestamp ASC
    LIMIT 1"
);
if (!empty($id)) {
    $stmt->execute([$id, $next_month]);
    $next_row = $stmt->fetch(PDO::FETCH_ASSOC);
};

//logからデータをとる場合に、検索した月の勤怠がなかったら、名前を表示できないので、ほかの情報は別テーブルから取り出す。
$stmt = $pdo->prepare("SELECT * FROM attendance WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(pdo::FETCH_ASSOC);
$user = $user ?: null;

// 月ごとの勤務時間の合計を出す
$stmt = $pdo->prepare("
SELECT * FROM log WHERE user_id = ? 
AND DATE_FORMAT(timestamp, '%Y-%m') = ?
ORDER BY timestamp ASC");
$stmt->execute([$id, $month]);
$all = $stmt->fetchAll(pdo::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>各スタッフ勤怠確認</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="text-center mx-auto m-3">
    <p><a href="employee.php" class="btn btn-primary">従業員topページ</a></p>
    <p><a href="log_check.php" class="btn btn-primary">全体ログチェックページ</a></p>

    <form action="" method="post">
        id:<input type="number" name="user_id" id="user_id" value="<?= $id ?>" required>　
        月を選択:<input type="month" name="month" value="<?= $month ?>">
        <input type="submit" value="検索">
    </form>
    <P> </P>
    <p>スタッフID：<?= $id ?>　氏名：<?= $user['name'] ?? NULL ?>　月：<?= $month ?></p>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($rows) && !empty($user)): ?>
        <p class="text-danger">その月の勤怠が存在しません。</p>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($rows)): ?>
        <p class="text-danger">入力されたID番号が存在しません。</p>
    <?php endif; ?>

    </p>
    <table class="table table-striped">
        <tr>
            <th>ログ履歴</th>
            <th>時刻</th>
            <th>実働時間(退勤時のみ表示)</th>
        </tr>
        <?php if (isset($rows)): ?>
            <?php foreach ($rows as $r): ?> <!--  この$rowsには、選択した番号のスタッフの勤怠情報が入っている  -->
                <tr>
                    <td><?= h($r['log_type']) ?></td>
                    <td><?= h($r['timestamp']) ?></td>
                    <td>
                        <?php if ($r['log_type'] == 'clock_in') {
                            $x = $r['timestamp'];
                        } else if ($r['log_type'] == 'clock_out' && isset($x)) {
                            $in = strtotime($x);  //$Xに入っているタイムスタンプの文字列を、計算できる数字にする。
                            $out = strtotime($r['timestamp']); //$rに入っているタイムスタンプの文字列を、計算できる数字にする。
                            $time = $out - $in;  //実働時間が求まる。(秒単位)
                            $time_h = floor($time / 3600); //時間に変換する。
                            $time_m = floor(($time % 3600) / 60); //時間に変換した際のあまりの秒を、分に変換する。
                            $time_s = $time % 3600 % 60;
                            echo "{$time_h}時間{$time_m}分{$time_s}秒";
                            $x = null;      //一回引き算したら(合計勤務時間を出したら)リセットする
                            // $total_time = $total_time + $time; //合計勤務時間を取得したい。
                        } else {
                            $x = null;
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>


        <!-- もし翌月に退勤が入ったら -->
        <tr>
            <?php if (!empty($next_row) && $next_row['log_type'] == 'clock_out') : ?>
                <td><?= h($next_row['log_type']) ?></td>
                <td><?= h($next_row['timestamp']) ?></td>

                <td><?php $in = strtotime($x); //$Xに入っているタイムスタンプの文字列を、計算できる数字にする。
                    $out = strtotime($next_row['timestamp']); //$rに入っているタイムスタンプの文字列を、計算できる数字にする。
                    $time = $out - $in; //実働時間が求まる。(秒単位)
                    $time_h = floor($time / 3600); //時間に変換する。
                    $time_m = floor(($time % 3600) / 60); //時間に変換した際のあまりの秒を、分に変換する。
                    $time_s = $time % 3600 % 60;
                    echo "{$time_h}時間{$time_m}分{$time_s}秒";
                    $x = null; //一回引き算したら(合計勤務時間を出したら)リセットする
                    // $total_time = $total_time + $time; //合計勤務時間を取得したい。
                    ?></td>
            <?php endif; ?>
        </tr>

    </table>

    <!-- 全体を取り出して勤務時間を求める(表示はしない) -->
    <?php foreach ($all as $a): ?>
        <?php if ($a['log_type'] == 'clock_in') {
            $t = $a['timestamp'];
        } else if ($a['log_type'] == 'clock_out' && isset($t)) {
            $in = strtotime($t);  //$Xに入っているタイムスタンプの文字列を、計算できる数字にする。
            $out = strtotime($a['timestamp']); //$rに入っているタイムスタンプの文字列を、計算できる数字にする。
            $time = $out - $in;  //実働時間が求まる。(秒単位)
            $time_h = floor($time / 3600); //時間に変換する。
            $time_m = floor(($time % 3600) / 60); //時間に変換した際のあまりの秒を、分に変換する。
            $time_s = $time % 3600 % 60;
            // echo "{$time_h}時間{$time_m}分{$time_s}秒";
            $t = null;      //一回引き算したら(合計勤務時間を出したら)リセットする
            $total_time = $total_time + $time; //合計勤務時間を取得したい。
        } else {
            $t = null;
        }
        ?>

    <?php endforeach ?>


    <p><?= $month ?>月合計勤務時間：
        <?php
        $total_time_h = floor($total_time / 3600);
        $total_time_m = floor(($total_time % 3600) / 60);
        $total_time_s = $total_time % 60;
        echo "{$total_time_h}時間{$total_time_m}分{$total_time_s}秒";
        ?>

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