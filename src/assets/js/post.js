// post.js

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 0. 共通要素の取得 ---
    const contentInput = document.getElementById('post-content');
    const previewOutput = document.getElementById('post-preview');
    
    // ★★★★★ ここから変更 ★★★★★
    // プレースホルダー機能のための要素
    const helperCheck = document.getElementById('md-helper-check');
    // HTMLに要素がなくてもエラーにならないよう、nullチェック
    let isPlaceholderEnabled = helperCheck ? helperCheck.checked : false;
    
    if (helperCheck) {
        helperCheck.addEventListener('change', () => {
            isPlaceholderEnabled = helperCheck.checked;
        });
    }

    // プレースホルダーテキストの定義 (table_cell を復活)
    const PLACEHOLDERS = {
        text: 'ここに文章を入力',
        heading: 'ここに見出しが入ります',
        quote: '引用文 (空行で引用を終了)',
        table_cell: '(空行で表を終了)'
    };
    // ★★★★★ ここまで変更 ★★★★★


    // ===================================
    // --- 1. タグ入力処理 ---
    // ===================================
    // (変更なし)
    const tagsInput = document.getElementById('post-tags-input');
    const tagsUI = document.getElementById('tags-ui');
    const tagWarning = document.getElementById('tag-limit-warning');
    let tags = []; 
    const TAG_LIMIT = 10; 

    function updateTagsUI() {
        tagsUI.innerHTML = ''; 
        tags.forEach(tag => {
            const tagEl = document.createElement('span');
            tagEl.className = 'tag-item';
            tagEl.innerText = tag;
            const removeBtn = document.createElement('span');
            removeBtn.className = 'tag-remove';
            removeBtn.innerText = '×';
            removeBtn.onclick = () => removeTag(tag);
            tagEl.appendChild(removeBtn);
            tagsUI.appendChild(tagEl);
        });
        checkTagLimit();
    }
    function addTag(tag) {
        const tagName = tag.trim();
        if (tagName && !tags.includes(tagName)) {
            if (tags.length >= TAG_LIMIT) {
                tagWarning.classList.remove('hidden');
                return;
            }
            tags.push(tagName);
            updateTagsUI();
        }
    }
    function removeTag(tagToRemove) {
        tags = tags.filter(tag => tag !== tagToRemove);
        updateTagsUI();
    }
    function checkTagLimit() {
        if (tags.length < TAG_LIMIT) {
            tagWarning.classList.add('hidden');
        }
    }
    tagsInput.addEventListener('keydown', (e) => {
        if (e.key === ' ' || e.key === 'Enter') {
            e.preventDefault(); 
            addTag(tagsInput.value);
            tagsInput.value = ''; 
        }
    });

    // 最新部分、フォーム送信時にタグを分解して隠しフィールドへセット
    const postForm = document.getElementById('post-form');
    const hiddenTagsInput = document.getElementById('hidden-tags');

    if (postForm) {
        postForm.addEventListener('submit', (e) => {
            
            // 配列 tags をカンマ区切りの文字列に変換して隠しフィールドにセット
            hiddenTagsInput.value = tags.join(',');
        });
    }


    // ===================================
    // --- 2. Markdownプレビュー処理 ---
    // ===================================
    // (変更なし)
    if (typeof marked === 'undefined') {
        console.error('Marked.jsが読み込まれていません。');
        previewOutput.innerText = 'プレビュー機能の読み込みに失敗しました。';
    } else {
        marked.setOptions({
            sanitize: true, 
            breaks: true 
        });
        
        previewOutput.innerHTML = marked.parse(contentInput.value || '');
        contentInput.addEventListener('input', (e) => {
            previewOutput.innerHTML = marked.parse(e.target.value);
        });
    }
    function updatePreview() {
        if (typeof marked !== 'undefined') {
            previewOutput.innerHTML = marked.parse(contentInput.value);
        }
    }

    // ===================================
    // --- 3. Markdownヘルパーボタン処理 ---
    // ===================================

    // --- 汎用的な構文挿入関数 (変更なし) ---
    function insertSyntax(prefix, suffix = '', placeholder) {
        const start = contentInput.selectionStart;
        const end = contentInput.selectionEnd;
        const text = contentInput.value;

        if (isPlaceholderEnabled && placeholder && start === end) {
            const fullInsertion = prefix + placeholder + suffix;
            contentInput.value = text.substring(0, start) + fullInsertion + text.substring(end);

            const highlightStart = start + prefix.length;
            const highlightEnd = highlightStart + placeholder.length;
            contentInput.focus();
            contentInput.setSelectionRange(highlightStart, highlightEnd);
        
        } else {
            const selectedText = text.substring(start, end);
            const replacement = prefix + selectedText + suffix;
            contentInput.value = text.substring(0, start) + replacement + text.substring(end);

            if (start === end) {
                contentInput.setSelectionRange(start + prefix.length, start + prefix.length);
            } else {
                contentInput.setSelectionRange(start + replacement.length, start + replacement.length);
            }
            contentInput.focus();
        }
        updatePreview();
    }
    
    function insertLinePrefix(prefix, placeholder) {
        const start = contentInput.selectionStart;
        const end = contentInput.selectionEnd;
        let text = contentInput.value;
        let lineStart = text.lastIndexOf('\n', start - 1) + 1;

        if (isPlaceholderEnabled && placeholder && start === end) {
            const fullInsertion = prefix + placeholder;
            contentInput.value = text.substring(0, lineStart) + fullInsertion + text.substring(lineStart, end) + text.substring(end);
            
            const highlightStart = lineStart + prefix.length;
            const highlightEnd = highlightStart + placeholder.length;
            contentInput.focus();
            contentInput.setSelectionRange(highlightStart, highlightEnd);
        
        } else {
            let selectedLines = text.substring(lineStart, end);
            let newLines = selectedLines.split('\n').map(line => prefix + line).join('\n');
            if (start === end) { 
                newLines = prefix + text.substring(lineStart, end);
            }

            contentInput.value = text.substring(0, lineStart) + newLines + text.substring(end);
            contentInput.focus();
            contentInput.setSelectionRange(start + prefix.length, end + (newLines.length - (selectedLines || '').length));
        }
        updatePreview();
    }


    // --- 各ボタンへのイベント割り当て ---
    // (見出し、太字、斜体、引用、リスト、番号リスト は変更なし)

    // 1. 見出しプルダウン
    let currentHeadingSyntax = '# '; 
    const hInsertBtn = document.getElementById('md-h-insert');
    const hToggleBtn = document.getElementById('md-h-toggle');
    const hMenu = document.getElementById('md-h-menu');
    let isHeadingMenuOpen = false;
    function setHeadingMenuOpen(isOpen) {
        isHeadingMenuOpen = isOpen;
        if (isOpen) { hMenu.classList.remove('hidden'); } else { hMenu.classList.add('hidden'); }
    }
    function updateHeadingSelection(selectedItem) {
        hMenu.querySelectorAll('.md-dropdown-item').forEach(item => {
            item.classList.remove('selected');
        });
        if(selectedItem) { selectedItem.classList.add('selected'); }
    }
    hToggleBtn.addEventListener('click', (e) => { e.preventDefault(); setHeadingMenuOpen(!isHeadingMenuOpen); });
    hMenu.querySelectorAll('.md-dropdown-item').forEach(item => {
        if (item.getAttribute('data-syntax') === currentHeadingSyntax) { updateHeadingSelection(item); }
        item.addEventListener('click', (e) => {
            e.preventDefault();
            const target = e.currentTarget; 
            currentHeadingSyntax = target.getAttribute('data-syntax');
            hInsertBtn.innerText = target.innerText; 
            setHeadingMenuOpen(false); 
            updateHeadingSelection(target); 
        });
    });
    hInsertBtn.addEventListener('click', (e) => {
        e.preventDefault();
        insertLinePrefix(currentHeadingSyntax, PLACEHOLDERS.heading); 
    });

    // 2. 太字 (B)
    document.getElementById('md-bold').addEventListener('click', (e) => {
        e.preventDefault();
        insertSyntax('**', '**', PLACEHOLDERS.text);
    });
    // 3. 斜体 (I)
    document.getElementById('md-italic').addEventListener('click', (e) => {
        e.preventDefault();
        insertSyntax('*', '*', PLACEHOLDERS.text);
    });
    // 4. 引用 (>)
    document.getElementById('md-quote').addEventListener('click', (e) => {
        e.preventDefault();
        insertLinePrefix('> ', PLACEHOLDERS.quote);
    });
    // 5. リスト (-)
    document.getElementById('md-ul').addEventListener('click', (e) => {
        e.preventDefault();
        insertLinePrefix('- ', PLACEHOLDERS.text);
    });
    // 6. 番号付きリスト (1.)
    document.getElementById('md-ol').addEventListener('click', (e) => {
        e.preventDefault();
        const start = contentInput.selectionStart;
        const end = contentInput.selectionEnd;
        let text = contentInput.value;
        let lineStart = text.lastIndexOf('\n', start - 1) + 1;
        let selectedLines = text.substring(lineStart, end);
        if (selectedLines.includes('\n')) {
            let count = 1;
            let newLines = selectedLines.split('\n').map(line => (count++) + '. ' + line).join('\n');
            contentInput.value = text.substring(0, lineStart) + newLines + text.substring(end);
            contentInput.focus();
            contentInput.setSelectionRange(start, end + (newLines.length - selectedLines.length));
            updatePreview();
        } else {
            insertLinePrefix('1. ', PLACEHOLDERS.text);
        }
    });

    // ★★★★★ ここから変更 ★★★★★
    // 7. テーブル (プレースホルダー 'テキスト' を1マスだけ挿入)
    const tableInsertBtn = document.getElementById('md-table-insert');
    
    tableInsertBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const rows = document.getElementById('md-table-rows').value || 3;
        const cols = document.getElementById('md-table-cols').value || 3;
        
        // グローバルなプレースホルダーを使用
        const placeholderText = PLACEHOLDERS.table_cell;

        let table = '\n'; 
        table += '|';
        for (let c = 0; c < cols; c++) table += ' 見出し |';
        table += '\n';
        
        table += '|';
        for (let c = 0; c < cols; c++) {
            // 1列目だけ 'テキスト' の文字幅に合わせる
            if (c === 0) {
                // 'テキスト' (半角4文字) に合わせる
                table += ` :---- |`;
            } else {
                table += ' :--- |';
            }
        }
        table += '\n';
        
        for (let r = 0; r < rows - 1; r++) { 
            table += '|';
            for (let c = 0; c < cols; c++) {
                // 1行目・1列目のセルにだけプレースホルダーを挿入
                if (r === 0 && c === 0) {
                    table += ` ${placeholderText} |`;
                } else {
                    table += ' 　　 |'; //
                }
            }
            table += '\n';
        }
        
        // ハイライト機能 のため、insertSyntax を使わずに手動で挿入
        const start = contentInput.selectionStart;
        const text = contentInput.value;
        contentInput.value = text.substring(0, start) + table + text.substring(start);
        contentInput.focus();

        // ヘルパーが有効な場合のみハイライト
        if (isPlaceholderEnabled) {
            // 挿入したテーブル内のプレースホルダーテキスト を探す
            const placeholderIndex = start + table.indexOf(placeholderText);
            if (placeholderIndex > start) {
                const highlightStart = placeholderIndex;
                const highlightEnd = placeholderIndex + placeholderText.length;
                contentInput.setSelectionRange(highlightStart, highlightEnd);
            }
        } else {
            // カーソルを末尾に
            contentInput.setSelectionRange(start + table.length, start + table.length);
        }
        updatePreview();
    });
    // ★★★★★ ここまで変更 ★★★★★


    // --- メニューの外側をクリックしたら閉じる処理 ---
    // (変更なし)
    document.addEventListener('click', (e) => {
        if (isHeadingMenuOpen && !hToggleBtn.contains(e.target) && !hInsertBtn.contains(e.target) && !hMenu.contains(e.target)) {
            setHeadingMenuOpen(false); 
        }
    });

    // ===================================
    // --- 4. リストの自動継続 ---
    // ===================================
    // (変更なし)
    contentInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            const start = contentInput.selectionStart;
            const text = contentInput.value;
            const lineStart = text.lastIndexOf('\n', start - 1) + 1;
            const currentLine = text.substring(lineStart, start);

            const olMatch = currentLine.match(/^(\d+)\.\s+/);
            if (olMatch) {
                e.preventDefault();
                const nextNum = parseInt(olMatch[1], 10) + 1;
                insertSyntax('\n' + nextNum + '. ');
                return;
            }

            const ulMatch = currentLine.match(/^([-*+])\s+/);
            if (ulMatch) {
                e.preventDefault();
                const listMarker = ulMatch[1];
                insertSyntax('\n' + listMarker + ' ');
                return;
            }
        }
    });

    // ===================================
    // --- 5. 画像アップロード処理 ---
    // ===================================
    
    // HTML側に以下のIDを持つ要素がある前提で動作します
    // ボタン: id="upload-btn"
    // 隠しinput: id="file-input"
    // ステータス表示: id="upload-status"
    
    const uploadBtn = document.getElementById('upload-btn');
    const fileInput = document.getElementById('file-input');
    const uploadStatus = document.getElementById('upload-status');

    // 画像挿入ヘルパー関数
    function insertImageMarkdown(name, url) {
        const markdown = `\n![${name}](${url})\n`;
        const start = contentInput.selectionStart;
        const end = contentInput.selectionEnd;
        const text = contentInput.value;

        // カーソル位置に挿入
        contentInput.value = text.substring(0, start) + markdown + text.substring(end);
        
        // カーソルを挿入後の位置へ移動してフォーカス
        const newPos = start + markdown.length;
        contentInput.setSelectionRange(newPos, newPos);
        contentInput.focus();
        
        // プレビュー更新
        updatePreview(); 
    }

    // 実際のアップロード処理を行う関数
    function uploadImage(file) {
        if (!uploadStatus) return;

        // UI更新
        uploadStatus.innerText = 'アップロード中...';
        if (uploadBtn) uploadBtn.disabled = true;

        const formData = new FormData();
        formData.append('image', file);

        fetch('/actions/upload_image.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                insertImageMarkdown(data.name, data.url);
                uploadStatus.innerText = '挿入しました！';
            } else {
                uploadStatus.innerText = 'エラー: ' + (data.error || '不明なエラー');
            }
        })
        .catch(err => {
            console.error(err);
            uploadStatus.innerText = '通信エラー';
        })
        .finally(() => {
            if (uploadBtn) uploadBtn.disabled = false;
            if (fileInput) fileInput.value = ''; // inputをリセット
            setTimeout(() => { uploadStatus.innerText = ''; }, 3000);
        });
    }

    // A. 「画像を挿入」ボタンをクリックした時の処理
    if (uploadBtn && fileInput) {
        uploadBtn.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                uploadImage(fileInput.files[0]);
            }
        });
    }

    // B. テキストエリアへの「ペースト」時の処理
    if (contentInput) {
        contentInput.addEventListener('paste', (e) => {
            const items = (e.clipboardData || e.originalEvent.clipboardData).items;
            
            for (const item of items) {
                if (item.kind === 'file' && item.type.startsWith('image/')) {
                    // 画像ファイルが見つかった場合
                    e.preventDefault(); // デフォルトの貼り付けをキャンセル
                    const file = item.getAsFile();
                    uploadImage(file);
                    return; // 1枚処理したら終了
                }
            }
        });
    }
});