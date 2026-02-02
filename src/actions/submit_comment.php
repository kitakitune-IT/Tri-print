<?php
// actions/submit_comment.php
define('_APP_EXEC', true);
require_once __DIR__ . '/../common/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die('不正なアクセスです。'); }

// 1. データ受け取り
$article_id = $_POST['article_id'] ?? '';
$parent_id  = $_POST['parent_id'] ?? ''; // ★追加: 文字列として受け取る
$name       = $_POST['name'] ?? '名無しの旅人';
$body       = $_POST['body'] ?? '';

// parent_id が空文字なら NULL に、数値なら INT に変換
if ($parent_id === '') {
    $parent_id = null;
} else {
    $parent_id = (int)$parent_id;
}

// 2. バリデーション
if (!$article_id || trim($body) === '') { die('エラー: 記事IDまたはコメント本文が不足しています。'); }
if (trim($name) === '') { $name = '名無しの旅人'; }

// 3. XSS検知
$check_targets = [$name, $body];
foreach ($check_targets as $text) {
    if (stripos($text, '<script') !== false || stripos($text, 'javascript:') !== false || stripos($text, 'onload=') !== false) {
        $pdo->query("UPDATE attack_stats SET xss_count = xss_count + 1 WHERE id = 1");
        header('Location: /logs.php?type=xss');
        exit;
    }
}

// 4. 保存処理
try {
    $stmt_check = $pdo->prepare("SELECT type FROM articles WHERE id = ?");
    $stmt_check->execute([$article_id]);
    $article = $stmt_check->fetch();

    if (!$article) { die('エラー: 対象の記事が見つかりません。'); }

    if ($article['type'] == 1 && $parent_id !== null) {
        die('エラー: この記事タイプでは返信機能は使用できません。');
    }

    if ($parent_id !== null) {
        $stmt_parent = $pdo->prepare("SELECT article_id FROM comments WHERE id = ?");
        $stmt_parent->execute([$parent_id]);
        $parent_comment = $stmt_parent->fetch();

        if (!$parent_comment) {
            die('エラー: 指定された返信先コメントが存在しません。');
        }
        if ($parent_comment['article_id'] !== $article_id) {
            die('エラー: 異なる記事のコメントに返信することはできません。');
        }
    }

    // commentsテーブルに保存
    $stmt = $pdo->prepare("INSERT INTO comments (article_id, name, body) VALUES (:article_id, :name, :body)");
    $stmt->execute([':article_id' => $article_id, ':parent_id'  => $parent_id, ':name' => $name, ':body' => $body]);

    // 5. 元のページにリダイレクト
    // if ($article['type'] == 2) { header('Location: /questions/' . $article_id); } else ...
    header('Location: /article/' . $article_id);
    exit;

} catch (PDOException $e) {
    die('保存エラー: ' . $e->getMessage());
}