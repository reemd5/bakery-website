<?php 
session_start();
header("Content-Type: application/json");
include ("include/connection.php");

if (!isset($_SESSION["user_id"])){
    echo json_encode(["logged"=>false, "message"=>"You must log in.", "color"=>"var(--error)"]);
    exit;
}

$user_id = $_SESSION["user_id"];
$location = $_GET["location"];
$total = 0;

// 1. CREATE AN ORDER AND GET ORDER ID
$sql = "INSERT INTO `order`(user_id, total_price, location, status, order_date) VALUES (?,0,?,'PENDING', NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $location);
$stmt->execute();
$order_id = $conn->insert_id;

// CALCULATE TOTAL AND FILL ORDER-ITEMS WITH CART-ITEMS
$sql2 = "SELECT *
         FROM cart_items c 
         JOIN product p ON c.product_id = p.product_id 
         JOIN cart ca ON c.cart_id = ca.cart_id
         WHERE ca.user_id = ?";

$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i",$user_id);
$stmt2->execute();
$result2 = $stmt2->get_result();

if ($result2->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Cannot checkout: cart is empty.",
        "color" => "var(--error)"
    ]);
    exit;
}
while ($row2 = $result2->fetch_assoc()){
    $product_id = $row2["product_id"];
    $price = $row2["price"];
    $quantity = $row2["quantity"];
    $size = $row2["size"];
    $type = $row2["type"];
    $note = $row2["note"] ?? "";

    $total+=$price * $quantity;

    $sql3 = "INSERT INTO order_items(order_id, product_id, size, type, note, price, quantity) VALUES (?,?,?,?,?,?,?)";
    $stmt3 = $conn->prepare($sql3);
    $stmt3->bind_param("iisssdi", $order_id, $product_id, $size, $type, $note, $price, $quantity);
    $stmt3->execute(); 
}

// UPDATE THE TOTAL
$sql4 = "UPDATE `order` SET total_price = ? WHERE order_id = ?";
$stmt4 = $conn->prepare($sql4);
$stmt4->bind_param("di", $total, $order_id);
$stmt4->execute();
if ($stmt4->affected_rows>0){
    echo json_encode(["success"=>true, "message"=>"Order placed successfully.", "order_id"=>$order_id, "color"=>"var(--success)"]);
}
else{
    echo json_encode(["success"=>false, "message"=>"Failed to place order.", "color"=>"var(--error)"]);
    exit;

}

// EMPTY THE CART
$sql5 = "DELETE FROM cart_items WHERE cart_id = (SELECT cart_id FROM cart WHERE user_id = ?)";
$stmt5 = $conn->prepare($sql5);
$stmt5->bind_param("i", $user_id);
$stmt5->execute();



?>
