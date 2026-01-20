<?php
// pages/questions.php
if (!defined('_APP_EXEC')) { die('不正なアクセスです。'); }

// ページネーション等の基本ロジックは home.php と同じ
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
if (!$page || $page < 1) { $page = 1; }
$limit = 20;
$offset = ($page - 1) * $limit;
$articles = [];
$total_pages = 0;

try {
    // 1. 総件数カウント (★変更: type = 2 の質問のみ)
    $count_sql = "SELECT COUNT(*) FROM articles WHERE isPrivate = 2 AND type = 2";
    $count_stmt = $pdo->query($count_sql);
    $total_count = $count_stmt->fetchColumn();

    if ($total_count > 0) {
        $total_pages = ceil($total_count / $limit);
    } else {
        $total_pages = 1;
    }
    if ($page > $total_pages) {
        $page = $total_pages;
        $offset = ($page - 1) * $limit;
    }

    // 2. データ取得 (★変更: type = 2 の質問のみ)
    $sql = "
        SELECT
            a.id,
            a.title,
            a.name, 
            a.created_at,
            GROUP_CONCAT(t.name SEPARATOR ', ') AS tags_list
        FROM
            articles AS a
        LEFT JOIN
            article_tags AS at ON a.id = at.article_id
        LEFT JOIN
            tags AS t ON at.tag_id = t.id
        WHERE
            a.isPrivate = 2 
            AND a.type = 2  -- ★ここが重要
        GROUP BY
            a.id
        ORDER BY
            a.created_at DESC
        LIMIT :limit OFFSET :offset
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $articles = $stmt->fetchAll();

} catch (PDOException $e) {
    echo "データベースエラー: " . $e->getMessage();
}
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eaecef; padding-bottom: 10px; margin-bottom: 20px;">
        <h2 style="border: none; margin: 0;">みんなの質問</h2>
        <a href="/post?type=2" class="btn btn-primary">質問する</a>
    </div>
    
    <div class="article-list">
        <?php if (empty($articles)): ?>
            <div style="text-align: center; padding: 40px; color: #666;">
                <p>まだ質問はありません。</p>
                <p>最初の質問者になってみませんか？</p>
            </div>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <article class="article-item">
                    <div style="margin-bottom: 5px;">
                        <span style="background: #e67e22; color: white; padding: 2px 6px; border-radius: 4px; font-size: 0.75em; font-weight: bold;">質問</span>
                        <span style="font-size: 0.85em; color: #666; margin-left: 8px;">
                            <?php echo htmlspecialchars($article['name']); ?> さん
                            (<?php echo date('Y/m/d', strtotime($article['created_at'])); ?>)
                        </span>
                    </div>
                    
                    <h3>
                        <a href="/questions/<?php echo htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </h3>
                    
                    <?php if (!empty($article['tags_list'])): ?>
                        <div class="tags" style="margin-top: 8px;">
                            <?php $tags = explode(', ', htmlspecialchars($article['tags_list'], ENT_QUOTES, 'UTF-8')); ?>
                            <?php foreach ($tags as $tag): ?>
                                <span class="tag"><?php echo $tag; ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php
            $range = 5;
            $start_page = $page - 2;
            $end_page = $page + 2;
            if ($start_page < 1) {
                $end_page += (1 - $start_page);
                $start_page = 1;
            }
            if ($end_page > $total_pages) {
                $start_page -= ($end_page - $total_pages);
                $end_page = $total_pages;
                if ($start_page < 1) $start_page = 1;
            }
            ?>

            <?php if ($page > 1): ?>
                <a href="/questions?page=<?php echo $page - 1; ?>" class="page-btn">&laquo; 前へ</a>
            <?php endif; ?>

            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="page-btn active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="/questions?page=<?php echo $i; ?>" class="page-btn"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="/questions?page=<?php echo $page + 1; ?>" class="page-btn">次へ &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>