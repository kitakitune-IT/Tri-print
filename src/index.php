<?php
header('Content-Type: text/html; charset=UTF-8');
define('_APP_EXEC', true);
require_once 'common/db_connect.php';
/**
 * このアプリケーションの全てのアクセスの入り口
 */

// DB接続ファイルを読み込む
require_once 'common/db_connect.php';

// --- ロジック部分 ---
// 1. 読み込むJSファイルを管理する配列を準備
$js_files = [];
$page_to_load = ''; // 読み込むページファイルを保存する変数

// 2. ルーティング処理
$request_uri = $_SERVER['REQUEST_URI'];
$path = ltrim($request_uri, '/');
$segments = explode('/', $path);
$page_segment = $segments[0] ?? ''; 

switch ($page_segment) {
    case 'debug_charset': // ★ この3行を追加
        $page_to_load = 'debug_charset.php';
        break;
    case '':
    case 'top':
        $page_to_load = 'pages/home.php';
        // JSは不要
        break;

    case 'article':
        $article_id = $segments[1] ?? null;
        $page_to_load = 'pages/article.php';
        // JSは不要 (今のところ)
        break;
    
    default:
        http_response_code(404);
        $page_to_load = 'pages/404.php';
        $js_files[] = '/assets/js/debug.js'; // 404ページ用のJS
        break;
}
// --- ロジック部分ここまで ---


// --- 表示部分 ---

// 3. 共通ヘッダーを読み込む
require_once 'common/header.php';

// 4. ロジック部分で決定したページの本体を読み込む
if (file_exists($page_to_load)) {
    require $page_to_load;
}

// 5. 共通フッターを読み込む
require_once 'common/footer.php';