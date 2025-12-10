<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "../db.php";

try {
    $sql = "SELECT id, uid, name, email, phone, reason, created_at 
            FROM volunteers
            ORDER BY created_at DESC";

    $result = $conn->query($sql);

    $volunteers = [];

    while ($row = $result->fetch_assoc()) {
        $volunteers[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "data" => $volunteers
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

$conn->close();
