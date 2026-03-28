<?php
    session_start();
    $_SESSION = array();
    session_destroy();

    echo json_encode(["success"=>true, "message"=>"Logging out...", "color"=>"var(--success)"]);
    exit;
?>