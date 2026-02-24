// top girls product
// Load cart from localStorage or create a new empty one
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Function to add item to cart
function addToCart(product) {
    // Check if item already exists
    const existingItem = cart.find(item => item.id === product.id);
    if (existingItem) {
        existingItem.quantity += 1; // Increase quantity if exists
    } else {
        cart.push({ ...product, quantity: 1 });
    }

    // Save cart to localStorage
    localStorage.setItem("cart", JSON.stringify(cart));

    alert(`${product.name} added to cart!`);
}

// Attach event listeners to all Add to Cart buttons
document.querySelectorAll(".add-to-cart").forEach(button => {
    button.addEventListener("click", () => {
        const product = {
            id: button.getAttribute("data-id"),
            name: button.getAttribute("data-name"),
            price: parseFloat(button.getAttribute("data-price"))
        };
        addToCart(product);
    });
});




