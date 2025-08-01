<?php
include_once '../../admin/include/init.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_email'])) {
    echo json_encode([]);
    exit;
}

// $user_id = $_SESSION['user_id'];
$email = $_SESSION['user_email'];

// Lấy các sự kiện từ bảng events (ví dụ)
$result = $db->query("SELECT b.booking_id, b.wedding_date, c.wedding_type AS Wedding_type
        FROM tblweddingbook b LEFT JOIN tblweddingcategories c ON b.wedding_type = c.id
        WHERE b.user_email = '$email'
        ORDER BY b.wedding_date DESC
");

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = [
        'id' => $row['booking_id'],
        'title' => $row['Wedding_type'],
        'start' => $row['wedding_date']
    ];
}

echo json_encode($events);
?>