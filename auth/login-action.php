<?php
session_start();
include("../include/connection.php");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login-phone"])) {
    if (isset($_POST["login-phone"], $_POST["login-password"])) {
        $phone = $_POST["login-phone"];
        $password = $_POST["login-password"];


        if (strlen($phone) != 8) {
            echo json_encode(["success" => false, "message" => "Phone number should be 8 digits.", "color" => "var(--error)"]);
            exit;
        }

        $stmt = $conn->prepare("SELECT user_id, password FROM user where phone = ?");
        $stmt->bind_param("i", $phone);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $db_password);
            $stmt->fetch();

            if (password_verify($password, $db_password)) {
                $_SESSION["user_id"] = $user_id;
                echo json_encode(["success" => true, "message" => "Login successful.", "color" => "var(--success)"]);
            } else {
                echo json_encode(["success" => false, "message" => "Incorrect password.", "color" => "var(--error)"]);
                exit;
            }
        } else {
            echo json_encode(["success" => false, "message" => "No account found with this phone number. Please sign up.", "color" => "var(--error)"]);
            exit;
        }
    } else {
        echo json_encode(["success" => false, "message" => "Missing form fields.", "color" => "var(--error)"]);
        exit;
    }
}
