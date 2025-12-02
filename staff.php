<?php
require 'common.php';
$user_id = h($_SESSION['id']);
//不正ログインに対してtopに飛ばす
if (!isset($_SESSION['id'])) {
    $_SESSION['error'] = '適切な手順を踏んでログインしてください。';
    header("Location:top.php");
    exit;
};


// スタッフの前回の勤怠を取得して、もしなければor前回が退勤ならー＞出勤ボタンを強く表示
// else->退勤を表示
$stmt = $pdo->prepare("SELECT * FROM log WHERE user_id = ? ORDER BY timestamp DESC");
$stmt->execute([$user_id]);
$log = $stmt->fetch(PDO::FETCH_ASSOC);  //直近の勤怠情報を取得。$logに入れる
$x = $log['log_type'] ?? 'clock_out';


?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>スタッフ用勤怠画面</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <style>
        /* エラー出てるけどsubrime textでは問題なく動作したので続行 */
        .<?php echo $x ?> {
            background-color: #00000081;
        }

        .name {
            font-size: 2rem;
        }
    </style>
</head>

<body class="text-center mx-auto m-3 fs-4">
    <h1>勤怠入力画面（スタッフ用）</h1>
    <p>現在<span class="name"><?= $_SESSION['name'] ?></span>としてログイン中</p>
    <div id="clock"></div> <!--今の時間をｊｓで取得して、textcontentで書き換えれば、リアルタイムで時計が動く -->
    <form action="alert.php" method="post">
        <!-- ここで出勤か退勤かをvalueで飛ばす -->
        <input type="submit" name="action" id="action" value="clock_in" class="btn btn-primary fs-3 clock_in m-3">
        <input type="submit" name="action" id="action" value="clock_out" class="btn btn-primary fs-3 clock_out m-2">
    </form>
    <p><a href="session_reset.php" class="btn btn-primary">topに戻る</a></p>


    <script>
        // リアルタイムの時間を取得して、上で定義したclockにtextcontentで書き換える
        function pad(n) {
            return n.toString().padStart(2, '0');
        } 
        function updateClock() {
            const d = new Date(); //現在の時刻を取得するメソッド。ここから細分化して取得して表示する。
            const y = d.getFullYear(); //年
            const m = pad(d.getMonth() + 1); //月。月は0～11で帰ってくるので、1を足す
            const day = pad(d.getDate()); //日
            const hh = pad(d.getHours()); //何時
            const mm = pad(d.getMinutes()); //何分
            const ss = pad(d.getSeconds()); //何秒

            document.getElementById('clock').textContent = //ここで、取得した時間を書き換える処理
                `${y}-${m}-${day} ${hh}:${mm}:${ss}`;
        }

        updateClock(); // 初回表示
        setInterval(updateClock, 1000); // 1秒ごとに更新。setinrervalは、第一引数の処理を、第二引数のミリ秒単位で行う。
    </script>
</body>

</html>