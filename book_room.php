<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get room ID from URL
$room_id = isset($_GET['room_id']) ? (int)$_GET['room_id'] : 0;

// Fetch room details
$sql = "SELECT * FROM rooms WHERE room_id = $room_id AND status = 'available'";
$result = mysqli_query($conn, $sql);
$room = mysqli_fetch_assoc($result);

if (!$room) {
    header('Location: index.php');
    exit();
}

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $check_in_date = mysqli_real_escape_string($conn, $_POST['check_in_date']);
    $check_out_date = mysqli_real_escape_string($conn, $_POST['check_out_date']);
    $user_id = $_SESSION['user_id'];

    // Calculate total price
    $check_in = new DateTime($check_in_date);
    $check_out = new DateTime($check_out_date);
    $interval = $check_in->diff($check_out);
    $nights = $interval->days;
    $total_price = $room['price'] * $nights;

    // Check for overlapping bookings
    $check_sql = "SELECT * FROM bookings 
                  WHERE room_id = $room_id 
                  AND status != 'cancelled'
                  AND (
                      (check_in_date BETWEEN '$check_in_date' AND '$check_out_date')
                      OR (check_out_date BETWEEN '$check_in_date' AND '$check_out_date')
                      OR (check_in_date <= '$check_in_date' AND check_out_date >= '$check_out_date')
                  )";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "Room is not available for selected dates";
    } else {
        $sql = "INSERT INTO bookings (user_id, room_id, check_in_date, check_out_date, total_price) 
                VALUES ($user_id, $room_id, '$check_in_date', '$check_out_date', $total_price)";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Booking successful!";
            header('Location: my_bookings.php');
            exit();
        } else {
            $error = "Error creating booking: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Room - Hotel Management</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .booking-container {
            max-width: 800px;
            margin: 150px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .room-details {
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 4px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .submit-btn {
            width: 100%;
            background-color: #2ecc71;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .error {
            color: #e74c3c;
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

    <div class="booking-container">
        <h1>Book Room</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="room-details">
            <h2><?php echo htmlspecialchars($room['room_type']); ?> Room</h2>
            <p>Room Number: <?php echo htmlspecialchars($room['room_number']); ?></p>
            <p>Price per Night: $<?php echo htmlspecialchars($room['price']); ?></p>
            <p>Capacity: <?php echo htmlspecialchars($room['capacity']); ?> persons</p>
            <p><?php echo htmlspecialchars($room['description']); ?></p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="check_in_date">Check-in Date:</label>
                <input type="date" id="check_in_date" name="check_in_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label for="check_out_date">Check-out Date:</label>
                <input type="date" id="check_out_date" name="check_out_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>

            <button type="submit" class="submit-btn">Confirm Booking</button>
        </form>
    </div>

    <script>
        // Set minimum check-out date to check-in date
        document.getElementById('check_in_date').addEventListener('change', function() {
            document.getElementById('check_out_date').min = this.value;
        });
    </script>
</body>
</html> 