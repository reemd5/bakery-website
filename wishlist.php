<?php
session_start();
header("Content-Type: application/json");
include ("include/connection.php");

if (!isset($_SESSION["user_id"])){
    echo json_encode(["logged"=>false, "message"=>"You must login."]);
    exit;
}
$user_id = $_SESSION["user_id"];
$action = $_GET["action"];
$product_id = $_GET["product_id"];
$wishlist = [];

if ($action=="display"){
    $sql = "SELECT * 
            FROM wishlist w JOIN product p ON w.product_id = p.product_id
            WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows>0){
        while ($row = $result->fetch_assoc()){
            $wishlist[] = $row;
        }
    }
    echo json_encode(["success"=>true, "wishlist"=>$wishlist]);
    $stmt->close();
}
else if ($action=="add"){
    $sql = "SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows>0){
        echo json_encode(["success"=>false, "message"=>"Product already in wishlist!", "color"=>"var(--error)"]);
        exit;
    }
    else{
        $sql = "INSERT INTO wishlist(user_id, product_id) VALUES (?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();  
        if ($stmt->affected_rows>0){
            echo json_encode(["success"=>true, "message"=>"Product added to wishlist!", "color" => "var(--success)"]);
        }
        else{
            echo json_encode(["success"=>false, "message"=>"An error occured.", "color" => "var(--error)"]);     
            exit;
        }
    }
    $stmt->close();
}
else if ($action=="remove"){
    $sql = "DELETE FROM wishlist WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    if ($stmt->affected_rows>0){
      echo json_encode(["success"=>true, "message"=>"Product removed from wishlist!", "color" => "var(--success)"]);
    }
    else{
        echo json_encode(["success"=>false, "message"=>"Product not found in wishlist.", "color" => "var(--error)"]);     
        exit;
    }
    $stmt->close();
}
?>