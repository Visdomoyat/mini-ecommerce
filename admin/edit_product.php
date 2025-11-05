<?php 
include '../includes/db.php';

$id =(int)$_GET['id'];
$result = $conn->query("SELECT * FROM prodcuts WHERE id=$id");
$product = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=? WHERE id=?");
    $stmt->bind_param("ssdi", $name, $description, $price, $id);
    $stmt->execute();

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
</head>
<body>
    <h1>Edit Product</h1>
    <form method="POST">
        <label for="text">Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name'])?>" required><br><br>

        <label for="text">Description:</label><br>
        <textarea name="description" required><?= htmspecialchars($prodcut['description']) ?></textarea><br><br>

        <label for="number">Price:</label><br>
        <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($product['price'])?>" required><br><br>

        <button type="submit" >Update</button>

    </form>
</body>
</html>