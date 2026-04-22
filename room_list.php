<?php
include 'db_connection.php';

$sql = "SELECT * FROM Rooms_Tbl ORDER BY room_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Room Management</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Room Management</h2>
        
        <div class="button-group">
            <a href="room_add.php" class="btn">Add New Room</a>
            <a href="index.php" class="btn btn-secondary">Back to Menu</a>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Room ID</th>
                        <th>Room Type</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['room_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                            <td>$<?php echo number_format($row['price'], 2); ?></td>
                            <td class="action-buttons">
                                <a href="room_edit.php?id=<?php echo $row['room_id']; ?>" class="edit-btn">Edit</a>
                                <a href="room_delete.php?id=<?php echo $row['room_id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty-message">No rooms found. <a href="room_add.php">Add a new room.</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
