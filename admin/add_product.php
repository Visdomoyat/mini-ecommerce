<?php 
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $imageName = null;

    if(!empty($_FILES['image']['name'])) {
        $targetDir = '../uploads/';
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            echo "Image uploaded successfully.<br>";
        } else {
            echo "Error uploading image.<br>";
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $description, $price, $imageName);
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
    <link rel="stylesheet" href="style.css">
    <title>Add Product</title>
</head>
<body>
    <h1>Add New Product</h1>
    <form method="POST" action="add_product.php" enctype="multipart/form-data">
     <label for="text">Name:</label><br>
     <input type="text" name="name" required><br><br>
     
     <label for="text">Description</label><br>
     <textarea name="description" required></textarea><br><br>

     <label for="number">Price:</label>
     <input type="number" name="price" step="0.01" required><br><br>

     <label for="image">Image:</label><br>
     <input type="file" name="image" accept="image/*"><br><br>

     <button type="submit">Save</button>
     </form>
</body>
</html>