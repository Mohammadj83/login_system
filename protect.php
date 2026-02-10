<?php
// التحقق من الجلسة والمصادقة

session_start();

// التحقق من وجود جلسة نشطة
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'يجب تسجيل الدخول أولاً'
        ]);
        die();
    }
}

// الحصول على معلومات المستخدم الحالي
function getCurrentUser() {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    
    return [
        'user_id' => $_SESSION['user_id'],
        'email' => $_SESSION['email'],
        'name' => $_SESSION['name']
    ];
}

// التحقق من أن الطلب من نفس الموقع (CSRF Protection)
function verifyCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || $_SESSION['csrf_token'] !== $token) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'رمز الحماية غير صحيح'
        ]);
        die();
    }
}

// توليد رمز CSRF
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// تنظيف المتغيرات من JavaScript
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8');
}

// تسجيل خروج المستخدم
function logout() {
    session_destroy();
    return [
        'success' => true,
        'message' => 'تم تسجيل الخروج بنجاح'
    ];
}
?>
