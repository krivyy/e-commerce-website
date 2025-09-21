<?php
session_start();
require_once "db_connect.php";

// Check if user is logged in and has cart data
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["cart_data"]) || !isset($_SESSION["total_amount"])) {
    header("Location: signin.php");
    exit();
}

// Get user and cart data
$user_id = (int)$_SESSION["user_id"];
$cart = $_SESSION["cart_data"];
$total = (float)$_SESSION["total_amount"]; 
$payment_method = "Credit Card";
$payment_status = "Completed";

// Get the most recent address for this user
$address_stmt = $conn->prepare("SELECT id FROM addresses WHERE user_id = ? ORDER BY id DESC LIMIT 1");
$address_stmt->bind_param("i", $user_id);
$address_stmt->execute();
$address_result = $address_stmt->get_result();


$address = $address_result->fetch_assoc();
$address_id = (int)$address["id"];

// Start transaction
$conn->begin_transaction();

try {
    // Inserts order
    $order_stmt = $conn->prepare("
        INSERT INTO Orders 
        (user_id, addresses_id, Payment_method, total_price, Payment_status) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $order_stmt->bind_param("iisds", $user_id, $address_id, $payment_method, $total, $payment_status);
    
    if (!$order_stmt->execute()) {
        throw new Exception("Failed to create order: " . $order_stmt->error);
    }
    
    $order_id = $conn->insert_id;
    $order_stmt->close();

    // Insert order items with the right product_id
    $item_stmt = $conn->prepare("
        INSERT INTO order_items 
        (order_id, product_id, quantity, price_at_purchase) 
        VALUES (?, ?, ?, ?)
    ");
    
    foreach ($cart as $item) {
        // First get the product ID from the database
        $product_stmt = $conn->prepare("SELECT id FROM products WHERE name = ?");
        $product_stmt->bind_param("s", $item["name"]);
        $product_stmt->execute();
        $product_result = $product_stmt->get_result();
        
        if ($product_result->num_rows === 0) {
            throw new Exception("Product '{$item['name']}' not found in database.");
        }
        
        $product = $product_result->fetch_assoc();
        $product_id = (int)$product["id"];
        
        // Now insert with the right product_id
        $item_stmt->bind_param(
            "iiid", 
            $order_id, 
            $product_id, 
            $item["quantity"], 
            $item["price"]
        );
        
        if (!$item_stmt->execute()) {
            throw new Exception("Failed to add order item: " . $item_stmt->error);
        }
    }
    
    $item_stmt->close();
    
    // Clears the cart 
    $conn->commit();
    unset($_SESSION["cart_data"]);
    unset($_SESSION["total_amount"]);
    
    // Redirect to success page
    header("Location: order_success.php?id=$order_id");
    exit();
    
} catch (Exception $e) {
    $conn->rollback();

    die("Order processing failed: ". $e->getMessage() );
}
?>