<?php
// actions/submit_comment.php
define('_APP_EXEC', true);
require_once __DIR__ . '/../common/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die('不正なアクセスです。'); }

// 1. データ受け取り
$article_id = $_POST['article_id'] ?? '';
$parent_id  = $_POST['parent_id'] ?? '';
$name       = $_POST['name'] ?? '名無しの旅人';
$body       = $_POST['body'] ?? '';

// parent_id の処理 (空文字ならNULL)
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
    // 記事の存在確認
    $stmt_check = $pdo->prepare("SELECT type FROM articles WHERE id = ?");
    $stmt_check->execute([$article_id]);
    $article = $stmt_check->fetch();

    if (!$article) { die('エラー: 対象の記事が見つかりません。'); }

    // ★修正: INSERT文に parent_id を追加しました
    $sql = "INSERT INTO comments (article_id, parent_id, name, body) VALUES (:article_id, :parent_id, :name, :body)";
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        ':article_id' => $article_id, 
        ':parent_id'  => $parent_id, 
        ':name'       => $name, 
        ':body'       => $body
    ]);

    // 5. 元のページにリダイレクト
    if ($article['type'] == 2) {
        header('Location: /question/' . $article_id); // 質問ページへ
    } else {
        header('Location: /article/' . $article_id);  // 記事ページへ
    }
    exit;

} catch (PDOException $e) {
    die('保存エラー: ' . $e->getMessage());
}