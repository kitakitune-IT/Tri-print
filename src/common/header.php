<?php
// このファイルが司令塔(index.php)経由で実行されたかを確認する
header('Content-Type: text/html; charset=UTF-8');

if (!defined('_APP_EXEC')) {
    die('不正なアクセスです。');
}

// $css_files は index.php で定義される (なければ空配列)
$css_files = $css_files ?? [];
$css_files[] = '/assets/css/style.css';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Tri-Print</title>
    <?php if (isset($css_files) && is_array($css_files)): ?>
        <?php foreach (array_unique($css_files) as $file): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars($file, ENT_QUOTES, 'UTF-8'); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="header-top">
                <div class="header-left">
                    <a href="/" class="site-logo">Tri-Print</a>
                    <button class="search-button">🔍</button>
                </div>
                <div class="header-right">
                    <a href="/post" class="btn btn-primary">投稿する</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="/mypage" class="btn">マイページ</a>
                    <?php else: ?>
                        <a href="/login" class="btn">ログイン</a>
                        <a href="/register" class="btn">新規登録</a>
                    <?php endif; ?>
                </div>
            </div>

            <nav class="header-bottom">
                <ul>
                    <li><a href="/">ホーム</a></li>
                    <li><a href="/questions">質問</a></li>
                    <li><a href="/bookmarks">ブックマーク</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>