<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $reservation_id = $conn->real_escape_string($_GET['id']);
    
    // Delete the reservation
    $sql = "DELETE FROM Reservation_Tbl WHERE reservation_id=$reservation_id";
    if ($conn->query($sql)) {
        header("Location: reservation_list.php?message=Reservation deleted successfully");
        exit();
    } else {
        header("Location: reservation_list.php?error=Error deleting reservation");
        exit();
    }
} else {
    header("Location: reservation_list.php");
    exit();
}
?>
