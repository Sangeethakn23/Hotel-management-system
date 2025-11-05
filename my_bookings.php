<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle booking cancellation
if (isset($_POST['cancel_booking'])) {
    $booking_id = mysqli_real_escape_string($conn, $_POST['booking_id']);
    $sql = "UPDATE bookings SET status = 'cancelled' WHERE booking_id = '$booking_id' AND user_id = $user_id";
    mysqli_query($conn, $sql);
    header('Location: my_bookings.php');
    exit();
}

// Fetch user's bookings
$sql = "SELECT b.*, r.room_number, r.room_type, r.price 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.room_id 
        WHERE b.user_id = $user_id 
        ORDER BY b.check_in_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Hotel Management</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .bookings-container {
            max-width: 1000px;
            margin: 150px auto;
            padding: 20px;
        }
        .booking-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .booking-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .booking-detail-item {
            margin-bottom: 10px;
        }
        .booking-detail-item label {
            font-weight: bold;
            color: #666;
        }
        .status {
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
        }
        .status-pending {
            background-color: #f1c40f;
            color: #fff;
        }
        .status-confirmed {
            background-color: #2ecc71;
            color: #fff;
        }
        .status-cancelled {
            background-color: #e74c3c;
            color: #fff;
        }
        .cancel-btn {
            background-color: #e74c3c;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .success-message {
            background-color: #2ecc71;
            color: white;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">Hotel Management</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="my_bookings.php">My Bookings</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="bookings-container">
        <h1>My Bookings</h1>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-message">
                <?php 
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($booking = mysqli_fetch_assoc($result)): ?>
                <div class="booking-card">
                    <div class="booking-header">
                        <h2>Booking #<?php echo $booking['booking_id']; ?></h2>
                        <span class="status status-<?php echo strtolower($booking['status']); ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>
                    </div>
                    
                    <div class="booking-details">
                        <div class="booking-detail-item">
                            <label>Room Type:</label>
                            <p><?php echo htmlspecialchars($booking['room_type']); ?></p>
                        </div>
                        <div class="booking-detail-item">
                            <label>Room Number:</label>
                            <p><?php echo htmlspecialchars($booking['room_number']); ?></p>
                        </div>
                        <div class="booking-detail-item">
                            <label>Check-in Date:</label>
                            <p><?php echo date('F j, Y', strtotime($booking['check_in_date'])); ?></p>
                        </div>
                        <div class="booking-detail-item">
                            <label>Check-out Date:</label>
                            <p><?php echo date('F j, Y', strtotime($booking['check_out_date'])); ?></p>
                        </div>
                        <div class="booking-detail-item">
                            <label>Total Price:</label>
                            <p>$<?php echo number_format($booking['total_price'], 2); ?></p>
                        </div>
                    </div>

                    <?php if ($booking['status'] === 'pending'): ?>
                        <form method="POST" style="margin-top: 15px;">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                            <button type="submit" name="cancel_booking" class="cancel-btn" onclick="return confirm('Are you sure you want to cancel this booking?')">
                                Cancel Booking
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>You haven't made any bookings yet.</p>
        <?php endif; ?>
    </div>
</body>
</html> 