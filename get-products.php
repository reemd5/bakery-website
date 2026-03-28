<?php
header("Content-Type: application/json");
include ("include/connection.php");

$category = isset($_GET["category"]) ? $_GET["category"] : "all";

$sql = "SELECT p.product_id, p.name, p.price, p.image, c.name AS category
        FROM product p
        JOIN category c
        ON p.category_id = c.category_id";

if ($category != "all"){
    $sql .= " WHERE c.name = ?";
}

$stmt = $conn->prepare($sql);
if ($category != "all"){
    $stmt->bind_param("s",$category);
}
$stmt->execute();
$result = $stmt->get_result();

$products = []; //array of arrays . each array has one product
if ($result->num_rows>0){
    while ($row = $result->fetch_assoc()){
        $products[] = $row; //[]: append. 
    }
}
echo json_encode($products);

$stmt->close();
$conn->close();
?>