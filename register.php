<?php
$servername = "YOUR_RDS_ENDPOINT"; 
$username = "admin"; 
$password = "Google31$"; 
$dbname = "customer_db"; 

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$stmt = $conn->prepare("INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $phone);

if ($stmt->execute()) {
    echo "<h2>မှတ်ပုံတင်ခြင်း အောင်မြင်ပါသည်။</h2>";
    echo "<p>နာမည်: " . $name . "</p>";
    echo "<p><a href='index.html'>အိမ်စာမျက်နှာသို့ ပြန်သွားရန်</a></p>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>