<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>Sign In</h2>
            <?php if (isset($_SESSION['error'])): ?>
                <p style="color: red;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
            <?php endif; ?>
            <form action="signin.php" method="POST">
                <input type="email" name="gmail" placeholder="Gmail" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Sign In</button>
            </form>
            <p><a href="signup.php">Create an Account</a></p>
        </div>
    </div>
</body>
</html>


<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $gmail = $_POST['gmail'];
    $password = $_POST['password'];

    $conn = new mysqli('localhost', 'root', '', 'user_db');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT id, first_name, password FROM users WHERE gmail = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $gmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Store both ID and first name in session so could be used later
            $_SESSION["user_id"] = (int)$user["id"];  // Store the integer ID
            $_SESSION['user_name'] = $user['first_name']; // Store name for display
            header("Location: http://localhost/websiteproject/index.php");
            exit();
        } else {
            $_SESSION['error'] = "Invalid password!";
        }
    } else {
        $_SESSION['error'] = "User not found!";
    }

    $stmt->close();
    $conn->close();
    header("Location: signin.php");
    exit();
}
?>



<style>
@font-face {
    font-family: "kondk";
    src: url("konkhmer-sleokchher-khmer-400-normal.ttf");
}

body, html {
    margin: 0;
    padding: 0;
    font-family: "kondk";
    background-color: #f5f8fc;
    color: #333;
    height: 100%;
}

.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.form-box {
    width: 100%;
    max-width: 400px;
    padding: 20px;
    background-color: white;
    border-radius: 8px;

    text-align: center;
}

h2 {
    color: #29488d;
    margin-bottom: 20px;
    font-size: 24px;
}

input[type="email"],
input[type="password"] {
    padding: 12px;
    width: 93%;
    border: 1px solid black;
    border-radius: 4px;
    margin-bottom: 15px;
    background-color: white;
    font-size: 16px;
}

button {
    padding: 12px;
    background-color: #29488d;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
    width: 100%;
    margin-top: 15px;
}

button:hover {
    background-color: #1c336b;
}

a {
    text-decoration: none;
    color: #29488d;
    font-size: 14px;
}

a:hover {
    text-decoration: underline;
}


</style>
