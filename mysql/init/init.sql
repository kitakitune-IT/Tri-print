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
    -- ★追加: 投稿タイプ (1:記事, 2:質問)
    type INT NOT NULL DEFAULT 1,
    isPrivate INT NOT NULL DEFAULT 0,
    title VARCHAR(255) NOT NULL,
    content MEDIUMTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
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

CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    article_id CHAR(36) NOT NULL,
    -- 親コメントID (リプライ用) NULLならルートコメント
    parent_id INT NULL, 

    name VARCHAR(100) NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    -- 親コメントが消えたら子も消える（またはSET NULL）
    FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL, -- 将来的にユーザーごとの容量制限に使う
    file_name VARCHAR(255) NOT NULL, -- 元のファイル名 (管理用)
    file_path VARCHAR(255) NOT NULL, -- 実際にアクセスするパス (/uploads/xxx.jpg)
    file_size INT NOT NULL, -- ファイルサイズ (バイト単位。容量計算用)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS attack_stats (
    id INT PRIMARY KEY,
    xss_count INT DEFAULT 0,
    csrf_count INT DEFAULT 0,
    sqli_count INT DEFAULT 0
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO attack_stats (id, xss_count, csrf_count, sqli_count) 
VALUES (1, 0, 0, 0) ON DUPLICATE KEY UPDATE id = id; 


-- ★ダミーデータ: typeカラム (1=記事, 2=質問) を指定して投入
INSERT INTO articles (title, content, isPrivate, name, type) VALUES
('最初の投稿です', 'これは通常の記事です。', 2, '管理人', 1),
('おすすめの温泉は？', '冬に北海道に行きます。人が少なくて景色が良い温泉を知りませんか？', 2, '迷える旅人', 2);

-- ★ダミーコメント (記事へのコメント)
-- 注意: UUIDは自動生成されるため、本来はここでINSERTするのは難しいですが、
-- テストデータの整合性をとるために、今回はPHP側で記事作成→コメント投稿とするか、
-- 一旦ここは空にしておいて、画面から投稿テストを行うのが確実です。