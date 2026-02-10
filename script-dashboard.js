// الدالة الرئيسية للتهيئة
document.addEventListener('DOMContentLoaded', function() {
    loadUserData();
    setupNavigation();
    setupEventListeners();
});

// تحميل بيانات المستخدم
function loadUserData() {
    fetch('api/me.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayUserData(data.user);
            } else {
                showMessage(data.message, 'error');
                redirectToLogin();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('حدث خطأ في تحميل البيانات', 'error');
        });
}

// عرض بيانات المستخدم
function displayUserData(user) {
    // تحديث الترحيب
    document.getElementById('welcomeName').textContent = user.name;
    
    // تحديث معلومات المستخدم
    const userInfoContainer = document.getElementById('userInfoContainer');
    userInfoContainer.innerHTML = `
        <div class="info-row">
            <span class="info-label">البريد الإلكتروني:</span>
            <span class="info-value">${user.email}</span>
        </div>
        <div class="info-row">
            <span class="info-label">رقم الجوال:</span>
            <span class="info-value">${user.phone || 'غير محدد'}</span>
        </div>
        <div class="info-row">
            <span class="info-label">المدينة:</span>
            <span class="info-value">${user.city || 'غير محددة'}</span>
        </div>
        <div class="info-row">
            <span class="info-label">تاريخ الانضمام:</span>
            <span class="info-value">${formatDate(user.created_at)}</span>
        </div>
    `;

    // تحديث نموذج الملف الشخصي
    document.getElementById('profileName').value = user.name;
    document.getElementById('profileEmail').value = user.email;
    document.getElementById('profilePhone').value = user.phone || '';
    document.getElementById('profileCity').value = user.city || '';
    document.getElementById('profileAddress').value = user.address || '';
    document.getElementById('profileBio').value = user.bio || '';

    // تحديث تاريخ الانضمام
    document.getElementById('joinDate').textContent = formatDate(user.created_at);
}

// إعداد التنقل بين الصفحات
function setupNavigation() {
    const navItems = document.querySelectorAll('.nav-item');

    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const page = this.dataset.page;

            if (page === 'logout') {
                logout();
                return;
            }

            // إزالة active من جميع الـ items
            navItems.forEach(nav => nav.classList.remove('active'));
            this.classList.add('active');

            // إخفاء جميع الصفحات
            const pages = document.querySelectorAll('.page');
            pages.forEach(page => page.classList.remove('active'));

            // عرض الصفحة المختارة
            const pageId = page + '-page';
            const pageElement = document.getElementById(pageId);
            if (pageElement) {
                pageElement.classList.add('active');
                updatePageTitle(page);
            }
        });
    });
}

// تحديث عنوان الصفحة
function updatePageTitle(page) {
    const titles = {
        'home': 'مرحباً بك',
        'profile': 'الملف الشخصي',
        'settings': 'الإعدادات'
    };
    document.getElementById('pageTitle').textContent = titles[page] || 'لوحة التحكم';
}

// إعداد مستمعي الأحداث
function setupEventListeners() {
    // نموذج تحديث الملف الشخصي
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', handleProfileUpdate);
    }

    // نموذج تغيير كلمة المرور
    const passwordForm = document.getElementById('changePasswordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', handlePasswordChange);
    }

    // زر حذف الحساب
    const deleteBtn = document.getElementById('deleteAccountBtn');
    if (deleteBtn) {
        deleteBtn.addEventListener('click', handleDeleteAccount);
    }
}

// معالجة تحديث الملف الشخصي
function handleProfileUpdate(event) {
    event.preventDefault();

    const formData = {
        phone: document.getElementById('profilePhone').value.trim(),
        city: document.getElementById('profileCity').value.trim(),
        address: document.getElementById('profileAddress').value.trim(),
        bio: document.getElementById('profileBio').value.trim()
    };

    fetch('api/update-profile.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('تم حفظ التغييرات بنجاح', 'success');
        } else {
            showMessage(data.message || 'حدث خطأ', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('حدث خطأ في الاتصال', 'error');
    });
}

// معالجة تغيير كلمة المرور
function handlePasswordChange(event) {
    event.preventDefault();

    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmNewPassword').value;

    if (newPassword !== confirmPassword) {
        showMessage('كلمات المرور الجديدة غير متطابقة', 'error');
        return;
    }

    if (newPassword.length < 8) {
        showMessage('كلمة المرور الجديدة يجب أن تكون 8 أحرف على الأقل', 'error');
        return;
    }

    const formData = {
        currentPassword: currentPassword,
        newPassword: newPassword
    };

    fetch('api/change-password.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('تم تغيير كلمة المرور بنجاح', 'success');
            document.getElementById('changePasswordForm').reset();
        } else {
            showMessage(data.message || 'حدث خطأ', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('حدث خطأ في الاتصال', 'error');
    });
}

// معالجة حذف الحساب
function handleDeleteAccount() {
    if (confirm('هل أنت متأكد من رغبتك في حذف الحساب؟ هذا الإجراء لا يمكن التراجع عنه!')) {
        const password = prompt('يرجى إدخال كلمة المرور للتأكيد:');
        
        if (password) {
            fetch('api/delete-account.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ password: password })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('تم حذف الحساب بنجاح', 'success');
                    setTimeout(() => {
                        window.location.href = 'login.html';
                    }, 1500);
                } else {
                    showMessage(data.message || 'حدث خطأ', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('حدث خطأ في الاتصال', 'error');
            });
        }
    }
}

// تسجيل الخروج
function logout() {
    fetch('api/logout.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('تم تسجيل الخروج بنجاح', 'success');
            setTimeout(() => {
                window.location.href = 'login.html';
            }, 1000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        window.location.href = 'login.html';
    });
}

// عرض رسالة
function showMessage(message, type = 'info') {
    const container = document.getElementById('messageContainer');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}`;
    messageDiv.textContent = message;

    container.appendChild(messageDiv);

    // إزالة الرسالة بعد 5 ثوان
    setTimeout(() => {
        messageDiv.style.animation = 'slideIn 0.3s ease-out reverse';
        setTimeout(() => {
            messageDiv.remove();
        }, 300);
    }, 5000);
}

// إعادة التوجيه إلى صفحة الدخول
function redirectToLogin() {
    setTimeout(() => {
        window.location.href = 'login.html';
    }, 2000);
}

// تنسيق التاريخ
function formatDate(dateString) {
    const options = {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    return new Date(dateString).toLocaleDateString('ar-EG', options);
}
