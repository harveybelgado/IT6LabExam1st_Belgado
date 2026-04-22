<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $guest_id = $conn->real_escape_string($_GET['id']);
    
    // Get guest info first
    $sql = "SELECT * FROM Guests_Tbl WHERE guest_id=$guest_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $guest = $result->fetch_assoc();
        
        // Check if guest has reservations
        $checkReservations = "SELECT COUNT(*) as count FROM Reservation_Tbl WHERE guest_id=$guest_id";
        $resResult = $conn->query($checkReservations);
        $resCount = $resResult->fetch_assoc()['count'];
        
        if ($resCount > 0) {
            // Delete associated reservations first
            $deleteSql = "DELETE FROM Reservation_Tbl WHERE guest_id=$guest_id";
            $conn->query($deleteSql);
        }
        
        // Now delete the guest
        $sql = "DELETE FROM Guests_Tbl WHERE guest_id=$guest_id";
        if ($conn->query($sql)) {
            header("Location: guest_list.php?message=Guest deleted successfully");
            exit();
        } else {
            header("Location: guest_list.php?error=Error deleting guest");
            exit();
        }
    } else {
        header("Location: guest_list.php?error=Guest not found");
        exit();
    }
} else {
    header("Location: guest_list.php");
    exit();
}
?>
