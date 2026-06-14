<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب جميع عمليات الصيانة
function getMaintenances() {
    // استعلام لجلب جميع عمليات الصيانة
    $query = "SELECT * FROM maintenance";
    $result = $conn->query($query);
    $maintenances = $result->fetch_all(MYSQLI_ASSOC);
    return $maintenances;
}

// دالة جلب صيانة حسب الرقم
function getMaintenance($id) {
    // استعلام لجلب صيانة حسب الرقم
    $query = "SELECT * FROM maintenance WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $maintenance = $result->fetch_assoc();
    return $maintenance;
}

// دالة إضافة صيانة
function addMaintenance($vehicle_id, $date, $description) {
    // استعلام لإضافة صيانة جديدة
    $query = "INSERT INTO maintenance (vehicle_id, date, description) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iss", $vehicle_id, $date, $description);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة تحديث صيانة
function updateMaintenance($id, $vehicle_id, $date, $description) {
    // استعلام لتحديث صيانة
    $query = "UPDATE maintenance SET vehicle_id = ?, date = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issi", $vehicle_id, $date, $description, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة حذف صيانة
function deleteMaintenance($id) {
    // استعلام لحذف صيانة
    $query = "DELETE FROM maintenance WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'all') {
        $maintenances = getMaintenances();
        echo json_encode($maintenances);
    } elseif (isset($_GET['action']) && $_GET['action'] == 'one') {
        $id = $_GET['id'];
        $maintenance = getMaintenance($id);
        echo json_encode($maintenance);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $vehicle_id = $_POST['vehicle_id'];
        $date = $_POST['date'];
        $description = $_POST['description'];
        if (addMaintenance($vehicle_id, $date, $description)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في الإضافة']);
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'update') {
        $id = $_POST['id'];
        $vehicle_id = $_POST['vehicle_id'];
        $date = $_POST['date'];
        $description = $_POST['description'];
        if (updateMaintenance($id, $vehicle_id, $date, $description)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في التحديث']);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_GET['action']) && $_GET['action'] == 'delete') {
        $id = $_GET['id'];
        if (deleteMaintenance($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطأ في الحذف']);
        }
    }
}
?>