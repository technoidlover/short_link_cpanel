<?php
$languages = [
    'en' => [
        'title' => 'URL Shortener',
        'subtitle' => 'Shorten your long links and track every click with style.',
        'placeholder' => 'Paste your long URL here...',
        'button' => 'Shorten Now',
        'copy' => 'Copy',
        'copied' => 'Copied!',
        'recent' => 'Your Recent Links',
        'original' => 'Original URL',
        'short' => 'Short Link',
        'stats_link' => 'Track Statistics (Add + to link)',
        'clicks' => 'Clicks',
        'footer' => '&copy; ' . date('Y') . ' NODESIGN Studio',
        'error_invalid' => 'Please enter a valid URL.',
        'error_db' => 'Database error occurred.',
        'success' => 'Your short link is ready!',
        'recent_history' => 'Recent Shortening History',
        'no_history' => 'No links shortened yet.',
        'view_stats' => 'View Stats',
        'stats_title' => 'Access Statistics',
        'total_clicks' => 'Total Clicks',
        'visitor_log' => 'Visitor Log',
        'ip_address' => 'IP Address',
        'user_agent' => 'Browser/Device',
        'time' => 'Time',
        'back_home' => 'Back to Home',
    ],
    'vi' => [
        'title' => 'Rút Gọn Link Cao Cấp',
        'subtitle' => 'Rút gọn liên kết và theo dõi từng lượt nhấn một cách chuyên nghiệp.',
        'placeholder' => 'Dán link dài của bạn vào đây...',
        'button' => 'Rút Gọn Ngay',
        'copy' => 'Sao chép',
        'copied' => 'Đã chép!',
        'recent' => 'Link Đã Rút Gọn',
        'original' => 'Link Gốc',
        'short' => 'Link Ngắn',
        'stats_link' => 'Theo dõi thống kê (Thêm dấu + vào link)',
        'clicks' => 'Lượt Nhấn',
        'footer' => '&copy; ' . date('Y') . ' NODESIGN Studio',
        'error_invalid' => 'Vui lòng nhập URL hợp lệ.',
        'error_db' => 'Có lỗi xảy ra với cơ sở dữ liệu.',
        'success' => 'Link rút gọn của bạn đã sẵn sàng!',
        'recent_history' => 'Lịch sử rút gọn gần đây',
        'no_history' => 'Chưa có link nào được rút gọn.',
        'view_stats' => 'Xem thống kê',
        'stats_title' => 'Thống kê truy cập',
        'total_clicks' => 'Tổng lượt nhấn',
        'visitor_log' => 'Nhật ký khách truy cập',
        'ip_address' => 'Địa chỉ IP',
        'user_agent' => 'Trình duyệt/Thiết bị',
        'time' => 'Thời gian',
        'back_home' => 'Quay lại trang chủ',
    ]
];

// Determine language
session_start();
if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $languages)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$current_lang = $_SESSION['lang'] ?? 'vi'; // Default to Vietnamese
$lang = $languages[$current_lang];
?>
