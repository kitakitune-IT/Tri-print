### \#\# 📝 `TODO.md` に書き出すべき処理リスト

ここにまとめるのは、PHPでデータベースを操作する際に使う**PDO (PHP Data Objects)** を前提とした構文の例です。

### \#\#\# 1. 🔑 ユーザー登録・ログイン機能

#### **ユーザー登録**

  * **必要な処理**:
    1.  ユーザー名が既に使われていないか`SELECT`文で確認する。
    2.  `password_hash()`でパスワードをハッシュ化する。
    3.  `users`テーブルに`INSERT`文でデータを保存する。
  * **キーとなる構文**:
    ```php
    // パスワードのハッシュ化
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // データの挿入
    $stmt = $pdo->prepare("INSERT INTO users (username, hash) VALUES (?, ?)");
    $stmt->execute([$username, $hash]);
    ```

#### **ログイン**

  * **必要な処理**:
    1.  入力された`username`を元に`SELECT`文でユーザー情報を取得する。
    2.  取得したハッシュ値と、入力されたパスワードを`password_verify()`で照合する。
    3.  成功したら、ユーザーIDなどをセッションに保存する。
  * **キーとなる構文**:
    ```php
    // ユーザー情報の取得
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // パスワードの照合
    if ($user && password_verify($password, $user['hash'])) {
        // ログイン成功
        $_SESSION['user_id'] = $user['id'];
    }
    ```

-----

### \#\#\# 2. 🚀 記事投稿機能（最も複雑な処理）

複数のテーブルにまたがってデータを追加するため、**トランザクション処理**が必須です。これにより、「記事は保存されたけど、タグの保存に失敗した」といったデータ不整合を防ぎます。

  * **必要な処理**:
    1.  `START TRANSACTION`でトランザクションを開始。
    2.  `articles`テーブルに記事本文を`INSERT`。
    3.  `LAST_INSERT_ID()`で今追加した記事のIDを取得。
    4.  入力された各タグについて、`tags`テーブルに存在するか`SELECT`で確認。
    5.  存在しなければ`tags`テーブルに`INSERT`し、そのIDを取得。
    6.  記事IDとタグIDの組み合わせを`article_tags`テーブルに`INSERT`。
    7.  全て成功したら`COMMIT`で処理を確定。失敗したら`ROLLBACK`で全てを元に戻す。
  * **キーとなる構文**:
    ```php
    try {
        $pdo->beginTransaction(); // トランザクション開始

        // 記事をINSERT
        $stmt = $pdo->prepare("INSERT INTO articles (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $title, $content]);
        
        // 直前にINSERTした記事のIDを取得
        $article_id = $pdo->lastInsertId(); 

        // ... タグの処理（SELECT or INSERT） ...

        // 記事とタグを紐付け
        $stmt = $pdo->prepare("INSERT INTO article_tags (article_id, tag_id) VALUES (?, ?)");
        $stmt->execute([$article_id, $tag_id]);

        $pdo->commit(); // 全て成功したら確定
    } catch (Exception $e) {
        $pdo->rollBack(); // 失敗したら全て取り消し
        throw $e;
    }
    ```
    //成功したか否かで、遷移するページとか変えた方が良さそう、失敗してページ遷移、さっき入れたデータも消える、なんてなったら目も当てられない

-----

### \#\#\# 3. ❤️ いいね・コメント機能

  * **いいね登録**:
      * `likes`テーブルに`user_id`と`article_id`を`INSERT`するだけです。複合主キーが重複を防いでくれます。
  * **コメント登録**:
      * `comments`テーブルに`user_id`, `article_id`, `body`を`INSERT`します。

-----

### \#\#\# 4. 📊 データ表示関連

  * **記事のいいね数を取得**:
      * `COUNT()`と`GROUP BY`を使って、記事ごとにいいねの数を集計します。
    <!-- end list -->
    ```sql
    SELECT article_id, COUNT(user_id) AS like_count FROM likes GROUP BY article_id;
    ```
  * **記事に付いているタグを取得**:
      * `JOIN`を使って、複数のテーブルを結合してデータを取得する必要があります。
    <!-- end list -->
    ```sql
    SELECT t.name
    FROM tags t
    JOIN article_tags at ON t.id = at.tag_id
    WHERE at.article_id = ?; -- 特定の記事ID
    ```

-----

### \#\#\# 5. 🔎 Elasticsearchとの連携

  * **必要な処理**:
      * 上記の「記事投稿機能」で、**MySQLへの`COMMIT`が成功した後**に、登録した記事データをElasticsearchに送信してインデックス化する処理を追加します。
      * 記事更新時・削除時も同様に、MySQLでの処理が成功した後にElasticsearchに反映させます。

-----

### \#\#\# 6. 🧹 （将来的に）バッチ処理

  * **必要な処理**:
      * 定期的に（例: 1日1回）、孤児タグを削除するSQLを実行するスクリプトを作成します。
    <!-- end list -->
    ```sql
    DELETE tags FROM tags LEFT JOIN article_tags ON tags.id = article_tags.tag_id WHERE article_tags.tag_id IS NULL;
    ```


  index.phpに対して、不正なパスを受け付ける形になってしまっていないかを確認して対策を取る

  htaccessに対して、実在するファイルへのアクセスというか、許可されたふぁるへのアクセスかどうかを判定するようにしたい