<?php
require 'common.php';
// 直接top.phpにも書いてるけど、リンクを見て処理のイメージがつくようにワンクッション入れるイメージ。

$_SESSION = [];
header("Location:top.php");
exit;
