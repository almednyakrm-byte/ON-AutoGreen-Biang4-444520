<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة تسجيل دخول
function login($username, $password) {
    // استعلام للتحقق من وجود المستخدم
    $query = "SELECT * FROM user WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if ($user) {
        // إنشاء جلسة للمستخدم
        $_SESSION['user_id'] = $user['id'];
        return true;
    } else {
        return false;
    }
}

// دالة تسجيل مستخدم
function register($username, $password) {
    // استعلام لإضافة مستخدم جديد
    $query = "INSERT INTO user (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة تسجيل خروج
function logout() {
    // حذف جلسة المستخدم
    unset($_SESSION['user_id']);
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if (login($username, $password)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في اسم المستخدم أو كلمة المرور']);
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if (register($username, $password)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في التسجيل']);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'logout') {
        logout();
        echo json_encode(['success' => true]);
    }
}
?>