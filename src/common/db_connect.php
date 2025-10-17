<?php
if (!defined('_APP_EXEC')) { die('不正なアクセスです。'); }

// .envファイルから環境変数を読み込む (より安全な方法)
// require_once __DIR__ . '/vendor/autoload.php';
// $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..'); // srcフォルダの一個上
// $dotenv->load();

// docker-compose.ymlで設定した値
$db_host = 'db'; // サービス名
$db_name = 'tri_print_db';
$db_user = 'root';
$db_pass = 'root_password'; // docker-compose.ymlで設定したパスワード

$dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";

try {
    // PDOインスタンスを作成
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // 接続失敗時はエラーメッセージを表示して終了
    header('Content-Type: text/plain; charset=UTF-8', true, 500);
    exit('データベース接続に失敗しました: ' . $e->getMessage());
}