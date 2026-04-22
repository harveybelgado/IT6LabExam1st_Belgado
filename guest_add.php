<?php
include 'db_connection.php';

$message = "";
$isEditing = false;
$guest = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $conn->real_escape_string($_POST['firstname']);
    $lastname = $conn->real_escape_string($_POST['lastname']);
    
    if (empty($firstname) || empty($lastname)) {
        $message = "error: All fields are required!";
    } else {
        if (isset($_POST['guest_id']) && !empty($_POST['guest_id'])) {
            // Update
            $guest_id = $conn->real_escape_string($_POST['guest_id']);
            $sql = "UPDATE Guests_Tbl SET firstname='$firstname', lastname='$lastname' WHERE guest_id=$guest_id";
            if ($conn->query($sql)) {
                $message = "success: Guest updated successfully!";
                header("refresh:2; url=guest_list.php");
            } else {
                $message = "error: Error updating guest: " . $conn->error;
            }
        } else {
            // Add
            $sql = "INSERT INTO Guests_Tbl (firstname, lastname) VALUES ('$firstname', '$lastname')";
            if ($conn->query($sql)) {
                $message = "success: Guest added successfully!";
                $_POST['firstname'] = "";
                $_POST['lastname'] = "";
                header("refresh:2; url=guest_list.php");
            } else {
                $message = "error: Error adding guest: " . $conn->error;
            }
        }
    }
}

// Check if editing
if (isset($_GET['id'])) {
    $guest_id = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM Guests_Tbl WHERE guest_id=$guest_id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $guest = $result->fetch_assoc();
        $isEditing = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $isEditing ? "Edit Guest" : "Add Guest"; ?></title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h2><?php echo $isEditing ? "Edit Guest" : "Add New Guest"; ?></h2>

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
                <input type="hidden" name="guest_id" value="<?php echo $guest['guest_id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="firstname">First Name:</label>
                <input type="text" id="firstname" name="firstname" value="<?php echo $guest ? htmlspecialchars($guest['firstname']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="lastname">Last Name:</label>
                <input type="text" id="lastname" name="lastname" value="<?php echo $guest ? htmlspecialchars($guest['lastname']) : ''; ?>" required>
            </div>

            <div class="button-group">
                <button type="submit"><?php echo $isEditing ? "Update Guest" : "Add Guest"; ?></button>
                <a href="guest_list.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</body>
</html>
