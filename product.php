<?php include 'includes/db.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    http_response_code(404);
    echo "<h1>Product not found</h1>";
    exit;
}

$stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    http_response_code(404);
    echo "<h1>Product not found</h1>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?> - Mini Ecomerce</title>
</head>
<body>
    <h2><?=htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8')?></h2>
    <p><?=nl2br(htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8')) ?></p>
    <p>Price: $<?=htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8') ?></p>

    <form method="POST" action="cart.php">
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
        <input type="number" name="quantity" value="0" min="0">
        <button type="submit">Add to cart</button>

    </form>
</body>
</html>