// معالجة التسجيل
function handleRegister(event) {
    event.preventDefault();

    const name = document.getElementById('registerName').value.trim();
    const email = document.getElementById('registerEmail').value.trim();
    const password = document.getElementById('registerPassword').value.trim();
    const confirmPassword = document.getElementById('registerConfirmPassword').value.trim();
    const agreeTerms = document.getElementById('agreeTerms').checked;

    // تنظيف الأخطاء السابقة
    clearErrors(['nameError', 'emailError', 'passwordError', 'confirmPasswordError']);

    // تعطيل الزر
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري الإنشاء...';

    // إرسال البيانات إلى الخادم
    fetch('api/register.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            name: name,
            email: email,
            password: password,
            confirmPassword: confirmPassword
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

            // إعادة التوجيه إلى صفحة الدخول
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 2000);
        } else {
            // عرض الأخطاء
            submitBtn.disabled = false;
            submitBtn.textContent = 'إنشاء حساب';

            if (data.errors) {
                if (data.errors.name) {
                    showError('nameError', data.errors.name);
                }
                if (data.errors.email) {
                    showError('emailError', data.errors.email);
                }
                if (data.errors.password) {
                    showError('passwordError', data.errors.password);
                }
                if (data.errors.confirmPassword) {
                    showError('confirmPasswordError', data.errors.confirmPassword);
                }
            } else {
                showMessage(data.message || 'حدث خطأ', 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        submitBtn.disabled = false;
        submitBtn.textContent = 'إنشاء حساب';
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

// التحقق من وجود جلسة عند تحميل الصفحة
window.addEventListener('load', function() {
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
