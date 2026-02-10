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

$password = $input['password'] ?? '';

$currentUser = getCurrentUser();
$userId = $currentUser['user_id'];

// الحصول على كلمة المرور الحالية
$stmt = $mysqli->prepare('SELECT password FROM users WHERE id = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// التحقق من كلمة المرور
if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'كلمة المرور غير صحيحة'
    ]);
    die();
}

// بدء معاملة (Transaction)
$mysqli->begin_transaction();

try {
    // حذف بيانات المستخدم الشخصية أولاً (عن طريق الـ Foreign Key)
    $stmt = $mysqli->prepare('DELETE FROM user_profiles WHERE user_id = ?');
    $stmt->bind_param('i', $userId);
    if (!$stmt->execute()) {
        throw new Exception($mysqli->error);
    }
    $stmt->close();

    // حذف المستخدم
    $stmt = $mysqli->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $userId);
    if (!$stmt->execute()) {
        throw new Exception($mysqli->error);
    }
    $stmt->close();

    // تأكيد المعاملة
    $mysqli->commit();

    // تدمير الجلسة
    session_destroy();

    echo json_encode([
        'success' => true,
        'message' => 'تم حذف الحساب بنجاح'
    ]);

} catch (Exception $e) {
    // التراجع عن المعاملة في حالة الخطأ
    $mysqli->rollback();
    http_response_code(500);
    handleDatabaseError($e->getMessage());
}
?>
