<?php
include 'databaseCon.php'; 
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medicine = $_POST['medicine'];
    $quantity = $_POST['quantity'];
    $username = $_SESSION['username'];

   
    $sql = "SELECT price FROM products WHERE name='$medicine'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $price = $row['price'];
        $total_price = $price * $quantity;

    
        $sql_insert = "INSERT INTO orders (product_name, product_price, product_quantity, username)
                       VALUES ('$medicine', $price, $quantity, '$username')";
        if ($conn->query($sql_insert) === TRUE) {
            header("Location: cart.php");
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Medicine not found in the database.";
    }
} else {
    echo "Invalid request.";
}
?>
