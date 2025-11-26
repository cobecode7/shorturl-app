<?php
require_once 'config.php';

// توليد رمز قصير فريد
function generateShortCode($length = SHORT_URL_LENGTH) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $code;
}

// التحقق من صحة URL
function isValidUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

// حفظ الرابط في قاعدة البيانات
function saveUrl($longUrl, $shortCode) {
    $db = new SQLite3(DB_PATH);
    $stmt = $db->prepare('INSERT INTO urls (long_url, short_code) VALUES (:long_url, :short_code)');
    $stmt->bindValue(':long_url', $longUrl, SQLITE3_TEXT);
    $stmt->bindValue(':short_code', $shortCode, SQLITE3_TEXT);
    $result = $stmt->execute();
    $db->close();
    return $result;
}

// الحصول على الرابط الأصلي من الرمز القصير
function getLongUrl($shortCode) {
    $db = new SQLite3(DB_PATH);
    $stmt = $db->prepare('SELECT long_url FROM urls WHERE short_code = :short_code');
    $stmt->bindValue(':short_code', $shortCode, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $db->close();
    return $row ? $row['long_url'] : false;
}

// زيادة عداد النقرات
function incrementClicks($shortCode) {
    $db = new SQLite3(DB_PATH);
    $stmt = $db->prepare('UPDATE urls SET clicks = clicks + 1 WHERE short_code = :short_code');
    $stmt->bindValue(':short_code', $shortCode, SQLITE3_TEXT);
    $stmt->execute();
    $db->close();
}
?>
