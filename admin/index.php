<?php
include '../includes/db.php';
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Admin - Products</title>
</head>
<body>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1>MyShop Admin Product</h1>
    <a href="add_product.php"> Add New Product</a>
    </div>
 
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price ($)</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?> </td>
                <td>
                    <?php if (!empty($row['image'])): ?>
                        <img src="../uploads/<?=htmlspecialchars($row['image']) ?>" width="50" height="50">
                    <?php else: ?>
                        No image 
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['price']) ?></td>
                <td><?= htmlspecialchars($row['description'])?></td>
                <td>
                    <a href="edit_product.php?id=<?= $row['id'] ?>">Edit</a>
                    <a href="delete_product.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this product?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
