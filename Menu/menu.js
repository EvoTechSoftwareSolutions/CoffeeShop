
const buttons = document.querySelectorAll(".category");
const products = document.querySelectorAll(".product");

buttons.forEach(button => {
    button.addEventListener("click", () => {

        // Remove active class
        document.querySelector(".active").classList.remove("active");
        button.classList.add("active");

        const category = button.getAttribute("data-category");

        products.forEach(product => {
            if (product.getAttribute("data-category") === category) {
                product.style.display = "block";
            } else {
                product.style.display = "none";
            }
        });

    });
});
