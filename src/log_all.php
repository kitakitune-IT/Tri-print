<?php
// ログファイル名を指定
$log_file = 'log.txt'; // 既存のlog.txtに追記します

// --------------------------------------------------
// 記録する情報
// --------------------------------------------------

// 日時
$entry = "[" . date('Y-m-d H:i:s') . "] \n";

// 1. リクエスト元IP (★最重要: これがVMのIPならSSRF確定)
$entry .= "REMOTE_ADDR: " . $_SERVER['REMOTE_ADDR'] . "\n";

// 2. リクエストメソッド (GET, POST, PUT, etc.)
$entry .= "METHOD: " . $_SERVER['REQUEST_METHOD'] . "\n";

// 3. リクエストURI (パラメータ含む)
$entry .= "URI: " . $_SERVER['REQUEST_URI'] . "\n";

// 4. POSTデータ (もしあれば)
$post_data = file_get_contents('php://input');
$entry .= "POST_BODY: " . ($post_data ? $post_data : 'N/A') . "\n";

// 5. ユーザーエージェント
$entry .= "USER_AGENT: " . $_SERVER['HTTP_USER_AGENT'] . "\n";

$entry .= "----------------------------------------\n\n";

// --------------------------------------------------
// ログファイルに追記
// --------------------------------------------------
file_put_contents($log_file, $entry, FILE_APPEND);

// 攻撃元（VM）には正常な応答を返し、痕跡を残さない
header('HTTP/1.1 200 OK');
echo "OK";
?>