<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "../db.php";

$res = $conn->query("SELECT id, name, points_per_kg FROM trash_categories WHERE is_active = 1 ORDER BY id ASC");
$rows = [];
while ($row = $res->fetch_assoc()) $rows[] = $row;

echo json_encode($rows);
?>
