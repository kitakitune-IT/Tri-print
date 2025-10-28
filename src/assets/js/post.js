// post.js

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 0. 共通要素の取得 ---
    const contentInput = document.getElementById('post-content');
    const previewOutput = document.getElementById('post-preview');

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


    // ===================================
    // --- 2. Markdownプレビュー処理 ---
    // ===================================
    // (変更なし)
    if (typeof marked === 'undefined') {
        console.error('Marked.jsが読み込まれていません。');
        previewOutput.innerText = 'プレビュー機能の読み込みに失敗しました。';
    } else {
        marked.setOptions({ sanitize: true });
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
    function insertSyntax(prefix, suffix = '') {
        const start = contentInput.selectionStart;
        const end = contentInput.selectionEnd;
        const text = contentInput.value;
        const selectedText = text.substring(start, end);
        const replacement = prefix + selectedText + suffix;
        contentInput.value = text.substring(0, start) + replacement + text.substring(end);
        if (start === end) {
            contentInput.setSelectionRange(start + prefix.length, start + prefix.length);
        } else {
            contentInput.setSelectionRange(start + replacement.length, start + replacement.length);
        }
        contentInput.focus();
        updatePreview();
    }
    function insertLinePrefix(prefix) {
        const start = contentInput.selectionStart;
        const end = contentInput.selectionEnd;
        let text = contentInput.value;
        let lineStart = text.lastIndexOf('\n', start - 1) + 1;
        let selectedLines = text.substring(lineStart, end);
        let newLines = selectedLines.split('\n').map(line => prefix + line).join('\n');
        if (start === end) {
            newLines = prefix + text.substring(lineStart, end);
        }
        contentInput.value = text.substring(0, lineStart) + newLines + text.substring(end);
        contentInput.focus();
        contentInput.setSelectionRange(start + prefix.length, end + (newLines.length - (selectedLines || '').length));
        updatePreview();
    }


    // --- 各ボタンへのイベント割り当て ---

    // ★★★★★ ここから変更 ★★★★★
    // 1. 見出しプルダウン
    let currentHeadingSyntax = '# '; // ★ デフォルトを '## ' から '# ' に変更
    const hInsertBtn = document.getElementById('md-h-insert');
    const hToggleBtn = document.getElementById('md-h-toggle');
    const hMenu = document.getElementById('md-h-menu');
    let isHeadingMenuOpen = false;

    function setHeadingMenuOpen(isOpen) {
        isHeadingMenuOpen = isOpen;
        if (isOpen) {
            hMenu.classList.remove('hidden');
        } else {
            hMenu.classList.add('hidden');
        }
    }
    
    // ★ 選択状態をUIに反映する関数を追加
    function updateHeadingSelection(selectedItem) {
        // 1. まず全ての .selected を外す
        hMenu.querySelectorAll('.md-dropdown-item').forEach(item => {
            item.classList.remove('selected');
        });
        // 2. 選択されたものに .selected を付ける
        if(selectedItem) {
            selectedItem.classList.add('selected');
        }
    }

    hToggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        setHeadingMenuOpen(!isHeadingMenuOpen); 
    });

    hMenu.querySelectorAll('.md-dropdown-item').forEach(item => {
        // ★ 初期状態（見出し1）を選択済みにする
        if (item.getAttribute('data-syntax') === currentHeadingSyntax) {
            updateHeadingSelection(item);
        }
        
        // ★ クリック時のロジックを修正
        item.addEventListener('click', (e) => {
            e.preventDefault();
            const target = e.currentTarget; // e.target から e.currentTarget に変更
            currentHeadingSyntax = target.getAttribute('data-syntax');
            hInsertBtn.innerText = target.innerText; 
            setHeadingMenuOpen(false); // 選択したら閉じる
            updateHeadingSelection(target); // ★ 選択状態のUIを更新
        });
    });

    hInsertBtn.addEventListener('click', (e) => {
        e.preventDefault();
        insertLinePrefix(currentHeadingSyntax); 
    });
    // ★★★★★ ここまで変更 ★★★★★


    // (2. 太字, 3. 斜体, 4. 引用, 5. リスト, 6. 番号リスト は変更なし)
    document.getElementById('md-bold').addEventListener('click', (e) => {
        e.preventDefault();
        insertSyntax('**', '**');
    });
    document.getElementById('md-italic').addEventListener('click', (e) => {
        e.preventDefault();
        insertSyntax('*', '*');
    });
    document.getElementById('md-quote').addEventListener('click', (e) => {
        e.preventDefault();
        insertLinePrefix('> ');
    });
    document.getElementById('md-ul').addEventListener('click', (e) => {
        e.preventDefault();
        insertLinePrefix('- ');
    });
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
        } else {
            insertLinePrefix('1. ');
        }
        updatePreview();
    });

    // 7. テーブル (変更なし)
    const tableInsertBtn = document.getElementById('md-table-insert');
    
    tableInsertBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const rows = document.getElementById('md-table-rows').value || 3;
        const cols = document.getElementById('md-table-cols').value || 3;
        
        let table = '\n'; 
        table += '|';
        for (let c = 0; c < cols; c++) table += ' 見出し |';
        table += '\n';
        table += '|';
        for (let c = 0; c < cols; c++) table += ' :--- |';
        table += '\n';
        for (let r = 0; r < rows - 1; r++) { 
            table += '|';
            for (let c = 0; c < cols; c++) table += ' 　T |'; 
            table += '\n';
        }
        insertSyntax(table);
    });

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

});