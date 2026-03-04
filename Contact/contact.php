<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Bean & Brew</title>
    <link rel="stylesheet" href="../_Component/common.css">
    <link rel="stylesheet" href="../_Component/navigation.css">
    <link rel="stylesheet" href="../_Component/footer.css">
    <link rel="stylesheet" href="../_Component/responsive-base.css">
    <link rel="stylesheet" href="contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../_Component/navigation.html'; ?>

    <!-- Show success message if form submitted -->
    <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div style="background: #4CAF50; color: white; text-align: center; padding: 15px; margin-top: 20px;">
            Thank you! Your message has been sent successfully.
        </div>
    <?php endif; ?>

    <section>
        <div class="contact-hero">
            <h1>Get in Touch</h1>
            <p>We'd love to hear from you. Questions, feedback, or just to say hello.</p>
        </div>
    </section>

    <section class="contact-section">
    <div class="contact-container">

        <!-- LEFT SIDE -->
        <div class="contact-info">
            <h2>Contact Information</h2>

            <div class="info-box">
                <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
                <div>
                    <h4>Visit Us</h4>
                    <p>123 Coffee Lane<br>Brew City, BC 90210</p>
                </div>
            </div>

            <div class="info-box">
                <div class="icon"><i class="fa-solid fa-phone"></i></div>
                <div>
                    <h4>Call Us</h4>
                    <p>(555) 123-4567</p>
                </div>
            </div>

            <div class="info-box">
                <div class="icon"><i class="fa-solid fa-envelope"></i></div>
                <div>
                    <h4>Email Us</h4>
                    <p>hello@beanandbrew.com</p>
                </div>
            </div>

            <div class="info-box">
                <div class="icon"><i class="fa-solid fa-clock"></i></div>
                <div>
                    <h4>Opening Hours</h4>
                    <p>
                        Mon - Fri: 7am - 8pm<br>
                        Saturday: 8am - 9pm<br>
                        Sunday: 8am - 6pm
                    </p>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE FORM -->
        <div class="contact-form">
            <h2>Send a Message</h2>

            <form id="contactForm" action="send_email.php" method="POST" onsubmit="return validateForm()">
                <label>Name </label>
                <input type="text" name="name" id="name" placeholder="Your Name">
                <small class="error" id="nameError"></small>

                <label>Email </label>
                <input type="email" name="email" id="email" placeholder="your@email.com">
                <small class="error" id="emailError"></small>

                <label>Message </label>
                <textarea name="message" id="message" placeholder="How can we help you?"></textarea>
                <small class="error" id="messageError"></small>

                <button type="submit">Send Message</button>
            </form>
            <div id="formMessage" class="form-message"></div>
        </div>

    </div>
</section>
    <script src="../_Component/navigation.js"></script>
    <script src="contact.js"></script>
    <?php include '../_Component/footer.html'; ?>
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

    
<script>
(function(){
    emailjs.init("jRpr4VVc-GA7LLA3Z");
})();

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("contactForm");
    const messageBox = document.getElementById("formMessage");

    form.addEventListener("submit", function(e) {
        e.preventDefault();

        messageBox.style.display = "none";

        emailjs.sendForm("service_s32i6fn", "template_ndmi7q4", form)
        .then(function() {

            return emailjs.sendForm("service_s32i6fn", "template_alznjaq", form);

        })
        .then(function() {

            messageBox.style.display = "block";
            messageBox.className = "form-message success";
            messageBox.innerText = "Message sent successfully!";
            form.reset();

        })
        .catch(function(error) {

            messageBox.style.display = "block";
            messageBox.className = "form-message error";
            messageBox.innerText = " Failed to send message. Please try again.";

            console.log(error);
        });

    });

});
</script>
</body>
</html>