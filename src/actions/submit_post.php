<?php
// actions/submit_post.php
define('_APP_EXEC', true);
require_once __DIR__ . '/../common/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /post');
    exit;
}

$is_xss_detected = false;

// POSTされた全てのデータを検査
foreach ($_POST as $key => $value) {
    if (is_string($value)) {
        // 危険な文字列が含まれていないかチェック
        if (stripos($value, '<script') !== false || 
            stripos($value, 'javascript:') !== false || 
            stripos($value, 'onload=') !== false ||
            stripos($value, 'onerror=') !== false) {
            
            $is_xss_detected = true;
            break; // 見つけたらループ終了
        }
    }
}

if ($is_xss_detected) {
    // 1. カウントアップ
    $pdo->query("UPDATE attack_stats SET xss_count = xss_count + 1 WHERE id = 1");
    // 2. ログページへ飛ばす
    header('Location: /logs.php?type=xss');
    exit;
}

$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';
$author = $_POST['author'] ?? '';
$tags_string = $_POST['tags'] ?? '';
$type = filter_input(INPUT_POST, 'type', FILTER_VALIDATE_INT);
if ($type !== 1 && $type !== 2) {
    $type = 1;
}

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
        INSERT INTO articles (id, title, content, name, isPrivate, type)
        VALUES (:id, :title, :content, :name, 2, :type)
    ");
    // isPrivate: 2 (全体公開) で固定
    $stmt->execute([
        ':id' => $new_article_id,
        ':title' => $title,
        ':content' => $content,
        ':name' => $author,
        ':type' => $type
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

    if ($type === 2) {
        // header('Location: /questions/' . $new_article_id); // 将来的にこうする
        header('Location: /article/' . $new_article_id);
    } else {
        header('Location: /article/' . $new_article_id);
    }
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die('保存に失敗しました: ' . $e->getMessage());
}