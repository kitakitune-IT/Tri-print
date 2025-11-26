SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS users ( -- ユーザー
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NULL, 
    hash VARCHAR(255) NOT NULL, 

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ログイン用ダミーアカウント (パスワード: 1234)
INSERT INTO users (id, username, hash) VALUES (1, 'anonymous', '$2y$10$2YqLgaU3T/WJh0cD8VL00OXfllqSuXb6oiEiZ4YjKlfLS8O7GrVFC');

/* ★★★★★ ここから変更 ★★★★★ */

CREATE TABLE IF NOT EXISTS articles ( -- 記事テーブル
    -- IDを推測不能なUUIDに変更
    id CHAR(36) PRIMARY KEY DEFAULT (UUID()), 
    user_id INT NULL,-- 今だけnullOKだけど、本来not NULL予定
    -- 公開設定を 0=非公開(デフォルト), 1=URL限定, 2=全体公開
    isPrivate INT NOT NULL DEFAULT 0,
    title VARCHAR(255) NOT NULL,
    content MEDIUMTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, 
    FOREIGN KEY (user_id) REFERENCES users(id) --ON DELETE CASCADE ユーザー機能がデバッグ時には邪魔、本番では付ける
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tags ( -- タグテーブル
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS article_tags ( -- 記事に対するタグテーブル
    -- article_id を CHAR(36) に変更
    article_id CHAR(36) NOT NULL, 
    tag_id INT NOT NULL,
    PRIMARY KEY (article_id, tag_id),
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS likes ( -- いいねテーブル
    user_id INT NOT NULL,
    -- article_id を CHAR(36) に変更
    article_id CHAR(36) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, article_id),
    FOREIGN KEY (user_id) REFERENCES users(id) --ON DELETE CASCADE
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS comments ( -- コメントテーブル
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    -- article_id を CHAR(36) に変更
    article_id CHAR(36) NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) --ON DELETE CASCADE,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ★★★★★ ここまで変更 ★★★★★ */

-- 開発用のダミー記事データ
-- 'id' を指定しなくても、DEFAULT (UUID()) が自動でIDを生成します。
-- 'isPrivate' を 2 (全体公開) に設定
INSERT INTO articles (user_id, title, content, isPrivate) VALUES
(1, '最初の投稿です', 'これはテスト投稿の本文です。DockerとPHPの環境構築が完了しました。', 2),
(1, '2つ目の記事', 'MySQLへの接続も成功し、ダミーデータを表示できています。', 2);