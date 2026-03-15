<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$code = $_GET['code'] ?? '';

if (empty($code)) {
    header("Location: index.php");
    exit;
}

try {
    // Find the URL
    $stmt = $pdo->prepare("SELECT id, long_url FROM urls WHERE short_code = ?");
    $stmt->execute([$code]);
    $url = $stmt->fetch();

    if ($url) {
        // Log the visit
        $stmt = $pdo->prepare("INSERT INTO logs (url_id, ip_address, user_agent, referrer) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $url['id'],
            getClientIP(),
            $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            $_SERVER['HTTP_REFERER'] ?? 'Direct'
        ]);

        // Redirect
        header("Location: " . $url['long_url']);
        exit;
    } else {
        // Code not found, redirect to home with error (optional)
        header("Location: index.php?error=notfound");
        exit;
    }

} catch (PDOException $e) {
    // Silent fail or redirect home
    header("Location: index.php");
    exit;
}
?>
