<?php
// إعدادات قاعدة البيانات
define('DB_PATH', 'shorturl.db');
define('SITE_URL', 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']));

// إعدادات التطبيق
define('SHORT_URL_LENGTH', 6);
define('MAX_URL_LENGTH', 2000);

// إنشاء قاعدة البيانات إذا لم تكن موجودة
function initDatabase() {
    if (!file_exists(DB_PATH)) {
        $db = new SQLite3(DB_PATH);
        $db->exec('CREATE TABLE IF NOT EXISTS urls (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            long_url TEXT NOT NULL,
            short_code VARCHAR(' . SHORT_URL_LENGTH . ') UNIQUE NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            clicks INTEGER DEFAULT 0
        )');
        $db->close();
    }
}

// تهيئة قاعدة البيانات عند вклю الملف
initDatabase();
?>
