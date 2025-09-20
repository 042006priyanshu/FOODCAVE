<?php
include("conn_db.php");

if(isset($_GET['id'])){
    $p_id = $_GET['id'];

    // ✅ Update payment verification
    $mysqli->query("UPDATE payment SET verify_status='Verified' WHERE p_id='$p_id'");

    // ✅ Update related order_header
    $mysqli->query("UPDATE order_header SET orh_orderstatus='VRFY' WHERE p_id='$p_id'");

    header("Location: cash_order.php");
    exit();
}
?>
