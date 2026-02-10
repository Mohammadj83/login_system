<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once '../protect.php';

// حذف الـ cookies
setcookie('remember_email', '', time() - 3600, '/');

// تدمير الجلسة
session_destroy();

echo json_encode([
    'success' => true,
    'message' => 'تم تسجيل الخروج بنجاح',
    'redirect' => 'login.html'
]);
?>
