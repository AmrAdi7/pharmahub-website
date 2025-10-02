<?php
session_start(); 
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'databaseCon.php';
$username = $_SESSION['username'];


if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM orders WHERE id = $delete_id AND username = '$username'";
    $conn->query($sql);
}


if (isset($_POST['update_quantity'])) {
    $update_id = $_POST['order_id'];
    $new_quantity = $_POST['quantity'];
    $sql = "UPDATE orders SET product_quantity = $new_quantity WHERE id = $update_id AND username = '$username'";
    $conn->query($sql);
}

$sql = "SELECT * FROM orders WHERE username = '$username'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="pharmacy.css">
</head>
<body>
    <header>
        <h1>Your Cart</h1>
    </header>
   
    <a href="index.php" class="btn btn-back">Back to Home</a>
    <main>
        <table>
            <thead>
                <tr>
                    <th>Medicine</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $product_total = $row['product_price'] * $row['product_quantity'];
                        $total += $product_total;
                        echo "
                        <tr>
                            <td>{$row['product_name']}</td>
                            <td>
                                <form method='POST' style='display:inline-block;'>
                                    <input type='hidden' name='order_id' value='{$row['id']}'>
                                    <input type='number' name='quantity' value='{$row['product_quantity']}' min='1' required>
                                    <button type='submit' name='update_quantity' class='btn btn-primary'>Update</button>
                                </form>
                            </td>
                            <td>{$product_total} JD</td>
                            <td>
                                <a href='cart.php?delete_id={$row['id']}' class='btn btn-danger'>Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Your cart is empty.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <p><strong>Total: <?php echo $total; ?> JD</strong></p>
    </main>
</body>
</html>
