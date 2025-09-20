<!DOCTYPE html>
<html lang="en">

<head>
    <?php
        session_start(); 
        include("conn_db.php");

        // ✅ Restriction check
        if(!isset($_SESSION["cid"]) || !isset($_GET["orh"])){
            header("location: restricted.php");
            exit(1);
        }
        include('head.php');

        $c_id = $_SESSION["cid"];
        $order_ref = $_GET["orh"];

        // ✅ Fetch order/payment info
        $pay_query = "SELECT p.p_amount, p.payment_method 
                      FROM payment p 
                      WHERE p.c_id = '$c_id' 
                      ORDER BY p.p_id DESC LIMIT 1";
        $pay_result = $mysqli->query($pay_query);

        if($pay_result && $pay_result->num_rows > 0){
            $payment = $pay_result->fetch_assoc();
            $amount = $payment['p_amount'];
            $method = ucfirst($payment['payment_method']);
        } else {
            $amount = "0.00";
            $method = "Unknown";
        }
    ?>
    <meta charset="UTF-8">
     
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/login.css" rel="stylesheet">

    <title>Order Success | FOODCAVE</title>
</head>

<body class="d-flex flex-column h-100">
    <?php include('nav_header.php')?>
    <div class="mt-5"></div>
    <div class="container form-signin text-center reg-success mt-auto">
            <i class="mt-4 bi bi-cart-check text-success h1 display-1"></i>
            <h4 class="mt-2 fw-normal text-bold">✅ Your order has been placed successfully.</h4>
            
            <div class="card shadow-sm p-4 mt-3 mb-3">
                <h5 class="fw-bold">Order Details</h5>
                <p class="mb-1"><strong>Order Ref:</strong> <?php echo $order_ref; ?></p>
                <p class="mb-1"><strong>Grand Total:</strong> <?php echo number_format($amount,2); ?> INR</p>
                <p class="mb-1"><strong>Payment Method:</strong> 
                    <?php echo $method; ?>
                    <?php if(strtolower($method) == "cash"){ ?>
                        <i class="bi bi-cash-stack text-success"></i>
                    <?php } else { ?>
                        <i class="bi bi-credit-card text-primary"></i>
                    <?php } ?>
                </p>
            </div>

            <p class="fw-normal text-bold text-wrap">We'll notify the shop in a few moments. <br/>You can check the status in your order history menu.</p>
            
            <a class="btn btn-outline-secondary btn-sm" href="index.php">Return to Home</a>
            <a class="btn btn-success btn-sm" href="cust_order_history.php">Go to Order History</a>
    </div>
    <?php include('footer.php')?>
</body>
</html>
