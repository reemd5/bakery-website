<?php
session_start();
header("Content-Type: application/json");
include("include/connection.php");

$user_id = $_SESSION["user_id"] ?? null;

if (!$user_id) {
    echo json_encode(["success" => false, "message" => "Not logged in", "color"=>"var(--error)"]);
    exit;
}


$sql = "SELECT order_id FROM `order` WHERE user_id = ? ORDER BY order_date DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "No orders found!", "color" => "var(--error)"]);
    exit;
}

$last_order = $result->fetch_assoc();
echo json_encode(["success" => true, "order_id" => $last_order['order_id']]);
