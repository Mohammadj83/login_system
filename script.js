// التحقق من وجود المستخدم المسجل دخول
document.addEventListener('DOMContentLoaded', function() {
    const currentUser = getCurrentUser();
    const currentPage = window.location.pathname.split('/').pop();

    if (currentUser && (currentPage === '' || currentPage === 'index.html')) {
        // المستخدم مسجل دخول وهو على الصفحة الرئيسية
        displayWelcomeMessage(currentUser);
    } else if (currentUser && (currentPage === 'login.html' || currentPage === 'register.html')) {
        // المستخدم مسجل دخول لكن يحاول الوصول لصفحات التسجيل
        window.location.href = 'index.html';
    } else if (!currentUser && (currentPage === '' || currentPage === 'index.html')) {
        // المستخدم غير مسجل دخول والصفحة الرئيسية
        window.location.href = 'login.html';
    }
});

// دالة للحصول على المستخدم الحالي من localStorage
function getCurrentUser() {
    return localStorage.getItem('currentUser');
}

// دالة لعرض رسالة الترحيب
function displayWelcomeMessage(userName) {
    const greeting = document.getElementById('userGreeting');
    if (greeting) {
        greeting.textContent = `مرحباً بعودتك ${userName}! 👋`;
    }
}

// دالة معالجة تسجيل الدخول
function handleLogin(event) {
    event.preventDefault();

    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value.trim();
    const rememberMe = document.getElementById('rememberMe').checked;

    // تنظيف الأخطاء السابقة
    clearErrors(['emailError', 'passwordError']);

    // التحقق من صحة البيانات
    let isValid = true;

    if (!isValidEmail(email)) {
        showError('emailError', 'يرجى إدخال بريد إلكتروني صحيح');
        isValid = false;
    }

    if (password.length < 6) {
        showError('passwordError', 'كلمة المرور يجب أن تكون 6 أحرف على الأقل');
        isValid = false;
    }

    if (!isValid) return;

    // التحقق من وجود الحساب
    const users = JSON.parse(localStorage.getItem('users') || '[]');
    const user = users.find(u => u.email === email && u.password === password);

    if (!user) {
        showError('emailError', 'البريد الإلكتروني أو كلمة المرور غير صحيحة');
        return;
    }

    // تسجيل الدخول بنجاح
    localStorage.setItem('currentUser', user.name);
    if (rememberMe) {
        localStorage.setItem('rememberEmail', email);
    }

    // عرض رسالة النجاح
    const successMsg = document.getElementById('successMessage');
    if (successMsg) {
        successMsg.style.display = 'block';
    }

    // إعادة التوجيه إلى الصفحة الرئيسية
    setTimeout(() => {
        window.location.href = 'index.html';
    }, 1500);
}

// دالة معالجة التسجيل
function handleRegister(event) {
    event.preventDefault();

    const name = document.getElementById('registerName').value.trim();
    const email = document.getElementById('registerEmail').value.trim();
    const password = document.getElementById('registerPassword').value.trim();
    const confirmPassword = document.getElementById('registerConfirmPassword').value.trim();
    const agreeTerms = document.getElementById('agreeTerms').checked;

    // تنظيف الأخطاء السابقة
    clearErrors(['nameError', 'emailError', 'passwordError', 'confirmPasswordError']);

    // التحقق من صحة البيانات
    let isValid = true;

    if (name.length < 3) {
        showError('nameError', 'الاسم يجب أن يكون 3 أحرف على الأقل');
        isValid = false;
    }

    if (!isValidEmail(email)) {
        showError('emailError', 'يرجى إدخال بريد إلكتروني صحيح');
        isValid = false;
    }

    if (password.length < 8) {
        showError('passwordError', 'كلمة المرور يجب أن تكون 8 أحرف على الأقل');
        isValid = false;
    }

    if (password !== confirmPassword) {
        showError('confirmPasswordError', 'كلمات المرور غير متطابقة');
        isValid = false;
    }

    if (!agreeTerms) {
        alert('يجب أن توافق على الشروط والأحكام');
        isValid = false;
    }

    if (!isValid) return;

    // التحقق من عدم وجود حساب بنفس البريد
    const users = JSON.parse(localStorage.getItem('users') || '[]');
    if (users.some(u => u.email === email)) {
        showError('emailError', 'هذا البريد الإلكتروني مسجل بالفعل');
        return;
    }

    // إنشاء حساب جديد
    const newUser = {
        id: Date.now(),
        name: name,
        email: email,
        password: password, // ملاحظة: يجب تشفير كلمة المرور في المشروع الحقيقي
        createdAt: new Date().toISOString()
    };

    users.push(newUser);
    localStorage.setItem('users', JSON.stringify(users));

    // عرض رسالة النجاح
    const successMsg = document.getElementById('successMessage');
    if (successMsg) {
        successMsg.style.display = 'block';
    }

    // إعادة التوجيه إلى صفحة تسجيل الدخول
    setTimeout(() => {
        window.location.href = 'login.html';
    }, 2000);
}

// دالة تسجيل الخروج
function logout() {
    localStorage.removeItem('currentUser');
    localStorage.removeItem('rememberEmail');
    window.location.href = 'login.html';
}

// دالة التحقق من صحة البريد الإلكتروني
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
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

// استعادة البريد الإلكتروني إذا كان المستخدم اختار "تذكرني"
window.addEventListener('load', function() {
    const rememberEmail = localStorage.getItem('rememberEmail');
    if (rememberEmail && document.getElementById('loginEmail')) {
        document.getElementById('loginEmail').value = rememberEmail;
        document.getElementById('rememberMe').checked = true;
    }
});
