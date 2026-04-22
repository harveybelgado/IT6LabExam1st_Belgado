<?php
include 'db_connection.php';

// INNER JOIN to combine reservation, guest, and room data
$sql = "SELECT 
            r.reservation_id,
            CONCAT(g.firstname, ' ', g.lastname) as guest_name,
            rm.room_type,
            r.reservation_date,
            rm.price
        FROM Reservation_Tbl r
        INNER JOIN Guests_Tbl g ON r.guest_id = g.guest_id
        INNER JOIN Rooms_Tbl rm ON r.room_id = rm.room_id
        ORDER BY r.reservation_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reservation Management</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Reservation Management</h2>
        
        <div class="button-group">
            <a href="reservation_add.php" class="btn">Add New Reservation</a>
            <a href="index.php" class="btn btn-secondary">Back to Menu</a>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Reservation ID</th>
                        <th>Guest Name</th>
                        <th>Room Type</th>
                        <th>Date</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['reservation_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['guest_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['reservation_date']); ?></td>
                            <td>$<?php echo number_format($row['price'], 2); ?></td>
                            <td class="action-buttons">
                                <a href="reservation_edit.php?id=<?php echo $row['reservation_id']; ?>" class="edit-btn">Edit</a>
                                <a href="reservation_delete.php?id=<?php echo $row['reservation_id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty-message">No reservations found. <a href="reservation_add.php">Add a new reservation.</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
