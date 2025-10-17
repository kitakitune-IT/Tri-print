<?php
// 司令塔(index.php)経由で実行されたかを確認
if (!defined('_APP_EXEC')) {
    die('不正なアクセスです。');
}
?>

<div class="not-found-container">
    <div id="initial-question">
        <h2>お探しのページが見つかりませんでした。</h2>
        <p>ところで、正常な操作によってこのページに到達しましたか？</p>
        <div class="buttons">
            <button id="yes-button" class="btn">はい</button>
            <a href="/" class="btn btn-secondary">いいえ</a>
        </div>
    </div>

    <form id="debug-form" class="hidden" action="/submit-debug-report.php" method="POST">
        <p>ご協力ありがとうございます！</p>
        <p>サイトの改善のため、どのような操作（どのページのどのボタンを押したか等）でこのページに到達したか、できるだけ詳しく教えていただけませんか？</p>
        <textarea name="debug_report" rows="5" placeholder="例：トップページの○○という記事のリンクをクリックした"></textarea>
        <button type="submit" class="btn">送信する</button>
    </form>
</div>