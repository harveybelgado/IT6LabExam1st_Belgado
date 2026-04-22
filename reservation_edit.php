<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $reservation_id = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM Reservation_Tbl WHERE reservation_id=$reservation_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // Redirect to add.php with id parameter for editing
        header("Location: reservation_add.php?id=$reservation_id");
        exit();
    }
}
header("Location: reservation_list.php");
exit();
?>
