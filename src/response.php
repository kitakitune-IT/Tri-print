<?php
// レスポンスをJSONとして返す設定
header('Content-Type: application/json; charset=utf-8');

// ステータスコードを設定（任意、たとえば200 OKにしておく）
http_response_code(200);

// JSONデータを作成
$response = [
    'status' => 200, // 例として200以外の値を返す
    'message' => 'OK'
];

// JSONとして出力
echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
