<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once '../config.php';
require_once '../protect.php';

// التحقق من تسجيل الدخول
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير مسموحة']);
    die();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
    die();
}

$phone = sanitizeInput($input['phone'] ?? '');
$address = sanitizeInput($input['address'] ?? '');
$city = sanitizeInput($input['city'] ?? '');
$bio = sanitizeInput($input['bio'] ?? '');

$currentUser = getCurrentUser();
$userId = $currentUser['user_id'];

// تحديث بيانات المستخدم
$stmt = $mysqli->prepare('
    UPDATE user_profiles 
    SET phone = ?, address = ?, city = ?, bio = ?
    WHERE user_id = ?
');

if (!$stmt) {
    handleDatabaseError($mysqli->error);
}

$stmt->bind_param('ssssi', $phone, $address, $city, $bio, $userId);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'تم تحديث الملف الشخصي بنجاح'
    ]);
} else {
    http_response_code(500);
    handleDatabaseError($mysqli->error);
}

$stmt->close();
?>
