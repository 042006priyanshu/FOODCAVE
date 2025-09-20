<?php
session_start();
include("conn_db.php");

// Check if customer is logged in
if (!isset($_SESSION['cid'])) {
    header("Location: restricted.php");
    exit();
}

$c_id = $_SESSION['cid'];
$order_ref = uniqid("ORD"); // unique order ref

// ✅ Get cart total
$gt_query = "SELECT SUM(ct.ct_amount * f.f_price) AS grandtotal, ct.s_id
             FROM cart ct 
             INNER JOIN food f ON ct.f_id = f.f_id 
             WHERE ct.c_id = {$c_id} 
             GROUP BY ct.c_id";
$gt_result = $mysqli->query($gt_query);

if ($gt_result && $gt_result->num_rows > 0) {
    $gt_arr = $gt_result->fetch_assoc();
    $order_cost = $gt_arr["grandtotal"];
    $shop_id = $gt_arr["s_id"];

    // ✅ Insert into payment (Pending)
    $insert_payment = "INSERT INTO payment (c_id, p_amount, payment_method, verify_status) 
                       VALUES ('$c_id', '$order_cost', 'cash', 'Pending')";
    if ($mysqli->query($insert_payment)) {
        $p_id = $mysqli->insert_id;

        // ✅ Insert into order_header (Pending)
        $insert_order = "INSERT INTO order_header (c_id, s_id, p_id, orh_orderstatus, t_id) 
                         VALUES ('$c_id', '$shop_id', '$p_id', 'PEND', '$order_ref')";
        $mysqli->query($insert_order);

        // ✅ Clear cart
        $mysqli->query("DELETE FROM cart WHERE c_id = '$c_id'");

        // Redirect to success
        header("Location: order_success.php?orh=$order_ref");
        exit();
    } else {
        echo "Error saving payment: " . $mysqli->error;
    }
} else {
    echo "Cart is empty or unable to calculate total.";
}
?>
