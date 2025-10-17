<?php
// 司令塔(index.php)経由で実行されたかを確認
if (!defined('_APP_EXEC')) {
    die('不正なアクセスです。');
}

// 記事データを格納する配列を準備
$articles = [];

try {
    // データベースから記事を新しい順に取得する
    // $pdo変数はindex.phpで読み込んだdb_connect.phpで定義されている
    $stmt = $pdo->query("SELECT id, title, content, created_at FROM articles ORDER BY created_at DESC");
    $articles = $stmt->fetchAll();
} catch (PDOException $e) {
    // エラー発生時はメッセージを表示（本来はログに出力すべき）
    echo "データベースエラー: " . $e->getMessage();
}
?>

<div class="container">
    <h2>新着記事</h2>
    <div class="article-list">
        <?php if (empty($articles)): ?>
            <p>まだ投稿された記事はありません。</p>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <article class="article-item">
                    <h3>
                        <a href="/article/<?php echo htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </h3>
                    <p><?php echo nl2br(htmlspecialchars(mb_substr($article['content'], 0, 100), ENT_QUOTES, 'UTF-8')); ?>...</p>
                    <time><?php echo htmlspecialchars($article['created_at'], ENT_QUOTES, 'UTF-8'); ?></time>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>