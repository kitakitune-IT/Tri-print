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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.5.0/github-markdown-light.min.css">
<style>
    /* GitHubスタイルを適用するエリアの調整 */
    .markdown-body {
        box-sizing: border-box;
        min-width: 200px;
        max-width: 980px;
        margin: 0 auto;
        padding: 45px;
    }
    /* スマホ対応 */
    @media (max-width: 767px) {
        .markdown-body {
            padding: 15px;
        }
    }
</style>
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
                    <a href="/post?type=1" class="btn btn-primary">記事を投稿</a>
                    <a href="/post?type=2" class="btn btn-primary">質問を投稿</a>
                </div>
            </div>

            <nav class="header-bottom">
                <ul>
                    <li><a href="/">ホーム</a></li>
                    <li><a href="/questions">質問</a></li>
                    <!-- <li><a href="/bookmarks">ブックマーク</a></li> -->
                </ul>
            </nav>
        </div>
    </header>
    <main>