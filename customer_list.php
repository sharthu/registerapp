<?php
$servername = "YOUR_RDS_ENDPOINT";
$username = "admin";
$password = "Google31$";
$dbname = "customer_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, name, email, phone FROM customers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <title>Customer List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 80%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>

    <h2>မှတ်ပုံတင်ထားသော Customer စာရင်း</h2>

    <?php
    if ($result->num_rows > 0) {
        // Table စတင်ပြသခြင်း
        echo "<table><tr><th>ID</th><th>အမည်</th><th>အီးမေးလ်</th><th>ဖုန်းနံပါတ်</th></tr>";
        
        while($row = $result->fetch_assoc()) {
            echo "<tr><td>" . $row["id"]. "</td><td>" . $row["name"]. "</td><td>" . $row["email"]. "</td><td>" . $row["phone"]. "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Database ထဲတွင် Customer စာရင်း မရှိသေးပါ။</p>";
    }
    $conn->close();
    ?>
    
    <p style="margin-top: 20px;"><a href="index.html">နောက်သို့ ပြန်သွားရန်</a></p>

</body>
</html>