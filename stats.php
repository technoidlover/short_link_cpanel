<?php
require_once 'config/db.php';
require_once 'includes/lang.php';

$code = $_GET['code'] ?? '';

if (empty($code)) {
    header("Location: index.php");
    exit;
}

try {
    // Get URL info
    $stmt = $pdo->prepare("SELECT id, long_url, short_code, created_at FROM urls WHERE short_code = ?");
    $stmt->execute([$code]);
    $url = $stmt->fetch();

    if (!$url) {
        header("Location: index.php?error=notfound");
        exit;
    }

    // Get click count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM logs WHERE url_id = ?");
    $stmt->execute([$url['id']]);
    $clicks = $stmt->fetch()['count'];

    // Get detailed logs
    $stmt = $pdo->prepare("SELECT ip_address, user_agent, referrer, clicked_at FROM logs WHERE url_id = ? ORDER BY clicked_at DESC LIMIT 50");
    $stmt->execute([$url['id']]);
    $logs = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['stats_title']; ?> - <?php echo $code; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stats-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 16px;
            text-align: center;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-color);
        }
        .table-container {
            overflow-x: auto;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 16px;
            padding: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid var(--glass-border);
        }
        th { color: var(--text-muted); font-weight: 600; }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
        }
        .back-btn:hover { color: white; }
    </style>
</head>
<body>
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <div class="container">
        <header>
            <a href="index.php" class="back-btn">← <?php echo $lang['back_home']; ?></a>
            <h1><?php echo $lang['stats_title']; ?></h1>
            <p class="subtitle">/<?php echo $code; ?></p>
        </header>

        <main class="glass-card">
            <div class="stats-grid">
                <div class="stats-item">
                    <p class="stats-number"><?php echo $clicks; ?></p>
                    <p><?php echo $lang['total_clicks']; ?></p>
                </div>
                <div class="stats-item">
                    <p style="word-break: break-all; color: var(--text-muted); font-size: 0.8rem;"><?php echo htmlspecialchars($url['long_url']); ?></p>
                    <p><?php echo $lang['original']; ?></p>
                </div>
            </div>

            <h3><?php echo $lang['visitor_log']; ?></h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><?php echo $lang['ip_address']; ?></th>
                            <th><?php echo $lang['user_agent']; ?></th>
                            <th><?php echo $lang['time']; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($log['ip_address']); ?></td>
                            <td title="<?php echo htmlspecialchars($log['user_agent']); ?>">
                                <?php 
                                    $ua = htmlspecialchars($log['user_agent']);
                                    echo strlen($ua) > 30 ? substr($ua, 0, 30) . '...' : $ua;
                                ?>
                            </td>
                            <td><?php echo $log['clicked_at']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted);"><?php echo $lang['no_history']; ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
