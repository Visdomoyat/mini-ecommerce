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
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if(in_array($fileType, $allowedTypes)) {
            move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
        } else {
            die('Invalid file type. Only JPG, PNG, and GIF allowed.');
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $name, $description, $price, $imageName);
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

     <label for="image">Image:</label><br>
     <input type="file" name="image" accept="image/*"><br><br>

     <button type="submit">Save</button>
     </form>
</body>
</html>