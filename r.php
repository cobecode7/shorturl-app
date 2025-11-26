<?php
require_once 'includes/functions.php';

$shortCode = $_GET['c'] ?? '';

if (empty($shortCode)) {
    header('HTTP/1.0 404 Not Found');
    echo 'الرابط غير موجود';
    exit;
}

$longUrl = getLongUrl($shortCode);

if ($longUrl) {
    // زيادة عداد النقرات
    incrementClicks($shortCode);
    
    // إعادة التوجيه
    header('Location: ' . $longUrl, true, 301);
    exit;
} else {
    header('HTTP/1.0 404 Not Found');
    echo 'الرابط غير موجود';
    exit;
}
?>
