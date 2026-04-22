<?php
include 'db_connection.php';

$sql = "SELECT * FROM Guests_Tbl ORDER BY guest_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Guest Management</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Guest Management</h2>
        
        <div class="button-group">
            <a href="guest_add.php" class="btn">Add New Guest</a>
            <a href="index.php" class="btn btn-secondary">Back to Menu</a>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Guest ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['guest_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['firstname']); ?></td>
                            <td><?php echo htmlspecialchars($row['lastname']); ?></td>
                            <td class="action-buttons">
                                <a href="guest_edit.php?id=<?php echo $row['guest_id']; ?>" class="edit-btn">Edit</a>
                                <a href="guest_delete.php?id=<?php echo $row['guest_id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty-message">No guests found. <a href="guest_add.php">Add a new guest.</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
