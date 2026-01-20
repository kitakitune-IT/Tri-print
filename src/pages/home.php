<?php
// home.php
if (!defined('_APP_EXEC')) { die('不正なアクセスです。'); }

// --- 1. ページネーションの設定 ---
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
// pageパラメータがない、または1未満の場合は 1ページ目とする
if (!$page || $page < 1) {
    $page = 1;
}
$limit = 20; // 1ページあたりの表示件数
$offset = ($page - 1) * $limit; // 何件目から取得するか

$articles = [];
$total_pages = 0; // 総ページ数

try {
    // --- 2. 総記事数をカウントする ---
    // LIMITをつける前の「全件」が何個あるかを知る必要がある
    $count_sql = "SELECT COUNT(*) FROM articles WHERE isPrivate = 2 AND type = 1";
    $count_stmt = $pdo->query($count_sql);
    $total_count = $count_stmt->fetchColumn(); // 数字が1つだけ返ってくる

    // 総ページ数の計算 (切り上げ)
    // 例: 21件 ÷ 20 = 1.05 -> ceilで 2ページ
    if ($total_count > 0) {
        $total_pages = ceil($total_count / $limit);
    } else {
        $total_pages = 1;
    }

    // もし指定されたページが総ページ数より大きければ、最終ページに補正する
    if ($page > $total_pages) {
        $page = $total_pages;
        $offset = ($page - 1) * $limit;
    }

    // --- 3. 記事データの取得 (LIMITとOFFSETを追加) ---
    $sql = "
        SELECT
            a.id,
            a.title,
            GROUP_CONCAT(t.name SEPARATOR ', ') AS tags_list
        FROM
            articles AS a
        LEFT JOIN
            article_tags AS at ON a.id = at.article_id
        LEFT JOIN
            tags AS t ON at.tag_id = t.id
        WHERE
            a.isPrivate = 2 AND a.type = 1
        GROUP BY
            a.id
        ORDER BY
            a.created_at DESC
        LIMIT :limit OFFSET :offset
    ";
    
    // LIMITとOFFSETは動的なのでプレースホルダーを使う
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
                    <?php if (!empty($article['tags_list'])): ?>
                        <div class="tags">
                            <?php 
                            $tags = explode(', ', htmlspecialchars($article['tags_list'], ENT_QUOTES, 'UTF-8'));
                            ?>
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
            // 表示するボタンの範囲を計算（スライディングウィンドウ）
            $range = 5; // 最大表示ボタン数
            
            // 基本の開始・終了位置（自分を中心に ±2）
            $start_page = $page - 2;
            $end_page = $page + 2;

            // 補正1: 開始が1より小さくなる場合
            if ($start_page < 1) {
                $end_page += (1 - $start_page); // 足りない分を後ろに足す
                $start_page = 1;
            }

            // 補正2: 終了が総ページ数を超える場合
            if ($end_page > $total_pages) {
                $start_page -= ($end_page - $total_pages); // 足りない分を前に足す
                $end_page = $total_pages;
                // 再補正: それでも開始が1未満になってしまったら1に戻す
                if ($start_page < 1) {
                    $start_page = 1;
                }
            }
            ?>

            <?php if ($page > 1): ?>
                <a href="/?page=<?php echo $page - 1; ?>" class="page-btn">&laquo; 前へ</a>
            <?php endif; ?>

            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="page-btn active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="/?page=<?php echo $i; ?>" class="page-btn"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="/?page=<?php echo $page + 1; ?>" class="page-btn">次へ &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
</div>