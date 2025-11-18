<?php 
include "../includes/db.php";

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "<h3>Invalid product ID.</h3>";
    exit;
}

$getImage = $conn->prepare("SELECT image FROM products WHERE id = ?");
$getImage->bind_param("i", $id);
$getImage->execute();
$getImage->bind_result($image);
$getImage->fetch();
$getImage->close();

$stmt = $conn->prepare("DELETE FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header('Location: index.php');
exit;
?>