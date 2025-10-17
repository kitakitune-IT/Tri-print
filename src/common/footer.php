<?php
if (!defined('_APP_EXEC')) { die('不正なアクセスです。'); }
?>
    </main>
    <footer>
        <p>&copy; 2025 Tri-Print</p>
    </footer>

    <?php // ★★★★★ここから変更★★★★★ ?>
    <?php if (isset($js_files) && is_array($js_files)): ?>
        <?php foreach ($js_files as $file): ?>
            <script src="<?php echo htmlspecialchars($file, ENT_QUOTES, 'UTF-8'); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

</body>
</html>