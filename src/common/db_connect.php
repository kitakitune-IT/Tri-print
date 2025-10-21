<?php
if (!defined('_APP_EXEC')) { die('不正なアクセスです。'); }

date_default_timezone_set('Asia/Tokyo');

$db_host = 'db';
$db_name = 'tri_print_db';
$db_user = 'root';
$db_pass = 'root_password';

$dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";

try {
    // ★ 接続オプションに INIT_COMMAND を戻す
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4' // ★ これを推奨
    ]);

} catch (PDOException $e) {
    header('Content-Type: text/plain; charset=UTF-8', true, 500);
    exit('データベース接続に失敗しました: ' . $e->getMessage());
}
