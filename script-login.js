// معالجة تسجيل الدخول
function handleLogin(event) {
    event.preventDefault();

    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value.trim();
    const rememberMe = document.getElementById('rememberMe').checked;

    // تنظيف الأخطاء السابقة
    clearErrors(['emailError', 'passwordError']);

    // تعطيل الزر
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري التحميل...';

    // إرسال البيانات إلى الخادم
    fetch('api/login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            email: email,
            password: password,
            rememberMe: rememberMe
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // عرض رسالة النجاح
            const successMsg = document.getElementById('successMessage');
            if (successMsg) {
                successMsg.style.display = 'block';
            }

            // إعادة التوجيه إلى لوحة التحكم
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 1500);
        } else {
            // عرض الأخطاء
            submitBtn.disabled = false;
            submitBtn.textContent = 'دخول';

            if (data.errors) {
                if (data.errors.email) {
                    showError('emailError', data.errors.email);
                }
                if (data.errors.password) {
                    showError('passwordError', data.errors.password);
                }
            } else {
                showMessage(data.message || 'حدث خطأ', 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        submitBtn.disabled = false;
        submitBtn.textContent = 'دخول';
        showMessage('حدث خطأ في الاتصال. تأكد من أن الخادم يعمل', 'error');
    });
}

// دالة عرض رسائل الخطأ
function showError(elementId, message) {
    const errorElement = document.getElementById(elementId);
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.style.color = '#f56565';
    }
}

// دالة تنظيف رسائل الخطأ
function clearErrors(errorIds) {
    errorIds.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = '';
        }
    });
}

// دالة عرض رسالة عامة
function showMessage(message, type = 'info') {
    const container = document.getElementById('messageContainer');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}`;
    messageDiv.textContent = message;
    messageDiv.style.marginTop = '15px';

    container.appendChild(messageDiv);

    // إزالة الرسالة بعد 5 ثوان
    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}

// استعادة البريد الإلكتروني من localStorage إذا كان المستخدم اختار "تذكرني"
window.addEventListener('load', function() {
    // التحقق من وجود جلسة نشطة بالفعل
    fetch('api/me.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // المستخدم مسجل دخول بالفعل
                window.location.href = 'dashboard.php';
            }
        })
        .catch(error => {
            console.log('User not logged in');
        });
});
