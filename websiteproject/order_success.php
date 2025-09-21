<?php
session_start();
require_once "db_connect.php";

// Check if order ID is provided
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$order_id = (int)$_GET['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - E COM</title>
</head>
<body>
    <div class="container">
        <h1>Order Successful!</h1>
        <p>Thank you for your purchase. Your order <span class="order-id">#<?php echo $order_id; ?></span> has been confirmed.</p>
        <div class="redirect-message">You will be sent back to index.php in 5 seconds</div>
    </div>

    <script>
        // Redirect after 5 seconds
        setTimeout(function() {
            window.location.href = "index.php";
        }, 5000);
    </script>
</body>
</html>

<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        .container {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
        }
        h1 {
            color: #29488d;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            margin-bottom: 30px;
            font-size: 18px;
        }
        .order-id {
            font-weight: bold;
            color: #29488d;
        }
        .redirect-message {
            color: #888;
            font-style: italic;
            margin-top: 30px;
        }
    </style>