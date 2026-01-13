SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NULL, 
    hash VARCHAR(255) NOT NULL, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
    id CHAR(36) PRIMARY KEY DEFAULT (UUID()), 
    user_id INT NULL,
    name VARCHAR(100) NOT NULL,
    isPrivate INT NOT NULL DEFAULT 0,
    title VARCHAR(255) NOT NULL,
    content MEDIUMTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP -- ★ここにあったカンマを削除
    -- FOREIGN KEY (user_id) REFERENCES users(id) 
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS article_tags (
    article_id CHAR(36) NOT NULL, 
    tag_id INT NOT NULL,
    PRIMARY KEY (article_id, tag_id),
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS attack_stats (
    id INT PRIMARY KEY, -- 常に 1 のレコードだけを使う
    xss_count INT DEFAULT 0,
    csrf_count INT DEFAULT 0,
    sqli_count INT DEFAULT 0
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 初期値 (全て0回) をセット
-- ON DUPLICATE KEY UPDATE は、既にレコードがある場合にエラーにせず何もしないための保険です
INSERT INTO attack_stats (id, xss_count, csrf_count, sqli_count) 
VALUES (1, 0, 0, 0) 
ON DUPLICATE KEY UPDATE id = id;

-- ★INSERT文に name カラムと値を追加
INSERT INTO articles (title, content, isPrivate, name) VALUES
('最初の投稿です', 'これはテスト投稿の本文です。DockerとPHPの環境構築が完了しました。', 2, '管理人'),
('2つ目の記事', 'MySQLへの接続も成功し、ダミーデータを表示できています。', 2, 'テストユーザー');