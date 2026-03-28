<?php
include("../include/connection.php");
header('Content-Type: application/json');


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["signup-fullName"], $_POST["signup-phone"], $_POST["signup-password"])) {
        $name = $_POST["signup-fullName"];
        $phone = $_POST["signup-phone"];
        $password = $_POST["signup-password"];

        if (strlen($phone) != 8) {
            echo json_encode(["success" => false, "message" => "Phone number should be 8 digits.", "color" => "var(--error)"]);
            exit;
        }

        if (strlen($password) < 8) {
            echo json_encode(["success" => false, "message" => "Password should be at least 8 characters.", "color" => "var(--error)"]);
            exit;
        }

        // CHECK IF PHONE ALREADY EXISTS:
        $checkPhone = $conn->prepare("SELECT phone FROM user WHERE phone = ?");
        $checkPhone->bind_param("i", $phone);
        $checkPhone->execute();
        $checkPhone->store_result();

        if ($checkPhone->num_rows > 0) {
            echo json_encode(["success" => false, "message" => "Phone number already exists!", "color" => "var(--error)"]);
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO user(full_name, phone, password) VALUES(?, ?, ?)");
            $stmt->bind_param("sis", $name, $phone, $hashedPassword);
            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Account created successfully!", "color" => "var(--success)"]);
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Error",
                    "color" => "var(--error)"
                ]);
            }
            $stmt->close();
        }
        $checkPhone->close();
        $conn->close();
    } else {
        echo json_encode(["success" => false, "message" => "Missing form fields.", "color" => "var(--error)"]);
        exit;
    }
}
