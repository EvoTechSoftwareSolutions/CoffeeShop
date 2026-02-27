<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bean & Brew Menu</title>
    <link rel="stylesheet" href="../_Component/navigation.css">
    <link rel="stylesheet" href="../_Component/common.css">
    <link rel="stylesheet" href="../_Component/footer.css">
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
    <?php include '../_Component/navigation.html'; ?>

    <section>
        <div class="menu-container">
            <h1>Our Menu</h1>
            <p>Discover our carefully crafted selection of coffee and treats, designed to delight your senses and satisfy your cravings.</p>
        </div>
    </section>
    <section class="menu-section">
    <div class="menu-categories">
    <button class="category active" data-category="hot">Hot Coffee</button>
    <button class="category" data-category="cold">Cold Coffee</button>
    <button class="category" data-category="tea">Tea & Others</button>
    <button class="category" data-category="snacks">Snacks & Pastries</button>
</div>


<div class="products">

    <!-- Hot Coffee -->
    <div class="product" data-category="hot">
        <h3>Espresso</h3>
        <p>$3.00</p>
    </div>

    <div class="product" data-category="hot">
        <h3>Cappuccino</h3>
        <p>$4.50</p>
    </div>

    <!-- Cold Coffee -->
    <div class="product" data-category="cold">
        <h3>Iced Latte</h3>
        <p>$5.00</p>
    </div>

    <!-- Tea -->
    <div class="product" data-category="tea">
        <h3>Green Tea</h3>
        <p>$2.50</p>
    </div>

    <!-- Snacks -->
    <div class="product" data-category="snacks">
        <h3>Chocolate Muffin</h3>
        <p>$3.50</p>
    </div>

</div>
</section>
    
    <script src="menu.js"></script>
    <?php include '../_Component/footer.html'; ?>
    
</body>

</html>