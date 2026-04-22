<?php
include 'db_connection.php';

$message = "";
$isEditing = false;
$reservation = null;

// Get all guests for dropdown
$guestsSql = "SELECT guest_id, CONCAT(firstname, ' ', lastname) as guest_name FROM Guests_Tbl ORDER BY firstname";
$guestsResult = $conn->query($guestsSql);

// Get all rooms for dropdown
$roomsSql = "SELECT room_id, room_type, price FROM Rooms_Tbl ORDER BY room_type";
$roomsResult = $conn->query($roomsSql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $guest_id = $conn->real_escape_string($_POST['guest_id']);
    $room_id = $conn->real_escape_string($_POST['room_id']);
    $reservation_date = $conn->real_escape_string($_POST['reservation_date']);
    
    if (empty($guest_id) || empty($room_id) || empty($reservation_date)) {
        $message = "error: All fields are required!";
    } else {
        // Validate date format
        $dateValidation = DateTime::createFromFormat('Y-m-d', $reservation_date);
        if (!$dateValidation || $dateValidation->format('Y-m-d') !== $reservation_date) {
            $message = "error: Invalid date format!";
        } else {
            if (isset($_POST['reservation_id']) && !empty($_POST['reservation_id'])) {
                // Update
                $reservation_id = $conn->real_escape_string($_POST['reservation_id']);
                $sql = "UPDATE Reservation_Tbl SET guest_id='$guest_id', room_id='$room_id', reservation_date='$reservation_date' WHERE reservation_id=$reservation_id";
                if ($conn->query($sql)) {
                    $message = "success: Reservation updated successfully!";
                    header("refresh:2; url=reservation_list.php");
                } else {
                    $message = "error: Error updating reservation: " . $conn->error;
                }
            } else {
                // Add
                $sql = "INSERT INTO Reservation_Tbl (guest_id, room_id, reservation_date) VALUES ('$guest_id', '$room_id', '$reservation_date')";
                if ($conn->query($sql)) {
                    $message = "success: Reservation added successfully!";
                    $_POST['guest_id'] = "";
                    $_POST['room_id'] = "";
                    $_POST['reservation_date'] = "";
                    header("refresh:2; url=reservation_list.php");
                } else {
                    $message = "error: Error adding reservation: " . $conn->error;
                }
            }
        }
    }
}

// Check if editing
if (isset($_GET['id'])) {
    $reservation_id = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM Reservation_Tbl WHERE reservation_id=$reservation_id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $reservation = $result->fetch_assoc();
        $isEditing = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $isEditing ? "Edit Reservation" : "Add Reservation"; ?></title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h2><?php echo $isEditing ? "Edit Reservation" : "Add New Reservation"; ?></h2>

        <?php if (!empty($message)): ?>
            <?php 
            $type = strpos($message, "error") !== false ? "error" : "success";
            $text = substr($message, strpos($message, ":") + 1);
            ?>
            <div class="<?php echo $type; ?>">
                <?php echo htmlspecialchars($text); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form-container">
            <?php if ($isEditing): ?>
                <input type="hidden" name="reservation_id" value="<?php echo $reservation['reservation_id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="guest_id">Guest:</label>
                <select id="guest_id" name="guest_id" required>
                    <option value="">-- Select a Guest --</option>
                    <?php 
                    $guestsResult->data_seek(0);
                    while($row = $guestsResult->fetch_assoc()): 
                    ?>
                        <option value="<?php echo $row['guest_id']; ?>" <?php echo $reservation && $reservation['guest_id'] == $row['guest_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($row['guest_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="room_id">Room:</label>
                <select id="room_id" name="room_id" required>
                    <option value="">-- Select a Room --</option>
                    <?php 
                    $roomsResult->data_seek(0);
                    while($row = $roomsResult->fetch_assoc()): 
                    ?>
                        <option value="<?php echo $row['room_id']; ?>" <?php echo $reservation && $reservation['room_id'] == $row['room_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($row['room_type'] . " - $" . number_format($row['price'], 2)); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="reservation_date">Reservation Date:</label>
                <input type="date" id="reservation_date" name="reservation_date" value="<?php echo $reservation ? htmlspecialchars($reservation['reservation_date']) : ''; ?>" required>
            </div>

            <div class="button-group">
                <button type="submit"><?php echo $isEditing ? "Update Reservation" : "Add Reservation"; ?></button>
                <a href="reservation_list.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</body>
</html>
