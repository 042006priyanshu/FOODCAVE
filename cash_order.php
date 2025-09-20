<?php
session_start();
include("conn_db.php");

// Fetch all cash orders
$query = "SELECT p.p_id, p.c_id, p.p_amount, p.payment_method, p.verify_status, 
                 o.orh_id, o.orh_orderstatus, o.t_id, o.orh_ordertime
          FROM payment p
          JOIN order_header o ON p.p_id=o.p_id
          WHERE p.payment_method='cash'
          ORDER BY p.p_id DESC";
$result = $mysqli->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cash Orders - Admin</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Cash Payment Orders</h2>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Order Ref</th>
                <th>Customer ID</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Order Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['t_id']; ?></td>
                <td><?php echo $row['c_id']; ?></td>
                <td><?php echo $row['p_amount']; ?> INR</td>
                <td>
                    <?php 
                        echo "Payment: " . $row['verify_status'] . 
                             " / Order: " . $row['orh_orderstatus']; 
                    ?>
                </td>
                <td><?php echo $row['orh_ordertime']; ?></td>
                <td>
                    <?php if($row['verify_status'] == "Pending"){ ?>
                        <a class="btn btn-success btn-sm" href="verify_cash.php?id=<?php echo $row['p_id']; ?>">Verify</a>
                    <?php } else { ?>
                        ✅ Verified
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</body>
</html>
