<?php
// logs.php
define('_APP_EXEC', true);
require_once 'common/db_connect.php';

// 1. 現在のカウントを取得（読み取りのみ）
$stmt = $pdo->query("SELECT * FROM attack_stats WHERE id = 1");
$stats = $stmt->fetch();

// 2. 直前の攻撃タイプを取得（演出用）
$latest_attack = $_GET['type'] ?? '';
$message = '';

if ($latest_attack === 'sqli') {
    $message = "不正なSQL文の実行が試行されたようです。";
} elseif ($latest_attack === 'xss') {
    $message = "入力値に危険な文字列が確認されたようです。";
} elseif ($latest_attack === 'csrf') {
    $message = "不正な手段によるデータの登録が試行されたようです。";
}

// ヘッダー読み込み（スタイル適用のため）
require_once 'common/header.php';
?>

<div class="container" style="text-align: center; padding-top: 50px;">
    
    <?php if ($message): ?>
        <div style="background-color: #ffcccc; color: #cc0000; padding: 20px; margin-bottom: 30px; border-radius: 8px; font-weight: bold;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <h1>観測所</h1>
    <p>投稿サービスを作っても、初期ユーザーを集めなきゃ意味がないし中身に個性はあんまり出ない、と遅まきながら気が付いたので…<br>仕方ないからせめて少しでも楽しむために作ったページです。</p>

    <div style="display: flex; justify-content: center; gap: 40px; margin-top: 40px;">
        <div class="stat-box">
            <h3>SQL Injection</h3>
            <p style="font-size: 3em; font-weight: bold; color: #d32f2f;">
                <?php echo (int)$stats['sqli_count']; ?>
            </p>
            <p>回</p>
        </div>

        <div class="stat-box">
            <h3>XSS</h3>
            <p style="font-size: 3em; font-weight: bold; color: #f57c00;">
                <?php echo (int)$stats['xss_count']; ?>
            </p>
            <p>回</p>
        </div>

        <div class="stat-box">
            <h3>CSRF</h3>
            <p style="font-size: 3em; font-weight: bold; color: #7b1fa2;">
                <?php echo (int)$stats['csrf_count']; ?>
            </p>
            <p>回</p>
        </div>
    </div>

    <p>このページのカウントをどのような操作で増やせるのか、暇だったら探してみてくださいね。<br>もし、カウントされずに普通に攻撃が成立したら、こっそり教えてくれると嬉しいです。<br>また、意図せずこのページに辿り着いた場合は、その際の操作も含めて教えてもらえると助かります。</p>

    <div style="margin-top: 50px;">
        <a href="/" class="btn">トップページへ戻る</a>
    </div>

</div>

<?php require_once 'common/footer.php'; ?>