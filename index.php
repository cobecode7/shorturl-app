<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقصير الروابط - ShortURL</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1 class="logo">🔗 ShortURL</h1>
            <p class="tagline">حوّل روابطك الطويلة إلى روابط قصيرة يسهل مشاركتها</p>
        </header>

        <main class="main-content">
            <div class="shortener-card">
                <form id="shortenForm" class="shorten-form">
                    <div class="input-group">
                        <input type="url" id="longUrl" placeholder="https://example.com/very-long-url-here..." required>
                        <button type="submit" id="shortenBtn">
                            <span>تقصير الرابط</span>
                            <div class="loading-spinner" style="display: none;"></div>
                        </button>
                    </div>
                </form>

                <div id="resultSection" class="result-section" style="display: none;">
                    <div class="success-message">
                        <span>✅ تم تقصير الرابط بنجاح!</span>
                    </div>
                    <div class="short-url-container">
                        <input type="text" id="shortUrl" readonly>
                        <button id="copyBtn" class="copy-btn">نسخ</button>
                    </div>
                    <div class="url-info">
                        <span id="clickCount">النقرات: 0</span>
                        <span id="createdAt">أنشئ: الآن</span>
                    </div>
                </div>
            </div>

            <div class="features">
                <div class="feature-card">
                    <h3>⚡ سريع وسهل</h3>
                    <p>تقصير الروابط في ثوانٍ معدودة</p>
                </div>
                <div class="feature-card">
                    <h3>📊 إحصائيات</h3>
                    <p>تتبع عدد النقرات على روابطك</p>
                </div>
                <div class="feature-card">
                    <h3>📱 متجاوب</h3>
                    <p>يعمل على جميع الأجهزة</p>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
