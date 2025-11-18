<?php 
session_start();
include 'includes/db.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['remove_id'])) {
    $removeId = (int)$_POST['remove_id'];

    foreach ($cart as $key => $item) {
        if($item['id'] === $removeId) {
            unset($cart[$key]);
            break;
        }
    }

    $_SESSION['cart'] = array_values($cart);

    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Your Cart</title>
</head>
<body>
    <h1>Your Shopping Cart</h1>

    <?php if (empty($cart)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach ($cart as $item): ?>
                <?php $subtotal = $item['price'] * $item['quantity']; ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= htmlspecialchars($item['price']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($subtotal, 2) ?></td>
                    <td>
                        <form method="POST" style="display:inline;" >
                            <input type = "hidden" name="remove_id" value="<?= (int)$item['id'] ?>" >
                            <button type="submit" style= "background:red; color:white; border:none; padding:5px 10px; cursor:pointer;">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php $total += $subtotal; ?>
            <?php endforeach; ?>            
        </table>
        <h3>Total: $<?= number_format($total, 2) ?></h3>
        <a href="index.php">Continue Shopping</a>
    <?php endif;?>
</body>
</html>
