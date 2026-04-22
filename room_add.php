<?php
include 'db_connection.php';

$message = "";
$isEditing = false;
$room = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_type = $conn->real_escape_string($_POST['room_type']);
    $price = $conn->real_escape_string($_POST['price']);
    
    if (empty($room_type) || empty($price)) {
        $message = "error: All fields are required!";
    } elseif (!is_numeric($price) || $price < 0) {
        $message = "error: Price must be a valid positive number!";
    } else {
        if (isset($_POST['room_id']) && !empty($_POST['room_id'])) {
            // Update
            $room_id = $conn->real_escape_string($_POST['room_id']);
            $sql = "UPDATE Rooms_Tbl SET room_type='$room_type', price='$price' WHERE room_id=$room_id";
            if ($conn->query($sql)) {
                $message = "success: Room updated successfully!";
                header("refresh:2; url=room_list.php");
            } else {
                $message = "error: Error updating room: " . $conn->error;
            }
        } else {
            // Add
            $sql = "INSERT INTO Rooms_Tbl (room_type, price) VALUES ('$room_type', '$price')";
            if ($conn->query($sql)) {
                $message = "success: Room added successfully!";
                $_POST['room_type'] = "";
                $_POST['price'] = "";
                header("refresh:2; url=room_list.php");
            } else {
                $message = "error: Error adding room: " . $conn->error;
            }
        }
    }
}

// Check if editing
if (isset($_GET['id'])) {
    $room_id = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM Rooms_Tbl WHERE room_id=$room_id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $room = $result->fetch_assoc();
        $isEditing = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $isEditing ? "Edit Room" : "Add Room"; ?></title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h2><?php echo $isEditing ? "Edit Room" : "Add New Room"; ?></h2>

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
                <input type="hidden" name="room_id" value="<?php echo $room['room_id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="room_type">Room Type:</label>
                <input type="text" id="room_type" name="room_type" placeholder="e.g., Single Room, Double Room" value="<?php echo $room ? htmlspecialchars($room['room_type']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="price">Price ($):</label>
                <input type="number" id="price" name="price" placeholder="e.g., 50.00" step="0.01" min="0" value="<?php echo $room ? htmlspecialchars($room['price']) : ''; ?>" required>
            </div>

            <div class="button-group">
                <button type="submit"><?php echo $isEditing ? "Update Room" : "Add Room"; ?></button>
                <a href="room_list.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</body>
</html>
