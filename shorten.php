<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/lang.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $long_url = trim($_POST['url'] ?? '');

    if (!isValidUrl($long_url)) {
        echo json_encode(['success' => false, 'message' => $lang['error_invalid']]);
        exit;
    }

    try {
        // Check if URL already exists
        $stmt = $pdo->prepare("SELECT short_code FROM urls WHERE long_url = ?");
        $stmt->execute([$long_url]);
        $existing = $stmt->fetch();

        if ($existing) {
            $short_code = $existing['short_code'];
        } else {
            // Generate a unique short code
            do {
                $short_code = generateShortCode();
                $stmt = $pdo->prepare("SELECT id FROM urls WHERE short_code = ?");
                $stmt->execute([$short_code]);
            } while ($stmt->fetch());

            // Insert new URL
            $stmt = $pdo->prepare("INSERT INTO urls (long_url, short_code) VALUES (?, ?)");
            $stmt->execute([$long_url, $short_code]);
        }

        $short_url = BASE_URL . '/' . $short_code;
        echo json_encode([
            'success' => true, 
            'short_url' => $short_url, 
            'message' => $lang['success'],
            'short_code' => $short_code,
            'original_url' => $long_url
        ]);

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $lang['error_db']]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
