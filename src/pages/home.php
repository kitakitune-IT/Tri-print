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
    
    // 記事(articles)をベースに、タグ(tags)を結合し、20件に絞り込むSQL
    $sql = "
        SELECT
            a.id,
            a.title,
            -- GROUP_CONCATで、記事に紐づくタグ名をカンマ区切りで連結する
            GROUP_CONCAT(t.name SEPARATOR ', ') AS tags_list
        FROM
            articles AS a
        -- 記事(a)とタグの中間テーブル(at)を結合 (タグがなくても記事は表示)
        LEFT JOIN
            article_tags AS at ON a.id = at.article_id
        -- 中間テーブル(at)とタグテーブル(t)を結合
        LEFT JOIN
            tags AS t ON at.tag_id = t.id
        WHERE
            a.isPrivate = 0 -- 公開記事のみ (init.sqlのisPrivateカラムを参照)
        GROUP BY
            a.id -- 記事IDごとに結果をまとめる
        ORDER BY
            a.created_at DESC -- 記事の作成日で並び替え
        LIMIT 20; -- 最大20件のみ取得
    ";
    
    $stmt = $pdo->query($sql);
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

                    <?php // タグが存在する場合のみ表示 ?>
                    <?php if (!empty($article['tags_list'])): ?>
                        <div class="tags">
                            <?php 
                            // カンマ区切りのタグ文字列を配列に変換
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
</div>