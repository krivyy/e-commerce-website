
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>Create an Account</h2>
            <form action="signup.php" method="POST">
                <input type="text" name="first_name" placeholder="First Name" required>
                <input type="text" name="last_name" placeholder="Last Name" required>
                <input type="email" name="gmail" placeholder="Gmail" required>
                <input type="tel" name="phone" placeholder="Phone Number" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Sign Up</button>
            </form>
        </div>
    </div>
<script>
    document.querySelector('form').addEventListener('submit', function (e){
    window.location.href = "/websiteproject/signin.php"; // This redirects the page, but it shouldn't be needed here
});

</script>
</body>
</html>

<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gmail = $_POST['gmail'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    // Print form data for debugging
    echo "First Name: " . $first_name . "<br>";
    echo "Last Name: " . $last_name . "<br>";
    echo "Gmail: " . $gmail . "<br>";
    echo "Phone: " . $phone . "<br>";
    echo "Password: " . $password . "<br>";

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Connect to the database
    $conn = new mysqli('localhost', 'root', '', 'user_db');

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize user inputs to prevent SQL injection
    $first_name = $conn->real_escape_string($first_name);
    $last_name = $conn->real_escape_string($last_name);
    $gmail = $conn->real_escape_string($gmail);
    $phone = $conn->real_escape_string($phone);

    // Insert data into the database
    $sql = "INSERT INTO users (first_name, last_name, gmail, phone, password) 
            VALUES ('$first_name', '$last_name', '$gmail', '$phone', '$hashed_password')";

if ($conn->query($sql) === TRUE) {
    // Redirect to sign-in page after successful submission
    header("Location: http://localhost/websiteproject/signin.php");
    exit;  // Don't forget to call exit after a header redirect
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

    // Close connection
    $conn->close();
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

input[type="text"],
input[type="email"],
input[type="tel"],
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


</style>
