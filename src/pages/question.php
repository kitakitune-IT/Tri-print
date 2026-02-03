<?php
// pages/question.php (ファイル名は適宜合わせてください)
if (!defined('_APP_EXEC')) { die('不正なアクセスです。'); }

// 1. 記事データの取得 (既存の処理)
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

    // --- ★追加: 回答(コメント)データの取得 ---
    // とりあえず親コメントだけ取得するか、全取得するかですが、
    // ここではシンプルに「この質問についたコメント全て」を取得します。
    $stmt_comments = $pdo->prepare("SELECT * FROM comments WHERE article_id = :id ORDER BY created_at ASC");
    $stmt_comments->execute([':id' => $article_id]);
    $comments = $stmt_comments->fetchAll();

} catch (PDOException $e) {
    die('DBエラー: ' . $e->getMessage());
}
?>

<div class="post-container">
    
    <div class="article-header">
        <h1 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h1>
        
        <div class="article-meta-row">
            <span class="meta-label">投稿者:</span>
            <span class="meta-value"><?php echo htmlspecialchars($article['name']); ?></span>
        </div>
        <div class="article-meta-row">
            <span class="meta-label">投稿日:</span>
            <span class="meta-value"><?php echo date('Y/m/d', strtotime($article['created_at'])); ?></span>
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

    <div class="markdown-body target-markdown">
        <textarea class="raw-content hidden"><?php echo htmlspecialchars($article['content']); ?></textarea>
    </div>
</div>

<div class="container" style="margin-top: 40px;">
    <h3>回答 (<?php echo count($comments); ?>件)</h3>
    
    <?php if (empty($comments)): ?>
        <p>まだ回答はありません。あなたの知見を共有しましょう！</p>
    <?php else: ?>
        <?php foreach ($comments as $comment): ?>
            <div class="comment-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                <div class="comment-meta" style="border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 10px; font-size: 0.9em; color: #555;">
                    <strong><?php echo htmlspecialchars($comment['name']); ?></strong> さん
                    (<?php echo date('Y/m/d H:i', strtotime($comment['created_at'])); ?>)
                </div>
                
                <div class="markdown-body target-markdown">
                    <textarea class="raw-content hidden"><?php echo htmlspecialchars($comment['body']); ?></textarea>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="container" style="margin-top: 40px; border-top: 2px solid #eee; padding-top: 20px;">
    <h3>回答を投稿する</h3>
    <form action="/../actions/submit_comment.php" method="POST">
        <input type="hidden" name="article_id" value="<?php echo htmlspecialchars($article['id']); ?>">
        <input type="hidden" name="parent_id" value="">

        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">名前</label>
            <input type="text" name="name" placeholder="名無しの旅人" style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">返信内容</label>
            <textarea name="body" rows="6" style="width: 100%; padding: 8px;" required></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">投稿する</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // 'target-markdown' クラスを持つすべての要素を取得
    const markdownContainers = document.querySelectorAll('.target-markdown');

    markdownContainers.forEach(container => {
        // コンテナ内のtextareaからMarkdownテキストを取得
        const textarea = container.querySelector('.raw-content');
        if (!textarea) return;

        const rawContent = textarea.value;
        
        // Marked.jsがあればパースしてHTMLに、なければそのままテキスト表示
        if (typeof marked !== 'undefined') {
            // textareaを削除してパース結果を入れる、またはdivに追加する
            // ここではコンテナの中身を書き換える
            container.innerHTML = marked.parse(rawContent);
        } else {
            container.innerText = rawContent;
        }
    });
});
</script>