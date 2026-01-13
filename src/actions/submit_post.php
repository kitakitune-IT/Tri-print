<?php
// submit_post.php
// ※ここはフロントコントローラー(index.php)を経由しない場合、
// 必要な設定ファイル（DB接続など）を個別に読み込む必要があります。
// ただし、フォルダ構成上 ../common/db_connect.php を参照します。

// セキュリティ上の定数を定義（db_connect.phpのガード用）
define('_APP_EXEC', true);

require_once __DIR__ . '/../common/db_connect.php';

// POSTメソッド以外は拒否
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /post');
    exit;
}

// 1. データの受け取り
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';
$author = $_POST['author'] ?? '';
$tags_string = $_POST['tags'] ?? '';

// 2. バリデーション（簡易）
// タイトルと本文は必須
if (trim($title) === '' || trim($content) === '') {
    die('タイトルと本文は必須です。');
}

// 名前が空ならデフォルト値を設定
if (trim($author) === '') {
    $author = '名無しの旅人';
}

// 3. データの保存

try {
    $pdo->beginTransaction();

    // --- 記事の保存 ---
    // UUIDはDB側で自動生成(DEFAULT(UUID()))されるが、
    // IDを知るためにアプリ側で生成するか、INSERT後に取得する必要がある。
    // MySQL 8.0+ の DEFAULT(UUID()) は便利だが、直後にIDを知るのが少し手間（LAST_INSERT_IDが効かない）。
    // そのため、今回はPHP側でUUIDを生成してINSERTする方式を採用すると確実。
    
    // UUID生成用関数
    function generate_uuid() {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
    $new_article_id = generate_uuid();

    // 記事INSERT
    $stmt = $pdo->prepare("
        INSERT INTO articles (id, title, content, name, isPrivate)
        VALUES (:id, :title, :content, :name, 2)
    ");
    // isPrivate: 2 (全体公開) で固定
    $stmt->execute([
        ':id' => $new_article_id,
        ':title' => $title,
        ':content' => $content,
        ':name' => $author
    ]);

    // --- タグの保存 ---
    if ($tags_string !== '') {
        $tags = explode(',', $tags_string);
        // 重複除外と空文字削除
        $tags = array_filter(array_unique($tags), function($t){ return trim($t) !== ''; });

        foreach ($tags as $tag_name) {
            $tag_name = trim($tag_name);
            
            // タグが既に存在するか確認し、なければ作成、あればIDを取得
            // (タグテーブルのnameにはUNIQUE制約が必要)
            
            // まずIDを取得してみる
            $stmt_tag = $pdo->prepare("SELECT id FROM tags WHERE name = ?");
            $stmt_tag->execute([$tag_name]);
            $tag_row = $stmt_tag->fetch();

            $tag_id = 0;
            if ($tag_row) {
                $tag_id = $tag_row['id'];
            } else {
                // 新規作成
                $stmt_ins_tag = $pdo->prepare("INSERT INTO tags (name) VALUES (?)");
                $stmt_ins_tag->execute([$tag_name]);
                $tag_id = $pdo->lastInsertId();
            }

            // 中間テーブルへ登録
            $stmt_relation = $pdo->prepare("INSERT INTO article_tags (article_id, tag_id) VALUES (?, ?)");
            $stmt_relation->execute([$new_article_id, $tag_id]);
        }
    }

    $pdo->commit();

    // 4. 成功時のリダイレクト
    // 記事詳細ページへ飛ばす (まだページ詳細の中身はないがURLは有効)
    header('Location: /article/' . $new_article_id);
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die('保存に失敗しました: ' . $e->getMessage());
}