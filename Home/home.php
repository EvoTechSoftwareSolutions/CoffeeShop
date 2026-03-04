<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bean Brew Coffee</title>
    <link rel="stylesheet" href="../_Component/navigation.css">
    <link rel="stylesheet" href="../_Component/common.css">
    <link rel="stylesheet" href="../_Component/footer.css">
    <link rel="stylesheet" href="../_Component/responsive-base.css">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>


<body>
    <?php include '../_Component/navigation.html'; ?>
    
    
    

<section class="hero-section" id="home">
    <div class="hero-overlay">
    <div class="hero-content">
        <h5>Est. 2015</h5>
        <h1>Brewed with Love,<br>Served with Joy</h1>
        <p>Experience the finest ethically sourced beans, roasted locally and </br>
        brewed to perfection in the heart of the city.
    </p>
        <div class="hero-buttons">
            <a href="../Menu/menu.php">View Menu</a>
            <a href="../About/about.php">Our Story</a>
        </div>
    </div>
    <div class="hero-image"></div>
    </div>
        
</section>

<section class="info-section">
    <div class="info-container">

        <div class="info-card">
            <div class="icon">
                <i class="fa-regular fa-clock"></i>
            </div>
            <div class="info-text">
                <h3>Open Daily</h3>
                <p>7am - 8pm Weekdays</p>
            </div>
        </div>

        <div class="info-card">
            <div class="icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <div class="info-text">
                <h3>Easy Location</h3>
                <p>Downtown Brew City</p>
            </div>
        </div>

        <div class="info-card">
            <div class="icon">
                <i class="fa-solid fa-mug-hot"></i>
            </div>
            <div class="info-text">
                <h3>Fresh Roast</h3>
                <p>Roasted Locally</p>
            </div>
        </div>

    </div>
</section>   

<section class="favorites-section">

    <div class="section-title">
        <h2>Customer Favorites</h2>
        <p>Discover the drinks that keep our customers coming back for more.</p>
    </div>

    <div class="favorites-container">

        <!-- Card 1 -->
        <div class="favorite-card">
            <img src="../_resource/Home/Caramel.png" alt="Caramel Macchiato">
            <div class="card-content">
                <div class="card-header">
                    <h3>Caramel Macchiato</h3>
                    <span>$5.50</span>
                </div>
                <p>Rich espresso with vanilla syrup, steamed milk, and caramel drizzle.</p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="favorite-card">
            <img src="../_resource/Home/Artisan Toast 2.png" alt="Artisan Toast">
            <div class="card-content">
                <div class="card-header">
                    <h3>Artisan Toast</h3>
                    <span>$8.95</span>
                </div>
                <p>Sourdough bread topped with fresh avocado, cherry tomatoes, and seeds.</p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="favorite-card">
            <img src="../_resource/Home/Nitro.png" alt="Nitro Cold Brew">
            <div class="card-content">
                <div class="card-header">
                    <h3>Nitro Cold Brew</h3>
                    <span>$4.75</span>
                </div>
                <p>Smooth, creamy cold brew infused with nitrogen for a velvety texture.</p>                
            </div>
        </div>
    </div>

    <div class="view-menu-button">
        <a href="../Menu/menu.php">View Full Menu</a>
    </div>
</section>

<section class="our-story-section">
    <div class="section-img">
        <img src="../_resource/Home/Story.png" alt="Our Story">
    </div>

    <div class="section-content">
        <h2 class="section-title">More Than Just Coffee</h2>
        <p class="section-description">We believe that a coffee shop should be a sanctuary. A place where you can pause, reflect, and connect. Since opening our doors, we've been dedicated to creating a warm, welcoming space for our community.</br>Our beans are ethically sourced from small farms, and every cup is brewed with precision and care by our passionate baristas.</p>
        <div class="our-story-button">
        <a href="../About/about.php">Read Our Story</a>
        </div>
    </div>
</section>
<script src="../_Component/navigation.js"></script>
<?php include '../_Component/footer.html'; ?>
</body>

</html>