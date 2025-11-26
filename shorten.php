<?php
require_once 'includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$longUrl = $_POST['long_url'] ?? '';

// التحقق من وجود الرابط
if (empty($longUrl)) {
    echo json_encode(['success' => false, 'error' => 'الرابط مطلوب']);
    exit;
}

// التحقق من صحة الرابط
if (!isValidUrl($longUrl)) {
    echo json_encode(['success' => false, 'error' => 'الرابط غير صحيح']);
    exit;
}

// التحقق من طول الرابط
if (strlen($longUrl) > MAX_URL_LENGTH) {
    echo json_encode(['success' => false, 'error' => 'الرابط طويل جداً']);
    exit;
}

// توليد رمز قصير فريد
$maxAttempts = 10;
$shortCode = '';

for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
    $shortCode = generateShortCode();
    
    // التحقق من أن الرمز غير مستخدم
    if (!getLongUrl($shortCode)) {
        break;
    }
    
    $shortCode = ''; // Reset if not unique
}

if (empty($shortCode)) {
    echo json_encode(['success' => false, 'error' => 'فشل في توليد رمز فريد']);
    exit;
}

// حفظ الرابط في قاعدة البيانات
if (saveUrl($longUrl, $shortCode)) {
    $shortUrl = SITE_URL . '/r.php?c=' . $shortCode;
    echo json_encode([
        'success' => true,
        'short_url' => $shortUrl,
        'clicks' => 0
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'فشل في حفظ الرابط']);
}
?>
