<?php
require_once 'config/db.php';
require_once 'includes/lang.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['title']; ?></title>
    <meta name="description" content="<?php echo $lang['subtitle']; ?>">
    <meta name="author" content="NODESIGN Studio">
    
    <!-- SEO Tags -->
    <meta property="og:title" content="<?php echo $lang['title']; ?>">
    <meta property="og:description" content="<?php echo $lang['subtitle']; ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="logo.png">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="logo.png" type="image/png">
</head>
<body>
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <nav class="lang-nav">
        <a href="?lang=vi" class="<?php echo $current_lang == 'vi' ? 'active' : ''; ?>">VN</a>
        <a href="?lang=en" class="<?php echo $current_lang == 'en' ? 'active' : ''; ?>">EN</a>
    </nav>

    <div class="container">
        <header>
            <img src="logo.png" alt="NODESIGN Studio" class="logo">
            <h1><?php echo $lang['title']; ?></h1>
            <p class="subtitle"><?php echo $lang['subtitle']; ?></p>
        </header>

        <main class="glass-card">
            <form id="shorten-form">
                <div class="form-group">
                    <input type="url" id="url-input" placeholder="<?php echo $lang['placeholder']; ?>" required>
                    <button type="submit">
                        <span class="btn-text"><?php echo $lang['button']; ?></span>
                        <span class="btn-loader" style="display: none;">...</span>
                    </button>
                </div>
                <div id="message"></div>
            </form>

            <div id="result-area" class="result-section">
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <div class="short-link-box">
                        <div style="flex: 1;">
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 5px;"><?php echo $lang['short']; ?></p>
                            <a href="#" id="short-url" class="short-url-text" target="_blank"></a>
                        </div>
                        <button class="copy-button" id="copy-btn" data-copied-text="<?php echo $lang['copied']; ?>">
                            <?php echo $lang['copy']; ?>
                        </button>
                    </div>

                    <div class="short-link-box" style="border-style: dashed; border-color: var(--primary-color);">
                        <div style="flex: 1;">
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 5px;"><?php echo $lang['stats_link']; ?></p>
                            <a href="#" id="stats-url" class="short-url-text" target="_blank" style="color: var(--accent-color);"></a>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <p><?php echo $lang['footer']; ?></p>
        </footer>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
