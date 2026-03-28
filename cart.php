<?php 
session_start();
header("Content-Type: application/json");
include ("include/connection.php");

if (!isset($_SESSION["user_id"])){
    echo json_encode(["logged"=>false, "message"=>"You must log in.", "color"=>"var(--error)"]);
    exit;
}
$user_id = $_SESSION["user_id"];
$product_id = isset($_GET["product_id"])? $_GET["product_id"]:0;
$action = isset($_GET["action"]) ? $_GET["action"] : "";
$size = isset($_GET["size"]) ? $_GET["size"] : "";
$type = isset($_GET["type"]) ? $_GET["type"] : "";
$note = isset($_GET["note"]) ? $_GET["note"] : "";
$quantity = isset($_GET["quantity"]) ? $_GET["quantity"] : 0;

$cart = [];

function getCartId($conn, $user_id){
    $sql = "SELECT cart_id FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

if ($action == "display"){
    $result = getCartId($conn, $user_id);
    if ($result->num_rows>0){
        $row = $result->fetch_assoc();
        $cart_id = $row['cart_id'];
    }


    $sql = "SELECT * 
            FROM cart_items c JOIN product p
            ON c.product_id = p.product_id
            WHERE cart_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows>0){
       while ($row = $result->fetch_assoc()){
        $cart[] = $row;
       }
    }
    echo json_encode(["success"=>true, "cart"=>$cart]);
}
else if ($action == "add"){
    //check if user has a cart
    $result = getCartId($conn, $user_id);
    if ($result->num_rows==0){ //user doesn't have a cart
        $sql = "INSERT INTO cart(user_id) VALUES(?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $cart_id = $conn->insert_id; //newly created cart id
    }
    else{
        $row = $result->fetch_assoc();
        $cart_id = $row["cart_id"]; //existing cart id
    }
    //if same product + details is added, only increase quantity.
    $sql = "SELECT quantity FROM cart_items 
            WHERE cart_id = ? AND product_id = ? AND `size` = ? AND `type` = ? AND note = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisss", $cart_id, $product_id, $size, $type, $note);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows>0){
        $row = $result->fetch_assoc();
        $new_quantity = $row["quantity"] + 1;
        $sql = "UPDATE cart_items SET quantity = ? WHERE cart_id = ? AND product_id = ? AND `size` = ? AND `type` = ? AND note = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiisss", $new_quantity, $cart_id, $product_id, $size, $type, $note);
        $stmt->execute();
        if ($stmt->affected_rows>0){
            echo json_encode(["success"=>true, "message"=>"Quantity updated!", "color"=>"var(--success)"]);
        }
    }
    else {
        $sql = "INSERT INTO cart_items(cart_id, product_id, `size`, `type`, note, quantity)
                VALUES(?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisssi", $cart_id, $product_id, $size, $type, $note, $quantity);
        $stmt->execute();
        if ($stmt->affected_rows>0){
            echo json_encode(["success"=>true, "message"=>"Product added to cart!", "color"=>"var(--success)"]);
        }
        
    }

    
}
else if ($action == "remove"){
    $result = getCartId($conn, $user_id);
    $row = $result->fetch_assoc();
    $cart_id = $row['cart_id'];


    //if the quantity is >1, decrement it. else remove the product.
    $sql = "SELECT quantity FROM cart_items WHERE cart_id = ? AND product_id = ? AND `size` = ? AND `type` = ? AND note = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisss",$cart_id, $product_id, $size, $type, $note);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows>0){
    $row = $result->fetch_assoc();
    if ($row["quantity"] > 1){
        $new_quantity = $row["quantity"]-1;
        $sql = "UPDATE cart_items SET quantity = ? WHERE cart_id = ? AND product_id = ? AND `size` = ? AND `type` = ? AND note = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiisss", $new_quantity, $cart_id, $product_id, $size, $type, $note);
        $stmt->execute();
        if ($stmt->affected_rows>0){
            echo json_encode(["success"=>true, "message"=>"Quantity updated!", "color"=>"var(--success)"]);
        }
    }
    else{
        $sql = "DELETE FROM cart_items WHERE cart_id = ? AND product_id = ? AND `size` = ? AND `type` = ? AND note = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $cart_id, $product_id, $size, $type, $note);
        $stmt->execute();
        if ($stmt->affected_rows>0){
            echo json_encode(["success"=>true, "message"=>"Product removed from cart!", "color"=>"var(--success)"]);

        }
    }
    }

}


?>