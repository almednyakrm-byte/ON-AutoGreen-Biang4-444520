<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب جميع المركبات
function getVehicles() {
    // استعلام لجلب جميع المركبات
    $query = "SELECT * FROM vehicle";
    $result = $conn->query($query);
    $vehicles = $result->fetch_all(MYSQLI_ASSOC);
    return $vehicles;
}

// دالة جلب مركبة حسب الرقم
function getVehicle($id) {
    // استعلام لجلب مركبة حسب الرقم
    $query = "SELECT * FROM vehicle WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $vehicle = $result->fetch_assoc();
    return $vehicle;
}

// دالة إضافة مركبة
function addVehicle($name, $model) {
    // استعلام لإضافة مركبة جديدة
    $query = "INSERT INTO vehicle (name, model) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $name, $model);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة تحديث مركبة
function updateVehicle($id, $name, $model) {
    // استعلام لتحديث مركبة
    $query = "UPDATE vehicle SET name = ?, model = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $name, $model, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة حذف مركبة
function deleteVehicle($id) {
    // استعلام لحذف مركبة
    $query = "DELETE FROM vehicle WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'all') {
        $vehicles = getVehicles();
        echo json_encode($vehicles);
    } elseif (isset($_GET['action']) && $_GET['action'] == 'one') {
        $id = $_GET['id'];
        $vehicle = getVehicle($id);
        echo json_encode($vehicle);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $name = $_POST['name'];
        $model = $_POST['model'];
        if (addVehicle($name, $model)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في الإضافة']);
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'update') {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $model = $_POST['model'];
        if (updateVehicle($id, $name, $model)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في التحديث']);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_GET['action']) && $_GET['action'] == 'delete') {
        $id = $_GET['id'];
        if (deleteVehicle($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في الحذف']);
        }
    }
}
?>