<?php
header('Content-Type: text/html; charset=UTF-8');
define('_APP_EXEC', true);

// $cookie_params = session_get_cookie_params();

// session_set_cookie_params([
//     'lifetime' => $cookie_params['lifetime'], // 0 = ブラウザを閉じるまで
//     'path'     => $cookie_params['path'],     // '/'
//     'domain'   => $cookie_params['domain'],   // ''
//     'secure'   => false,  // ★ 将来的にHTTPSを導入したら true に変更
//     'httponly' => true,   // ★ HttpOnlyを有効化 (JSからのアクセスを禁止)
//     'samesite' => 'Lax'   // ★ SameSiteをLaxに設定 (CSRF対策)
// ]);

// session_start();

require_once 'common/db_connect.php';
/**
 * このアプリケーションの全てのアクセスの入り口
 */

// DB接続ファイルを読み込む
require_once 'common/db_connect.php';

// --- ロジック部分 ---
// 1. 読み込むJS/CSSファイルを管理する配列を準備
$js_files = [];
$css_files = []; // CSS配列を追加
$page_to_load = ''; 
$error_message = ''; // login.php用

// 2. ルーティング処理
$request_uri = $_SERVER['REQUEST_URI'];

// URLからパス部分だけを取り出す (例: "/?page=2" -> "/")
$parsed_path = parse_url($request_uri, PHP_URL_PATH);

// 先頭のスラッシュを削除
$path = ltrim($parsed_path, '/');

$segments = explode('/', $path);
$page_segment = $segments[0] ?? ''; 

if ($page_segment === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, hash FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // trim() は念のため残しておきます
    if ($user && password_verify(trim($password), trim($user['hash']))) {
        session_regenerate_id(true); 
        $_SESSION['user_id'] = $user['id'];
        
        header('Location: /'); 
        exit;
    } else {
        // ページ側（login.php）にエラーメッセージを渡す
        $error_message = 'ユーザー名またはパスワードが正しくありません。';
    }
}

switch ($page_segment) {
    case '':

    case 'top':
        $page_to_load = 'pages/home.php';
        break;

    case 'login':
        $page_to_load = 'pages/login.php';
        break;

    case 'post':
    $page_to_load = 'pages/post.php';
    // 必要なCSSとJSを指定
    $css_files[] = '/assets/css/post.css';
    $js_files[] = 'https://cdn.jsdelivr.net/npm/marked/marked.min.js'; // Markdownパーサー
    $js_files[] = '/assets/js/post.js';
    break;

    case 'article':
        $article_id = $segments[1] ?? null;
        
        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $article_id)) {
            require_once 'common/db_connect.php';
            $pdo->query("UPDATE attack_stats SET sqli_count = sqli_count + 1 WHERE id = 1");
            header('Location: /logs.php?type=sqli');
            exit;
        }

        $page_to_load = 'pages/article.php';
        
        $css_files[] = '/assets/css/article.css';
        
        $js_files[] = 'https://cdn.jsdelivr.net/npm/marked/marked.min.js';
        break;

        $page_to_load = 'pages/article.php';
        // 記事表示に必要なJSを追加
        $js_files[] = 'https://cdn.jsdelivr.net/npm/marked/marked.min.js';
        break;

    // index.php の switch文の中

    case 'questions':
        // URLからID部分を取得 (例: /questions/xxxx-xxxx...)
        $article_id = $segments[1] ?? null;

        // パターンA: IDがある場合 -> 詳細ページ (question.php) へ
        if ($article_id) {
            // SQLiチェック (UUID形式かどうか)
            if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $article_id)) {
                require_once 'common/db_connect.php';
                $pdo->query("UPDATE attack_stats SET sqli_count = sqli_count + 1 WHERE id = 1");
                header('Location: /logs.php?type=sqli');
                exit;
            }

            // IDが正しい形式なら詳細ページを指定
            $page_to_load = 'pages/question.php';
            $css_files[] = '/assets/css/article.css'; 
            $js_files[] = 'https://cdn.jsdelivr.net/npm/marked/marked.min.js';
        
        // パターンB: IDがない場合 (/questions) -> 一覧ページ (questions.php) へ
        } else {
            // ★新規作成する一覧ページを指定
            $page_to_load = 'pages/questions.php';
            // 一覧用のCSS (homeと同じでOKなら style.css は headerで読込済)
        }
        break;

    case 'logs.php': // URLが /logs.php の場合
        $page_to_load = 'logs.php';
        break;
    
    default:
        http_response_code(404);
        $page_to_load = 'pages/404.php';
        $js_files[] = '/assets/js/debug.js'; // 404ページ用のJS
        break;
}
// --- ロジック部分ここまで ---


// --- 表示部分 ---

// 3. 共通ヘッダーを読み込む
require_once 'common/header.php';

// 4. ロジック部分で決定したページの本体を読み込む
if (file_exists($page_to_load)) {
    require $page_to_load;
}

// 5. 共通フッターを読み込む
require_once 'common/footer.php';