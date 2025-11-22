
<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "../db.php";

if (!isset($_GET['uid'])) {
  echo json_encode(["status"=>"error","message"=>"Missing UID"]); exit;
}

$uid = $_GET['uid'];

$stmt = $conn->prepare("SELECT id, name, email, phone, uid, total_points FROM users WHERE uid = ?");
$stmt->bind_param("s", $uid);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
  echo json_encode(["status"=>"error","message"=>"User not found"]); exit;
}

echo json_encode(["status"=>"success","user"=>$res->fetch_assoc()]);
