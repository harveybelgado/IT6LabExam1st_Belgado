<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $room_id = $conn->real_escape_string($_GET['id']);
    
    // Check if room has reservations
    $checkReservations = "SELECT COUNT(*) as count FROM Reservation_Tbl WHERE room_id=$room_id";
    $resResult = $conn->query($checkReservations);
    $resCount = $resResult->fetch_assoc()['count'];
    
    if ($resCount > 0) {
        // Delete associated reservations first
        $deleteSql = "DELETE FROM Reservation_Tbl WHERE room_id=$room_id";
        $conn->query($deleteSql);
    }
    
    // Now delete the room
    $sql = "DELETE FROM Rooms_Tbl WHERE room_id=$room_id";
    if ($conn->query($sql)) {
        header("Location: room_list.php?message=Room deleted successfully");
        exit();
    } else {
        header("Location: room_list.php?error=Error deleting room");
        exit();
    }
} else {
    header("Location: room_list.php");
    exit();
}
?>
