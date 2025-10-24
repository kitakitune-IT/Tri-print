<?php
// VM (Site A) からのクロスドメインリクエストを許可する
header('Access-Control-Allow-Origin: 192.168.147.128');

// --- ここから変更 ---

// Cookieが送られてきたか？
if (isset($_GET['c'])) {
    
    // Cookieを画面に表示する
    echo "<h1>以下のCookie情報を受信しました:</h1>";
    echo "<pre>";
    // XSS対策でhtmlspecialcharsを使うのが普通だが、
    // 今回は検証用なので、あえてそのまま表示する
    print_r($_GET['c']);
    echo "</pre>";

} else {
    echo "<h1>Cookieリスナー</h1>";
    echo "<p>VMからのCookie送信を待機中です...</p>";
}
?>