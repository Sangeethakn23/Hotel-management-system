<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's statistics
$stats = array();

// Total bookings
$sql = "SELECT COUNT(*) as total FROM bookings WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);
$stats['total_bookings'] = mysqli_fetch_assoc($result)['total'];

// Upcoming bookings
$sql = "SELECT COUNT(*) as upcoming FROM bookings 
        WHERE user_id = $user_id 
        AND check_in_date >= CURDATE() 
        AND status = 'confirmed'";
$result = mysqli_query($conn, $sql);
$stats['upcoming_bookings'] = mysqli_fetch_assoc($result)['upcoming'];

// Past bookings
$sql = "SELECT COUNT(*) as past FROM bookings 
        WHERE user_id = $user_id 
        AND check_out_date < CURDATE()";
$result = mysqli_query($conn, $sql);
$stats['past_bookings'] = mysqli_fetch_assoc($result)['past'];

// Fetch user's upcoming bookings
$sql = "SELECT b.*, r.room_type, r.room_number 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.room_id 
        WHERE b.user_id = $user_id 
        AND b.check_in_date >= CURDATE() 
        ORDER BY b.check_in_date ASC 
        LIMIT 5";
$upcoming_bookings = mysqli_query($conn, $sql);

// Fetch available rooms
$sql = "SELECT * FROM rooms WHERE status = 'available' LIMIT 3";
$available_rooms = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Hotel Management</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 100px auto;
            padding: 20px;
        }
        .welcome-section {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .welcome-section h1 {
            margin: 0;
            font-size: 2rem;
        }
        .welcome-section p {
            margin: 10px 0 0;
            opacity: 0.9;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #2ecc71;
        }
        .stat-card h3 {
            margin: 10px 0;
            color: #333;
        }
        .stat-card p {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2ecc71;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        .upcoming-bookings, .available-rooms {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .booking-list {
            list-style: none;
        }
        .booking-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .booking-item:last-child {
            border-bottom: none;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        .status-confirmed {
            background-color: #2ecc71;
            color: white;
        }
        .room-card {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        .room-card:last-child {
            border-bottom: none;
        }
        .room-card h3 {
            margin: 0 0 10px;
            color: #333;
        }
        .room-card p {
            margin: 5px 0;
            color: #666;
        }
        .room-card .price {
            color: #2ecc71;
            font-weight: bold;
        }
        .book-btn {
            display: inline-block;
            background-color: #2ecc71;
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            margin-top: 10px;
            transition: background-color 0.3s;
        }
        .book-btn:hover {
            background-color: #27ae60;
        }
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .action-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: transform 0.3s;
        }
        .action-card:hover {
            transform: translateY(-5px);
        }
        .action-card i {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #3498db;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">Hotel Management</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="my_bookings.php">My Bookings</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="dashboard-container">
        <div class="welcome-section">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>Here's an overview of your hotel bookings and available rooms.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3>Total Bookings</h3>
                <p><?php echo $stats['total_bookings']; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-alt"></i>
                <h3>Upcoming Bookings</h3>
                <p><?php echo $stats['upcoming_bookings']; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-history"></i>
                <h3>Past Bookings</h3>
                <p><?php echo $stats['past_bookings']; ?></p>
            </div>
        </div>

        <div class="quick-actions">
            <a href="index.php" class="action-card">
                <i class="fas fa-search"></i>
                <h3>Browse Rooms</h3>
            </a>
            <a href="my_bookings.php" class="action-card">
                <i class="fas fa-list"></i>
                <h3>View All Bookings</h3>
            </a>
        </div>

        <div class="dashboard-grid">
            <div class="upcoming-bookings">
                <h2>Upcoming Bookings</h2>
                <?php if (mysqli_num_rows($upcoming_bookings) > 0): ?>
                    <ul class="booking-list">
                        <?php while($booking = mysqli_fetch_assoc($upcoming_bookings)): ?>
                            <li class="booking-item">
                                <div>
                                    <strong>Booking #<?php echo $booking['booking_id']; ?></strong>
                                    <p><?php echo htmlspecialchars($booking['room_type']); ?> - Room #<?php echo htmlspecialchars($booking['room_number']); ?></p>
                                    <small><?php echo date('M j, Y', strtotime($booking['check_in_date'])); ?> to <?php echo date('M j, Y', strtotime($booking['check_out_date'])); ?></small>
                                </div>
                                <span class="status-badge status-confirmed">Confirmed</span>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>No upcoming bookings.</p>
                <?php endif; ?>
            </div>

            <div class="available-rooms">
                <h2>Available Rooms</h2>
                <?php while($room = mysqli_fetch_assoc($available_rooms)): ?>
                    <div class="room-card">
                        <h3><?php echo htmlspecialchars($room['room_type']); ?></h3>
                        <p>Room #<?php echo htmlspecialchars($room['room_number']); ?></p>
                        <p>Capacity: <?php echo htmlspecialchars($room['capacity']); ?> persons</p>
                        <p class="price">$<?php echo htmlspecialchars($room['price']); ?> per night</p>
                        <a href="book_room.php?room_id=<?php echo $room['room_id']; ?>" class="book-btn">Book Now</a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html> 