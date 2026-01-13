<?php
// 司令塔(index.php)経由で実行されたかを確認
if (!defined('_APP_EXEC')) {
    die('不正なアクセスです。');
}
?>

<div class="post-container">
    <form id="post-form" action="/actions/submit_post.php" method="POST">
        
        <div class="post-header">
            <input type="text" id="post-title" name="title" placeholder="記事のタイトル" maxlength="255" required>
        </div>
        
        <div class="post-tags-container">
            <div id="tags-ui"></div>
            <input type="text" id="post-tags-input" placeholder="タグ (半角スペースまたはEnterで確定)">
            <input type="hidden" name="tags" id="hidden-tags">
        </div>
        <div id="tag-limit-warning" class="hidden" style="color: red; font-size: 0.9em; margin-left: 10px;">
            設定できるタグは10個までです！
        </div>

        <div class="post-author-input">
            <label for="post-author">投稿者名:</label>
            <input type="text" id="post-author" name="author" placeholder="名無しの旅人" maxlength="100">
        </div>

        <div class="md-toolbar">
            <div class="md-btn-group md-dropdown">
                <button type="button" id="md-h-insert" class="md-btn md-btn-main">見出し 1 (#)</button>
                <button type="button" id="md-h-toggle" class="md-btn md-btn-toggle">▼</button>
                <div id="md-h-menu" class="md-dropdown-menu hidden">
                    <button type="button" class="md-dropdown-item" data-syntax="# ">見出し 1 (#)</button>
                    <button type="button" class="md-dropdown-item" data-syntax="## ">見出し 2 (##)</button>
                    <button type="button" class="md-dropdown-item" data-syntax="### ">見出し 3 (###)</button>
                    <button type="button" class="md-dropdown-item" data-syntax="#### ">見出し 4 (####)</button>
                    <button type="button" class="md-dropdown-item" data-syntax="##### ">見出し 5 (#####)</button>
                    <button type="button" class="md-dropdown-item" data-syntax="###### ">見出し 6 (######)</button>
                </div>
            </div>
            <button type="button" id="md-bold" class="md-btn" data-wrap="**">**B** (太字)</button>
            <button type="button" id="md-italic" class="md-btn" data-wrap="*">*I* (斜体)</button>
            <button type="button" id="md-quote" class="md-btn" data-prefix="> ">&gt; (引用)</button>
            <button type="button" id="md-ul" class="md-btn" data-prefix="- ">• (リスト)</button>
            <button type="button" id="md-ol" class="md-btn" data-prefix="1. ">1. (番号リスト)</button>
            <div class="md-table-controls">
                <button type="button" id="md-table-insert" class="md-btn">表を挿入</button>
                <label>行:</label>
                <input type="number" id="md-table-rows" value="3" min="1" max="10">
                <label>列:</label>
                <input type="number" id="md-table-cols" value="3" min="1" max="10">
            </div>
            
            <div class="md-helper-toggle">
                <input type="checkbox" id="md-helper-check" checked>
                <label for="md-helper-check">ヘルパーテキスト</label>
            </div>
        </div>

        <div class="post-editor-area">
            <div class="editor-left">
                <textarea id="post-content" name="content" placeholder="記事の本文をMarkdownで入力..." required></textarea>
            </div>
            <div class="editor-right">
                <div id="post-preview" class="markdown-body"></div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-large">記事を投稿する</button>
        </div>
        
    </form>
</div>