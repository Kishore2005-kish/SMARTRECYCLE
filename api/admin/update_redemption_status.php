<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id']) || !isset($data['status'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid parameters"
    ]);
    exit;
}

$id = intval($data['id']);
$status = strtolower(trim($data['status']));

if (!in_array($status, ['approved', 'rejected'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid status value"
    ]);
    exit;
}

try {
    // Update redemption status
    $stmt = $conn->prepare("UPDATE redemptions SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {

        echo json_encode([
            "status" => "success",
            "message" => "Redemption updated successfully"
        ]);

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Redemption not found or already updated"
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

$conn->close();
?>
