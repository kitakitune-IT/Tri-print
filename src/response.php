<?php
header('Content-Type: application/json; charset=utf-8');

// === ここから追加 ===

// ログファイルのパス (このファイルと同一ディレクトリ)
$logFile = __DIR__ . '/log.txt';

// 収集するリクエスト情報
$logData = [
    'timestamp' => date('Y-m-d H:i:s T'), // リクエスト日時とタイムゾーン
    'remote_addr' => $_SERVER['REMOTE_ADDR'] ?? null, // IPアドレス
    'remote_port' => $_SERVER['REMOTE_PORT'] ?? null, // ポート
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null, // ユーザーエージェント
    'request_method' => $_SERVER['REQUEST_METHOD'] ?? null, // メソッド (GET, POSTなど)
    'request_uri' => $_SERVER['REQUEST_URI'] ?? null, // URI (クエリ含む)
    'query_params' => $_GET, // GETパラメータ
    'referer' => $_SERVER['HTTP_REFERER'] ?? null, // リファラ (どこから来たか)
];

// POSTデータや生のJSONリクエストボディを取得
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'PATCH') {
    $logData['post_params'] = $_POST;
    // php://input から生のリクエストボディを取得
    // (JSONペイロードやXMLなど、$_POSTにパースされないデータ用)
    $logData['raw_body'] = file_get_contents('php://input');
}

// 全てのHTTPヘッダーを取得
// (環境によっては getallheaders() が使えない場合があるためフォールバック)
if (function_exists('getallheaders')) {
    $logData['headers'] = getallheaders();
} else {
    $headers = [];
    foreach ($_SERVER as $name => $value) {
        if (strpos($name, 'HTTP_') === 0) {
            $headerName = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
            $headers[$headerName] = $value;
        }
    }
    $logData['headers'] = $headers;
}

// ログデータをJSON形式に変換 (人間が読みやすいようにフォーマット)
$logEntry = json_encode($logData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

// ログファイルに追記 (排他ロックをかけて書き込む)
// 各ログエントリが区別しやすいように区切り線を追加
$logContent = "--- [Request Log Start: " . $logData['timestamp'] . "] ---" . PHP_EOL;
$logContent .= $logEntry . PHP_EOL;
$logContent .= "--- [Request Log End] ---" . PHP_EOL . PHP_EOL;

file_put_contents($logFile, $logContent, FILE_APPEND | LOCK_EX);

// === ここまで追加 ===


http_response_code(200);

$response = [
    'status' => 200,
    'message' => 'OK'
];

// JSONとして出力
echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

// 元のコードにあった不要な } は削除しました
?>