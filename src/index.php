<?php
session_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy</title>
    <link rel="stylesheet" href="pharmacy.css">
    <meta name="google-site-verification" content="ecakuf-iu1KVP8ubrHgQxe0mJNAVujUKgAjdSbonMHc" />
    <script>
    
        function displayGreeting(username) {
            const now = new Date();
            const hour = now.getHours();
            let greeting = "Welcome!";

            if (hour < 12) {
                greeting = "Good Morning";
            } else if (hour < 18) {
                greeting = "Good Afternoon";
            } else {
                greeting = "Good Evening";
            }

            document.getElementById("greeting").innerText = `${greeting}, ${username}!`;
        }

        let currentSlide = 0;
        const images = [
            "images/med1.jpg",
            "images/med2.jpg",
            "images/med3.jpg",
            "images/med4.jpg",
            "images/med5.jpg",
            "images/med6.jpg",
            "images/med7.jpg",
            "images/med8.jpg",
            "images/med9.jpg",
            "images/med10.jpg",
            "images/med11.jpg",
            "images/med12.jpg"
        ];

        function changeSlide() {
            const sliderImage = document.getElementById("slider-image");
            currentSlide = (currentSlide + 1) % images.length;
            sliderImage.src = images[currentSlide];
        }

        setInterval(changeSlide, 2000); 
    </script>
</head>
<body onload="displayGreeting('<?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?>')">
    <header>
        <h1 id="greeting">Welcome to Amr's Pharmacy</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Medicine</a></li>
                <li><a href="cart.php">My Cart</a></li>
                <li><a href="profile.php">Profile</a></li>

                <?php if (isset($_SESSION['username'])): ?>
                    <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Signup</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main class="flex-container">
   
        <section id="order-medicines">
            <h2>Order Medicines</h2>
            <p>Your health is our priority.</p>
            <form action="order.php" method="POST">
                <label for="medicine">Select Medicine:</label>
                <select id="medicine" name="medicine">
                    <?php
                    include 'databaseCon.php';

                    $sql = "SELECT name, price, description FROM products";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['name']}'>
                                {$row['name']} - {$row['price']} JD ({$row['description']})
                            </option>";
                        }
                    } else {
                        echo "<option value=''>No medicines available</option>";
                    }
                    ?>
                </select>
                <br><br>
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="1" required>
                <br><br>
                <button type="submit">Order Now</button>
            </form>
        </section>

        
        <section id="slider">
            <img id="slider-image" src="images/med1.jpg" alt="Medicine Image">
        </section>

        
    </main>
    <footer>
        <p>&copy; 2025 Amr's Pharmacy.</p>
        <p>&copy; Email: amrpharmacy@gmail.com</p>
        <p>&copy; To contact: 00962-7911-64564</p>
    </footer>
</body>
</html>
