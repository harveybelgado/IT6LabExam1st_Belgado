<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $guest_id = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM Guests_Tbl WHERE guest_id=$guest_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $guest = $result->fetch_assoc();
        // Redirect to add.php with id parameter for editing
        header("Location: guest_add.php?id=$guest_id");
        exit();
    }
}
header("Location: guest_list.php");
exit();
?>
