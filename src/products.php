<?php
session_start(); 
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); 
    exit();
}

include 'databaseCon.php'; 


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_quantity = $_POST['product_quantity'];
    $username = $_SESSION['username'];

  
    $sql = "INSERT INTO orders (product_name, product_price, product_quantity, username)
            VALUES ('$product_name', $product_price, $product_quantity, '$username')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Item added to cart successfully!');</script>";
    } else {
        echo "<script>alert('Error: Could not add item to cart.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine</title>
    <link rel="stylesheet" href="pharmacy.css">
</head>
<body>
    <header>
        <h1>Medicine</h1>
    </header>
  
    <a href="index.php" class="btn btn-back">Back to Home</a>
    <div class="container">
        <div class="product-grid">
            <?php
         
            $sql = "SELECT name, price, description, image FROM products";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
             
                    $imagePath = "images/" . $row['image'];

            
                    echo "
                    <div class='product-card'>
                        <img src='{$imagePath}' alt='{$row['name']}' class='product-image'>
                        <div class='product-details'>
                            <h2 class='product-name'>{$row['name']}</h2>
                            <p class='product-price'>Price: {$row['price']} JD</p>
                            <p class='product-description'>{$row['description']}</p>
                            <form method='POST' class='add-to-cart-form'>
                                <input type='hidden' name='product_name' value='{$row['name']}'>
                                <input type='hidden' name='product_price' value='{$row['price']}'>
                                <input type='number' name='product_quantity' min='1' placeholder='Quantity' required>
                                <button type='submit' name='add_to_cart' class='add-to-cart-button'>Add to Cart</button>
                            </form>
                        </div>
                    </div>";
                }
            } else {
                echo "<p>No products available</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>
