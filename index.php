<?php include 'includes/db.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>MyPasteryBox</title>
</head>

<body>
    <header class="header">
        <nav class="navbar">
            <div class="logo">MyPasteryBox</div>
            <div class="navlinks">
                <a href="index.php">Home</a>
                <a href="authentication/signup">signup</a>
                <a href="authentication/login">login</a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->

    <section class="hero">
        <h1>Welcome to your pastry store</h1>
        <p>Discover Tasty pastries at affordable prices. Quick, Easy, and Fast!</p>
        <a href="index.php" class="btn">Shop Now</a>
    </section>

    <!-- Product List -->
    <h2 class="section-title" id="products">Our products</h2>

    <div class="products">

        <?php
        $result = mysqli_query($conn, 'SELECT * FROM products');
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="product-card">
                <div class="card-inner">
                    <!-- FRONT -->
                    <div class="card-front">
                        <img src="assets/images/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">

                        <h3><?= $row['name'] ?></h3>

                        <p class="price">$<?= $row['price'] ?></p>
                        <button class="btn flip-btn"> View Details</button>
                    </div>
                    <!-- BACK -->
                    <div class="card-back">
                        <h3><?= $row['name'] ?></h3>
                      

                        <p class="desc">
                            <?= $row['description'] ?>
                        </p>

                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?= (int) $row['id'] ?>">

                            <input type="number" name="quantity" value="0" min="0">

                            <button class="btn add-cart-btn" type="submit">Add to cart</button>

                            <button class="btn flip-btn back-btn" type="button">Back</button>

                        </form>
                    </div>

                </div>
            </div>
        <?php } ?>

    </div>
</body>
<script>
    document.querySelectorAll(".flip-btn").forEach(btn => {
        btn.addEventListener("click", function () {
            const card = this.closest(".product-card");
            card.classList.toggle("flip");
        });
    });
</script>

</html>