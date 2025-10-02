<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'databaseCon.php';


$username = $_SESSION['username'];


$userQuery = "SELECT email FROM users WHERE username='$username'";
$userResult = $conn->query($userQuery);

if ($userResult->num_rows > 0) {
    $userData = $userResult->fetch_assoc();
    $email = $userData['email'];
} else {
    $email = "Email not available";
}


$orderQuery = "SELECT * FROM orders WHERE username='$username'";
$orderResult = $conn->query($orderQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="pharmacy.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Medicine</a></li>
                <li><a href="cart.php">My Cart</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section id="profile">
            <h2>Your Profile</h2>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        </section>

        <section id="orders">
            <h2>My Orders</h2>
            <table>
                <thead>
                    <tr>
                        <th>Medicine Name</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    if ($orderResult->num_rows > 0) {
                        while ($row = $orderResult->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['product_name']}</td>
                                <td>{$row['product_quantity']}</td>
                                <td>" . ($row['product_price'] * $row['product_quantity']) . " JD</td>
                            </tr>";
                            $total += $row['product_price'] * $row['product_quantity'];
                        }
                    } else {
                        echo "<tr><td colspan='3'>No orders yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <p>Total: <?php echo $total; ?> JD</p>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Amr's Pharmacy.</p>
    </footer>
</body>
</html>
