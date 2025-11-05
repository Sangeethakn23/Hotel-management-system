<?php
session_start();
require_once 'config.php';

// Fetch available rooms
$sql = "SELECT * FROM rooms WHERE status = 'available'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Hotel Management</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="my_bookings.php">My Bookings</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Welcome to Our Hotel</h1>
            <p>Experience luxury and comfort at its finest</p>
        </section>

        <section class="rooms">
            <h2>Available Rooms</h2>
            <div class="room-grid">
                <?php while($room = mysqli_fetch_assoc($result)): ?>
                    <div class="room-card">
                        <?php if($room['image_url']): ?>
                            <img src="<?php echo htmlspecialchars($room['image_url']); ?>" alt="Room Image">
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($room['room_type']); ?></h3>
                        <p>Room Number: <?php echo htmlspecialchars($room['room_number']); ?></p>
                        <p>Capacity: <?php echo htmlspecialchars($room['capacity']); ?> persons</p>
                        <p class="price">$<?php echo htmlspecialchars($room['price']); ?> per night</p>
                        <p class="description"><?php echo htmlspecialchars($room['description']); ?></p>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="book_room.php?room_id=<?php echo $room['room_id']; ?>" class="btn">Book Now</a>
                        <?php else: ?>
                            <a href="login.php" class="btn">Login to Book</a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 Hotel Management System. All rights reserved.</p>
    </footer>
</body>
</html> 