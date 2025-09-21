<?php
session_start();
require_once "db_connect.php";

// Validate session
if (!isset($_SESSION["user_id"])) {
    $_SESSION["cart_redirect"] = $_GET["cart"] ?? "";
    header("Location: signin.php");
    exit();
}

// Gets user ID
$user_id = (int)$_SESSION["user_id"];

// Verify if user exists using prepared statement
$user_check = $conn->prepare("SELECT id FROM users WHERE id = ?");
$user_check->bind_param("i", $user_id);
$user_check->execute();
$result = $user_check->get_result();

if ($result->num_rows === 0) {
    // If the user doesnt exist it redirects back
    session_unset();
    session_destroy();
    header("Location: signin.php");
    exit();
}
$user_check->close();

// Process Cart Data
$cart = [];
$total = 0;

if (isset($_GET["cart"])) {
    $cart = json_decode(urldecode($_GET["cart"]), true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        die("Invalid cart data");
    }
    
    foreach ($cart as $item) {
        $total += $item["price"] * $item["quantity"];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = (int)$_SESSION["user_id"];
    
    $county = $_POST["county"];
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $address_line_1 = $_POST["address_line_1"];
    $address_line_2 = $_POST["address_line_2"] ?? ""; // Makes this field optional
    $city = $_POST["city"];
    $phone_number = $_POST["phone_number"];
    
    // Validate input data
    if (!preg_match('/^[A-Za-z]+$/', $first_name) || 
        !preg_match('/^[A-Za-z]+$/', $last_name) ||
        !preg_match('/^[A-Za-z]+$/', $city) ||
        !preg_match('/^\d{10}$/', $phone_number)) {
        die("Invalid input data");
    }
    
    $stmt = $conn->prepare("INSERT INTO addresses 
                          (user_id, county, first_name, last_name, address_line_1, address_line_2, city, phone_number)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("isssssss", $user_id,$county, $first_name, $last_name, $address_line_1, $address_line_2, $city, $phone_number);
    
    if ($stmt->execute()) {
        // Store cart data in session for payment.php
        $_SESSION["cart_data"] = $cart;
        $_SESSION["total_amount"] = $total;
        
        // Redirect to payment page
        header("Location: payment.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Page</title>
</head>
<body>

    <div class="top-bar">
        <a href="http://localhost/websiteproject/index.php"><h2>e-commerce</h2></a>
    </div>

    <div class="checkout-container">
        <div class="address-form">
            
            <form method="POST" id="checkout-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First name</label>
                        <input type="text" id="first_name" name="first_name" required>
                        <div id="first-name-error" class="error"></div>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last name</label>
                        <input type="text" id="last_name" name="last_name" required>
                        <div id="last-name-error" class="error"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="county">County</label>
                    <select id="county" name="county" required>
                        <option value="">Select County</option>
                        <option value="Galway">Galway</option>
                        <option value="Kerry">Kerry</option>
                        <option value="Carlow">Carlow</option>
                        <option value="Cork">Cork</option>
                        <option value="Caven">Caven</option>
                        <option value="Laois">Laois</option>
                        <option value="Dublin">Dublin</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="address_line_1">Address line 1</label>
                    <input type="text" id="address_line_1" name="address_line_1" required>
                </div>
                
                <div class="form-group">
                    <label for="address_line_2">Address line 2 (Optional)</label>
                    <input type="text" id="address_line_2" name="address_line_2">
                </div>
                
                <div class="form-group">
                    <label for="city">City/Town</label>
                    <input type="text" id="city" name="city" required>
                    <div id="city-error" class="error"></div>
                </div>
                
                <div class="form-group">
                    <label for="phone_number">Phone number</label>
                    <input type="tel" id="phone_number" name="phone_number" required>
                    <div id="phone-error" class="error"></div>
                </div>
                
                <input type="hidden" name="cart_data" value="<?php echo json_encode($cart); ?>">
                <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
                
                <button type="submit" class="continue-btn">Continue</button>
            </form>
        </div>

        <div class="cart-summary">
            <?php foreach ($cart as $item): ?>
                <div class="cart-item">
                    <span><?php echo htmlspecialchars($item["name"]); ?> × <?php echo $item["quantity"]; ?></span>
                    <span>$<?php echo number_format($item["price"] * $item["quantity"], 2); ?></span>
                </div>
            <?php endforeach; ?>
            
            <div class="total-price">
                TOTAL: $<?php echo number_format($total, 2); ?>
            </div>
        </div>
    </div>

    <script>
        // Restrict input to letters only for name and city fields
        document.getElementById('first_name').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^A-Za-z]/g, '');
        });

        document.getElementById('last_name').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^A-Za-z]/g, '');
        });

        document.getElementById('city').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^A-Za-z]/g, '');
        });

        // Restrict phone number to exactly 10 digits
        document.getElementById('phone_number').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').substr(0, 10);
        });

        // Form validation
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validate first name letters only
            const firstName = document.getElementById('first_name').value;
            if (!/^[A-Za-z]+$/.test(firstName)) {
                document.getElementById('first-name-error').textContent = 'Only letters are allowed';
                isValid = false;
            }
            
            // Validate last name letters only
            const lastName = document.getElementById('last_name').value;
            if (!/^[A-Za-z]+$/.test(lastName)) {
                document.getElementById('last-name-error').textContent = 'Only letters are allowed';
                isValid = false;
            }
            
            // Validate city letters only
            const city = document.getElementById('city').value;
            if (!/^[A-Za-z]+$/.test(city)) {
                document.getElementById('city-error').textContent = 'Only letters are allowed';
                isValid = false;
            }
            
            // Validate phone number checks for exactly 10 numbers
            const phone = document.getElementById('phone_number').value;
            if (!/^\d{10}$/.test(phone)) {
                document.getElementById('phone-error').textContent = 'Please enter exactly 10 digits';
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>

<style>
@font-face {
    font-family: "kondk";
    src: url(konkhmer-sleokchher-khmer-400-normal.ttf);
}

body, html {
    margin: 0;
    padding: 0;
    font-family: "kondk";
    background-color: #f9f9f9;
}

.top-bar {
    background-color: #29488d;
    color: white;
    padding: 15px;
    margin-bottom: 0;
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
}

.top-bar h2 {
    margin: 0 10px; 
}

.top-bar a {
    text-decoration: none;
    color: rgb(255, 255, 255);
}

.checkout-container {
    display: flex;
    justify-content: space-between;
    width: 80%;
    margin: 50px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 10px;
}

.address-form {
    width: 48%;
    padding: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: flex;
    gap: 15px;
}

.form-row .form-group {
    flex: 1;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: 600;
}

input, select {
    width: 82%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 15px;
}

.cart-summary {
    width: 48%;
    background-color: #f1f1f1;
    padding: 20px;
    border-radius: 10px;
}

.cart-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
}

.total-price {
    font-size: 20px;
    font-weight: bold;
    text-align: right;
    margin-top: 20px;
    color: #29488d;
}

.continue-btn {
    display: block;
    width: 100%;
    background-color: #5380e0;
    color: white;
    padding: 15px;
    text-align: center;
    font-size: 18px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 30px;
}

.continue-btn:hover {
    background-color: #436db3;
}

.error {
    color: red;
    font-size: 12px;
    margin-top: 5px;
}

@media (max-width: 768px) {
    .checkout-container {
        flex-direction: column;
        width: 95%;
    }

    .address-form, .cart-summary {
        width: 100%;
    }

    .cart-summary {
        margin-top: 20px;
    }
}
</style>