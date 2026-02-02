<?php
// actions/upload_image.php
// 画面を表示せず、JSONデータを返す専用の処理
define('_APP_EXEC', true);
require_once __DIR__ . '/../common/db_connect.php';

header('Content-Type: application/json; charset=utf-8');

// POSTメソッドかつファイルがあるか確認
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['image'])) {
    http_response_code(400);
    echo json_encode(['error' => 'ファイルが送信されていません']);
    exit;
}

try {
    $file = $_FILES['image'];
    
    // エラーチェック
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('アップロードエラーが発生しました: ' . $file['error']);
    }

    // 拡張子チェック
    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_exts)) {
        throw new Exception('許可されていないファイル形式です。');
    }

    // ファイル名生成 (衝突防止)
    $new_filename = uniqid('img_') . '.' . $ext;
    $upload_dir = __DIR__ . '/../uploads/';
    
    // uploadsフォルダがなければ作る
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $target_path = $upload_dir . $new_filename;
    $public_path = '/uploads/' . $new_filename;

    // 保存実行
    if (!move_uploaded_file($file['tmp_name'], $target_path)) {
        throw new Exception('ファイルの保存に失敗しました。');
    }

    // DBに記録 (ユーザーIDは仮でNULL、またはセッションから取得)
    // 将来的に容量計算をするため file_size を保存しておく
    $user_id = $_SESSION['user_id'] ?? null;
    $stmt = $pdo->prepare("INSERT INTO images (user_id, file_name, file_path, file_size) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $file['name'], $public_path, $file['size']]);

    // 成功！画像のパスを返す
    echo json_encode([
        'success' => true,
        'url' => $public_path,
        'name' => $file['name']
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}