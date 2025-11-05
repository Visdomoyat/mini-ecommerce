<?php 
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("INSERT INTO products (name, description, price) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $name, $description, $price);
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
    <title>Add Product</title>
</head>
<body>
    <h1>Add New Product</h1>
    <form method="POST">
     <label for="text">Name:</label><br>
     <input type="text" name="name" required><br><br>
     
     <label for="text">Description</label><br>
     <textarea name="description" required></textarea><br><br>

     <label for="number">Price:</label>
     <input type="number" name="price" step="0.01" required><br><br>

     <button type="submit">Save</button>
     </form>
</body>
</html>