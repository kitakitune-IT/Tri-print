承知いたしました。
いただいた訂正・追加要件に基づき、投稿ページ（`feature/post`）開発のToDoリストを「最低限の機能」と「より良くするための作業」に分けて整理しました。

---

## todo_post: 投稿ページ開発タスク

### Phase 1: 最低限の機能（MVP）

まず、記事を安全に投稿し、保存するために必要な中核機能です。

**1. 前提：ログイン機能の実装**
（現在の `header.php` ではセッションがコメントアウトされており、ユーザーのなりすまし防止 のためにもセッション管理が必須です）

* [ ] `header.php` 等で `session_start()` を有効化する。
* [ ] ログインページ（`/login`）のルーティングとフォームを作成する。
* [ ] ログイン処理を実装し、成功時に `$_SESSION['user_id']` にユーザーIDを格納する。
* [ ] 投稿ページ（`/post`）へのアクセス時に `$_SESSION['user_id']` をチェックし、非ログインユーザーはログインページへリダイレクトする。

**2. 投稿ページの基本機能**
* [ ] `index.php` に `case 'post':` のルーティングを追加し、`pages/post.php` を読み込むようにする。
* [ ] `pages/post.php` に、`method="POST"` のフォームを作成する。
    * [ ] 記事タイトル (`<input type="text" name="title">`)
    * [ ] タグ (`<input type="text" name="tags">`)
    * [ ] 本文 (`<textarea name="content"></textarea>`)
* [ ] **セキュリティ①（CSRF対策）:** フォーム表示時にセッションにトークンを保存し、`<input type="hidden">` で埋め込む。POST受信時にそのトークンを検証する。

**3. POST受信とデータ処理**
* [ ] `pages/post.php` の上部（または専用エンドポイント）で `$_SERVER['REQUEST_METHOD'] === 'POST'` を判定するロジックを実装する。
* [ ] **セキュリティ②（XSS対策）:** `$_POST` から受け取った全データに対し、バリデーション（空チェックなど）と `htmlspecialchars()` によるエスケープ処理を必須で行う。
* [ ] **タグ処理:** `tags` の文字列を、正規表現（`preg_split` など）を使って半角または全角スペースで配列に分割する。
* [ ] **DB保存 (MySQL):**
    * [ ] `articles` テーブルに、タイトル、本文、`user_id`（`$_SESSION['user_id']` から取得）を `INSERT` する。
    * [ ] 分割したタグを `tags` テーブルに `INSERT IGNORE` などで保存（重複回避）。
    * [ ] 取得した `article_id` と `tag_id` を `article_tags` テーブルに `INSERT` して紐付ける。
* [ ] **DB保存 (Elasticsearch):** MySQLに保存した記事データをElasticsearchにインデックスする。
* [ ] **リダイレクトと通知:**
    * [ ] 処理完了後、セッションに「投稿が完了しました。」というフラッシュメッセージ（例: `$_SESSION['flash_message']`）を保存する。
    * [ ] `header('Location: /')` などでリダイレクトする。

**4. 完了通知の表示**
* [ ] `header.php` や `home.php` など、リダイレクト先の共通部分で `$_SESSION['flash_message']` が存在するかチェックする。
* [ ] 存在すればメッセージを表示し、その後 `unset()` でセッションから削除する（一度だけ表示するため）。

---

### Phase 2: より良くするための作業（将来的な改善）

MVPが完成した後、ユーザー体験を向上させるための機能です。

* [ ] **Markdownヘルパー:** 本文フォーム（`<textarea>`）の上部に、「見出し」「太字」などのMarkdown記法を挿入する補助ボタンをJavaScriptで実装する。
* [ ] **リアルタイムプレビュー:** ページレイアウトを左右2分割に変更する。
* [ ] **リアルタイムプレビュー:** 左側の `<textarea>` に入力されたMarkdown記法を、JavaScript（Marked.jsなどのライブラリ）でHTMLに変換し、リアルタイムで右側に表示する。