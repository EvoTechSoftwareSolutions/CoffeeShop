<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bean & Brew Menu</title>
    <link rel="stylesheet" href="../_Component/navigation.css">
    <link rel="stylesheet" href="../_Component/common.css">
    <link rel="stylesheet" href="../_Component/footer.css">
    <link rel="stylesheet" href="../_Component/responsive-base.css">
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
        <h3>Espresso <span class="price">$3.00</span></h3>
        <p class>Double shot of our signature house blend.</p>
        
    </div>

    <div class="product" data-category="hot">
        <h3>Cappuccino<span class="price">$4.50</span></h3>
        <p class="product-description">Espresso, steamed milk, and thick foam.</p>
    </div>

    <div class="product" data-category="hot">
        <h3>Mocha<span class="price">$5.25</span></h3>
        <p class="product-description">Espresso, chocolate sauce, and steamed milk.</p>
    </div>

    <div class="product" data-category="hot">
        <h3>Americano<span class="price">$3.50</span></h3>
        <p class="product-description">Espresso with hot water.</p>
    </div>

    <div class="product" data-category="hot">
        <h3>Latte<span class="price">$4.75</span></h3>
        <p class="product-description">Espresso with steamed milk and a light layer of foam.</p>
    </div>

    <div class="product" data-category="hot">
        <h3>Flat White<span class="price">$4.50</span></h3>
        <p class="product-description">Espresso with microfoam.</p>
    </div>

    

    <!-- Cold Coffee -->
    <div class="product" data-category="cold">
        <h3>Iced Latte<span class="price">$5.00</span></h3>
        <p class="product-description">Espresso and milk poured over ice.</p>
    </div>

    <div class="product" data-category="cold">
        <h3>Cold Brew<span class="price">$4.75</span></h3>
        <p class="product-description">Steeped for 18 hours for a smooth flavor.</p>
    </div>

    <div class="product" data-category="cold">
        <h3>Iced Americano<span class="price">$3.75</span></h3>
        <p class="product-description">Espresso and water over ice.</p>
    </div>

    <div class="product" data-category="cold">
        <h3>Frappuccino<span class="price">$5.50</span></h3>
        <p class="product-description">Blended ice coffee with whipped cream.</p>
    </div>

    <!-- Tea -->
    <div class="product" data-category="tea">
        <h3>Matcha Latte<span class="price">$5.25</span></h3>
        <p class="product-description">Premium Japanese matcha with steamed milk.</p>
    </div>

    <div class="product" data-category="tea">
        <h3>Green Tea<span class="price">$5.00</span></h3>
        <p class="product-description">Spiced chai tea concentrate with milk.</p>
    </div>

    <div class="product" data-category="tea">
        <h3>Earl Grey<span class="price">$3.50</span></h3>
        <p class="product-description">Black tea with bergamot oil.</p>
    </div>

    <div class="product" data-category="tea">
        <h3>Hot Chocolate<span class="price">$4.00</span></h3>
        <p class="product-description">Rich chocolate with steamed milk and whipped cream.</p>
    </div>

    <!-- Snacks -->
    <div class="product" data-category="snacks">
        <h3>Croissant<span class="price">$3.75</span></h3>
        <p class="product-description">Buttery, flaky, and freshly baked.</p>
    </div>

    <div class="product" data-category="snacks">
        <h3>Avocado Toast<span class="price">$8.95</span></h3>
        <p class="product-description">Sourdough, avocado, chili flakes, lemon.</p>
    </div>

    <div class="product" data-category="snacks">
        <h3>Bagel & Cream Cheese<span class="price">$4.50</span></h3>
        <p class="product-description">Toasted bagel with plain or chive cream cheese.</p>
    </div>

    <div class="product" data-category="snacks">
        <h3>Blueberry Muffin<span class="price">$3.50</span></h3>
        <p class="product-description">Moist muffin bursting with fresh blueberries.</p>
    </div>

</div>

<div class="info">
    <div class="info-box">
        <div class="info-content">
            <p class="description"><b>Note:</b> Oat, Almond, and Soy milk alternatives available for +$0.75. Gluten-free pastries available upon request. Please inform our staff of any allergies.</p>
        </div>
    </div>
 </div>   
</section>
    
    <script src="menu.js"></script>
    <script src="../_Component/navigation.js"></script>
    <?php include '../_Component/footer.html'; ?>
    
</body>

</html>