// DOM Elements
const shortenForm = document.getElementById('shortenForm');
const longUrlInput = document.getElementById('longUrl');
const shortenBtn = document.getElementById('shortenBtn');
const resultSection = document.getElementById('resultSection');
const shortUrlInput = document.getElementById('shortUrl');
const copyBtn = document.getElementById('copyBtn');
const clickCount = document.getElementById('clickCount');
const createdAt = document.getElementById('createdAt');

// نسخ الرابط إلى الحافظة
copyBtn.addEventListener('click', async () => {
    try {
        await navigator.clipboard.writeText(shortUrlInput.value);
        copyBtn.textContent = 'تم النسخ!';
        copyBtn.style.background = '#17a2b8';
        
        setTimeout(() => {
            copyBtn.textContent = 'نسخ';
            copyBtn.style.background = '#28a745';
        }, 2000);
    } catch (err) {
        console.error('Failed to copy: ', err);
    }
});

// معالجة نموذج التقصير
shortenForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const longUrl = longUrlInput.value.trim();
    
    if (!isValidUrl(longUrl)) {
        alert('يرجى إدخال رابط صحيح');
        return;
    }
    
    // عرض حالة التحميل
    shortenBtn.disabled = true;
    shortenBtn.querySelector('span').textContent = 'جاري التقصير...';
    shortenBtn.querySelector('.loading-spinner').style.display = 'block';
    
    try {
        const response = await fetch('shorten.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `long_url=${encodeURIComponent(longUrl)}`
        });
        
        const data = await response.json();
        
        if (data.success) {
            // عرض النتيجة
            shortUrlInput.value = data.short_url;
            clickCount.textContent = `النقرات: ${data.clicks}`;
            createdAt.textContent = `أنشئ: ${new Date().toLocaleString('ar-EG')}`;
            resultSection.style.display = 'block';
            
            // تمرير للنتيجة
            resultSection.scrollIntoView({ behavior: 'smooth' });
        } else {
            alert(data.error || 'حدث خطأ أثناء تقصير الرابط');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('حدث خطأ في الاتصال بالخادم');
    } finally {
        // إعادة تعيين الزر
        shortenBtn.disabled = false;
        shortenBtn.querySelector('span').textContent = 'تقصير الرابط';
        shortenBtn.querySelector('.loading-spinner').style.display = 'none';
    }
});

// التحقق من صحة URL
function isValidUrl(string) {
    try {
        new URL(string);
        return true;
    } catch (_) {
        return false;
    }
}

// تحسين تجربة المستخدم: تفعيل الزر عند الكتابة
longUrlInput.addEventListener('input', () => {
    shortenBtn.disabled = !longUrlInput.value.trim();
});
