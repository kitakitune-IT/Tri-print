<?php
// ヘッダーなどを読み込む
require_once 'common/header.php';

// 1. アクセスされたURLのパスを取得
$request_uri = $_SERVER['REQUEST_URI'];
// URLの先頭のスラッシュを削除
$path = ltrim($request_uri, '/');
// パスをスラッシュで分割して配列にする
$segments = explode('/', $path);

// 2. パスに応じて処理を振り分ける（ルーティング）
$page = $segments[0]; // 'article' などを取得

switch ($page) {
    case '':
    case 'top':
        // http://example.com/ or /top の場合
        require 'pages/top.php';
        break;

    case 'article':
        // http://example.com/article/123 の場合
        $article_id = $segments[1] ?? null; // '123' を取得
        require 'pages/article.php';
        break;

    case 'login':
        // http://example.com/login の場合
        require 'pages/login.php';
        break;
    
    default:
        // 該当しない場合は404ページを表示
        http_response_code(404);
        require 'pages/404.php';
        break;
}

// フッターなどを読み込む
require_once 'common/footer.php';
