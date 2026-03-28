<?php
require __DIR__ . '/vendor/autoload.php';
include("include/connection.php");

$order_id = $_GET['order_id'];


$sql = "SELECT * FROM `order` WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

$sql2 = "SELECT oi.*, p.name 
         FROM order_items oi 
         JOIN product p ON oi.product_id = p.product_id
         WHERE order_id = ?";
$stmt2 = $conn->prepare($sql2);
if(!$stmt2){
    die("SQL error: " . $conn->error);
}
$stmt2->bind_param("i", $order_id);
$stmt2->execute();
$order_items = $stmt2->get_result();

$pdf = new TCPDF();
$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'The Bakery.', 0, 1, 'C');

$user_id = $order['user_id'];
$sql_user = "SELECT full_name, phone FROM user WHERE user_id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();

$pdf->Ln(5);
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 6, "Customer: " . $user['full_name'], 0, 1);
$pdf->Cell(0, 6, "Phone: " . $user['phone'], 0, 1);
$pdf->Cell(0, 6, "Location: " . $order['location'], 0, 1);
$pdf->Ln(1);

$pdf->SetFont('helvetica', '', 12);
$pdf->Ln(5);
$pdf->Cell(0, 6, "Order ID: " . $order['order_id'], 0, 1);
$pdf->Cell(0, 6, "Date: " . $order['order_date'], 0, 1);
$pdf->Ln(5);


$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(60, 6, 'Product', 1);
$pdf->Cell(20, 6, 'Quantity', 1);
$pdf->Cell(30, 6, 'Price', 1);
$pdf->Cell(30, 6, 'Subtotal', 1);
$pdf->Ln();


$pdf->SetFont('helvetica', '', 12);
while ($item = $order_items->fetch_assoc()) {
    $pdf->Cell(60, 6, $item['name'], 1);
    $pdf->Cell(20, 6, $item['quantity'], 1);
    $pdf->Cell(30, 6, number_format($item['price'], 2), 1);
    $pdf->Cell(30, 6, number_format($item['price'] * $item['quantity'], 2), 1);
    $pdf->Ln();
}


$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(110, 6, 'Total', 1);
$pdf->Cell(30, 6, number_format($order['total_price'], 2), 1);


$pdf->Output("order_" . $order_id . ".pdf", 'I');


$update = $conn->prepare("UPDATE `order` SET receipt_path=? WHERE order_id=?");
$update->bind_param("si", $filename, $order_id);
$update->execute();
