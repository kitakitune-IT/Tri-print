<?php
// テスト中は、ブラウザに「テキスト」として表示させ、HTMLの影響をなくす
header('Content-Type: text/plain; charset=UTF-8');

// 1. db_connect.php を読み込む準備
define('_APP_EXEC', true);

// 2. 接続の実行（db_connect.php と全く同じ処理）
require 'common/db_connect.php'; //

echo "--- 1. PHPが認識している「接続後」の文字コード ---\n";
try {
    // PHP（PDO）がMySQLと「今」どの文字コードで通信しているかを確認
    $stmt = $pdo->query("SHOW VARIABLES LIKE 'character_set%'");
    $variables = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    print_r($variables);
} catch (PDOException $e) {
    echo "クエリ失敗: " . $e->getMessage() . "\n";
}

echo "\n--- 2. DBから取得した「生」のデータ ---\n";
try {
    // home.php と同じクエリ
    $stmt = $pdo->query("SELECT title FROM articles WHERE id = 1");
    $article = $stmt->fetch();
    
    if ($article) {
        echo "var_dump() による生の文字列情報:\n";
        // htmlspecialchars や echo の前に、PHP変数がどうなっているかを確認
        var_dump($article['title']);
        
        echo "\nそのまま echo した結果:\n";
        echo $article['title'] . "\n";
    } else {
        echo "記事(id=1)が見つかりません。\n";
    }
} catch (PDOException $e) {
    echo "クエリ失敗: " . $e->getMessage() . "\n";
}