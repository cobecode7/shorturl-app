<?php
require_once 'includes/functions.php';

echo "<h1>🧪 اختبار سريع للتطبيق</h1>";

// اختبار قاعدة البيانات
if (file_exists('shorturl.db')) {
    echo "✅ قاعدة البيانات موجودة<br>";
} else {
    echo "❌ قاعدة البيانات غير موجودة<br>";
}

// اختبار وظيفة توليد الرموز
$test_code = generateShortCode();
echo "✅ رمز اختبار: $test_code<br>";

// اختبار حفظ رابط
$test_url = "https://www.example.com/test-" . time();
if (saveUrl($test_url, $test_code)) {
    echo "✅ تم حفظ الرابط الاختباري<br>";
    
    // اختبار الاسترجاع
    $retrieved = getLongUrl($test_code);
    if ($retrieved === $test_url) {
        echo "✅ تم استرجاع الرابط بنجاح<br>";
    }
}

echo "<p><a href='index.php'>➡️ انتقل إلى التطبيق الرئيسي</a></p>";
?>
