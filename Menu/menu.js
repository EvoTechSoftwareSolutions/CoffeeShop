// menu.js - Improved version
document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".category");
    const products = document.querySelectorAll(".product");
    
    console.log('Menu JS loaded'); // For debugging
    console.log('Products found:', products.length); // For debugging

    function filterProducts(category) {
        console.log('Filtering category:', category); // For debugging
        
        products.forEach(product => {
            const productCategory = product.getAttribute("data-category");
            
            if (productCategory === category) {
                product.style.display = "block";
            } else {
                product.style.display = "none";
            }
        });
    }

    // Check if there's an active category from previous session
    const activeButton = document.querySelector(".category.active");
    if (activeButton) {
        const initialCategory = activeButton.getAttribute("data-category");
        filterProducts(initialCategory);
    } else {
        // Default to "hot" on page load
        filterProducts("hot");
        // Set "hot" button as active if none is active
        document.querySelectorAll(".category").forEach(btn => {
            if (btn.getAttribute("data-category") === "hot") {
                btn.classList.add("active");
            }
        });
    }

    buttons.forEach(button => {
        button.addEventListener("click", function () {
            // Remove active class from all buttons
            buttons.forEach(btn => btn.classList.remove("active"));
            
            // Add active class to clicked button
            this.classList.add("active");

            // Get selected category and filter
            const selectedCategory = this.getAttribute("data-category");
            filterProducts(selectedCategory);
        });
    });
});