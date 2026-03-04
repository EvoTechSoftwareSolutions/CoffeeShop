// navigation.js
document.addEventListener("DOMContentLoaded", function() {
    // Get the menu icon and navbar
    const menuIcon = document.getElementById('menu-icon');
    const navbar = document.querySelector('.navbar');
    
    // Check if elements exist
    if (!menuIcon || !navbar) {
        console.error('Menu icon or navbar not found');
        return;
    }
    
    console.log('Navigation JS loaded'); // For debugging
    
    // Toggle menu function
    function toggleMenu() {
        navbar.classList.toggle('active');
        
        // Toggle icon between bars and times (X)
        if (navbar.classList.contains('active')) {
            menuIcon.classList.remove('fa-bars');
            menuIcon.classList.add('fa-times');
            document.body.style.overflow = 'hidden'; // Prevent scrolling when menu is open
        } else {
            menuIcon.classList.remove('fa-times');
            menuIcon.classList.add('fa-bars');
            document.body.style.overflow = ''; // Restore scrolling
        }
    }
    
    // Add click event to menu icon
    menuIcon.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleMenu();
    });
    
    // Close menu when clicking on a nav link
    const navLinks = document.querySelectorAll('.navbar li a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (navbar.classList.contains('active')) {
                toggleMenu();
            }
        });
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        const isClickInsideNav = navbar.contains(event.target);
        const isClickOnMenuIcon = menuIcon.contains(event.target);
        
        if (!isClickInsideNav && !isClickOnMenuIcon && navbar.classList.contains('active')) {
            toggleMenu();
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && navbar.classList.contains('active')) {
            // If window is resized above mobile breakpoint, close the menu
            navbar.classList.remove('active');
            menuIcon.classList.remove('fa-times');
            menuIcon.classList.add('fa-bars');
            document.body.style.overflow = '';
        }
    });
    
    // Prevent clicks inside navbar from closing it (when clicking on empty space)
    navbar.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});