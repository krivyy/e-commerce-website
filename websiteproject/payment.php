<?php
session_start();
require_once "db_connect.php";

// Check if user has cart data
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["cart_data"])) {
    header("Location: product-jeans.html");
    exit();
}

$cart = $_SESSION["cart_data"];
$total = $_SESSION["total_amount"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Purchase - E COM</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>e-commerce</h1>
            <div class="delivery-date">
                Estimated delivery: 5-10 days
            </div>
        </div>
        
        <div class="checkout-grid">
            <div class="payment-section">
                <h2 class="section-title">Credit card</h2>
                
                <form id="payment-form" action="process_payment.php" method="POST">
                    <div class="form-group">
                        <label for="card-number">Card number</label>
                        <input type="text" id="card-number" name="card_number" placeholder="1234567890123456" maxlength="16" required>
                        <div id="card-number-error" class="error"></div>
                    </div>
                    
                    <div class="card-details">
                        <div class="form-group">
                            <label for="exp-date">Expiration date (MMYY)</label>
                            <input type="text" id="exp-date" name="exp_date" placeholder="MMYY" maxlength="4" required>
                            <div id="exp-date-error" class="error"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3" required>
                            <div id="cvv-error" class="error"></div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
                    
                    <button type="submit" class="submit-btn" id="submit-btn">Submit order and pay now</button>
                </form>
            </div>
            
            <div class="order-summary">
                <h2 class="section-title">Your order</h2>
                
                <?php foreach ($cart as $item): ?>
                    <div class="order-item">
                        <div class="item-name"><?php echo htmlspecialchars($item["name"]); ?></div>
                        <div class="item-quantity">× <?php echo $item["quantity"]; ?></div>
                        <div class="item-price">$<?php echo number_format($item["price"] * $item["quantity"], 2); ?></div>
                    </div>
                <?php endforeach; ?>
                
                <div class="total">
                    TOTAL: $<?php echo number_format($total, 2); ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            
            let isValid = true;
            
            // Validate card number to check if it has 16 digits
            const cardNumber = document.getElementById('card-number').value;
            if (!/^\d{16}$/.test(cardNumber)) {
                document.getElementById('card-number-error').textContent = 'Please enter 16-digit card number';
                document.getElementById('card-number').classList.add('invalid');
                isValid = false;
            }
            
            // Validate expiration date if it has 4 digits
            const expDate = document.getElementById('exp-date').value;
            if (!/^\d{4}$/.test(expDate)) {
                document.getElementById('exp-date-error').textContent = 'Please enter 4 digits (MMYY)';
                document.getElementById('exp-date').classList.add('invalid');
                isValid = false;
            }
            
            // Validate CVV to see if it has 3 digits
            const cvv = document.getElementById('cvv').value;
            if (!/^\d{3}$/.test(cvv)) {
                document.getElementById('cvv-error').textContent = 'Please enter 3-digit CVV';
                document.getElementById('cvv').classList.add('invalid');
                isValid = false;
            }
            
            if (isValid) {
                this.submit();
            }
        });

        // Only allow numbers and enforce max length
        document.getElementById('card-number').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').substr(0, 16);
        });

        document.getElementById('exp-date').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').substr(0, 4);
        });

        document.getElementById('cvv').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').substr(0, 3);
        });
    </script>
</body>
</html>

<style>
        @font-face {
            font-family: "kondk";
            src: url("konkhmer-sleokchher-khmer-400-normal.ttf");
        }
        
        body {
            font-family: "kondk", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 5px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 28px;
            color: #29488d;
            margin-bottom: 5px;
        }
        
        .delivery-date {
            text-align: center;
            margin-bottom: 30px;
            font-size: 16px;
            color: #666;
        }
        
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .payment-section, .order-summary {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .section-title {
            font-size: 18px;
            margin-bottom: 20px;
            color: #29488d;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .card-details {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 15px;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .item-name {
            flex: 2;
        }
        
        .item-quantity {
            flex: 1;
            text-align: center;
        }
        
        .item-price {
            flex: 1;
            text-align: right;
        }
        
        .total {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
            color: #29488d;
        }
        
        .submit-btn {
            background-color: #29488d;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: background-color 0.3s;
        }
        
        .submit-btn:hover {
            background-color: #1c336b;
        }
        
        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }
</style>