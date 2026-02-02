<?php
// pages/article.php
if (!defined('_APP_EXEC')) { die('不正なアクセスです。'); }

// 2. 記事データの取得処理 (前回と同じ)
try {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id AND type = 2");
    $stmt->execute([':id' => $article_id]);
    $article = $stmt->fetch();

    if (!$article) {
        require 'pages/404.php';
        return;
    }

    $stmt_tags = $pdo->prepare("
        SELECT t.name FROM tags t
        JOIN article_tags at ON t.id = at.tag_id
        WHERE at.article_id = :id
    ");
    $stmt_tags->execute([':id' => $article_id]);
    $tags = $stmt_tags->fetchAll(PDO::FETCH_COLUMN);

} catch (PDOException $e) {
    die('DBエラー: ' . $e->getMessage());
}
?>

<div class="post-container">
    
    <div class="article-header">
        
        <h1 class="article-title">
            <?php echo htmlspecialchars($article['title']); ?>
        </h1>
        
        <div class="article-meta-row">
            <span class="meta-label">投稿者:</span>
            <span class="meta-value"><?php echo htmlspecialchars($article['name']); ?></span>
        </div>

        <div class="article-meta-row">
            <span class="meta-label">投稿日:</span>
            <span class="meta-value">
                <?php echo date('Y/m/d', strtotime($article['created_at'])); ?>
                
                <?php if ($article['updated_at'] && $article['updated_at'] !== $article['created_at']): ?>
                    <span style="margin-left: 10px; color: #888; font-size: 0.9em;">
                        (更新: <?php echo date('Y/m/d', strtotime($article['updated_at'])); ?>)
                    </span>
                <?php endif; ?>
            </span>
        </div>

        <?php if (!empty($tags)): ?>
            <div class="article-tags">
                <?php foreach ($tags as $tag): ?>
                    <span class="tag-item"><?php echo htmlspecialchars($tag); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
    </div>

    <hr class="header-divider">

    <div class="markdown-body" id="article-content">
        <textarea id="raw-content" class="hidden"><?php echo htmlspecialchars($article['content']); ?></textarea>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const rawContent = document.getElementById('raw-content').value;
    const target = document.getElementById('article-content');
    
    if (typeof marked !== 'undefined') {
        target.innerHTML = marked.parse(rawContent);
    } else {
        target.innerText = rawContent;
    }
});
</script>