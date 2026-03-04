<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="../_Component/navigation.css">
    <link rel="stylesheet" href="../_Component/common.css">
    <link rel="stylesheet" href="../_Component/footer.css">
    <link rel="stylesheet" href="../_Component/responsive-base.css">
    <link rel="stylesheet" href="about.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
     <?php include '../_Component/navigation.html'; ?>

    <section>
        <div class="about-hero">
            <h1>Our Story</h1>
            <p>From a small coffee cart to a beloved community hub, this is how Bean & Brew came to be. </p>
        </div>
     </section>

     <section class="about">
    <div class="about-container">

        <div class="about-text">
            <h2>It Started with a Bean</h2>

            <p>
                Founded in 2015 by two college friends, Bean & Brew was born
                out of a simple obsession: finding the perfect cup of coffee.
                Disappointed by the burnt, overly bitter coffee available at big
                chains, we set out to create something different.
            </p>

            <p>
                We spent a year traveling to coffee farms in South America and
                Africa, learning about cultivation, processing, and roasting.
                We brought that knowledge back home and started roasting small
                batches in a garage.
            </p>

            <p>
                Today, we're proud to serve our community with the same
                passion and curiosity that started it all.
            </p>
        </div>

        <div class="about-image">
            <img src="../_resource/About/About.png" alt="Coffee Image">
        </div>

    </div>
</section>

   

<section class="value-section">

    <div class="section-title">
        <h1>Our Values</h1>
        <p>We believe that business can be a force for good. Here's what guides us every day.</p>
    </div>

    <div class="value-container">

        <!-- Card 1 -->
        <div class="value-card">
            
            <div class="card-content">
                <div class="num"><h2>1</h2></div>
                <div class="title">
                    <h3>Quality First</h3>
                </div>
                <p>We never compromise on quality. From the water filtration to the milk temperature, every detail matters.</p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="value-card">
            
            <div class="card-content">
                <div class="num"><h2>2</h2></div>
                <div class="title">
                    <h3>Sustainability</h3>
                </div>
                <p>We use compostable cups, source locally whenever possible, and partner with farms that practice sustainable agriculture.</p>
            </div>
        </div>



        <!-- Card 3 -->
        <div class="value-card">
            
            <div class="card-content">
                <div class="num"><h2>3</h2></div>
                <div class="title">
                    <h3>Community</h3>
                </div>
                <p>We are more than a shop; we are a gathering place. We support local artists, host events, and give back.</p>
            </div>
        </div>
    </div>
</section>
<script src="../_Component/navigation.js"></script>
<?php include '../_Component/footer.html'; ?>
    
</body>
</html>