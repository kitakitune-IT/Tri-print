<?php
// 司令塔(index.php)経由で実行されたかを確認
if (!defined('_APP_EXEC')) {
    die('不正なアクセスです。');
}

$error_message = '';

// 4. フォームの表示 (GETアクセス時、または認証失敗時)
?>

<div class="container">
    <h2>ログイン</h2>
    <?php if ($error_message): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
    <?php endif; ?>

    <form action="/login" method="POST">
        <div>
            <label for="username">ユーザー名:</label>
            <input type="text" id="username" name="username">
        </div>
        <div>
            <label for="password">パスワード:</label>
            <input type="password" id="password" name="password">
        </div>
        <button type="submit" class="btn">ログイン</button>
    </form>
</div>