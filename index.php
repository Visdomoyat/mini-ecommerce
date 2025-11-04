<?php include 'includes/db.php'?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Ecommerce</title>
</head>
<body>
    <h1>Our products</h1>
    <div class="products">
        <?php $result = mysqli_query($conn, 'SELECT * FROM products');
        while ($row = mysqli_fetch_assoc($result)) { 
            ?>
            <div class="product">
            <img src="assets/images/ <?= $row['image'] ?>" width="150">
            <h3><?=$row['name'] ?></h3>
            <p>$<?=$row['price'] ?></p>
            <a href="product.php?id= <?= $row['id'] ?>">View Details</a>
            </div>
        <?php } ?>
        
    </div>
</body>
</html>