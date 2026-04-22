<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $room_id = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM Rooms_Tbl WHERE room_id=$room_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // Redirect to add.php with id parameter for editing
        header("Location: room_add.php?id=$room_id");
        exit();
    }
}
header("Location: room_list.php");
exit();
?>
