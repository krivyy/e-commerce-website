function loadCart() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let productList = document.getElementById('product-list');
    let totalPrice = 0;

    cart.forEach((item, index) => {
        let productHTML = `
                <div class="product-details">
                    <div class="product-name">${item.name}</div>
                    <div class="product-quantity">
                        <span>Quantity:</span>
                        <input type="number" class="quantity-input" value="${item.quantity}" min="1" data-index="${index}" onchange="updateQuantity(${index}, this.value)">
                    </div>
                    <div class="product-price">$${item.price}</div>
                </div>
                <button class="remove-btn" onclick="removeFromCart(${index})">Remove</button>
            </div>
        `;
        productList.innerHTML += productHTML;
        totalPrice += item.price * item.quantity;
    });

    document.getElementById('total-price').innerText = `$${totalPrice}`;
}

// Function to remove an item from the cart
function removeFromCart(index) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1); // Remove the item at the given index
    localStorage.setItem('cart', JSON.stringify(cart)); // Save updated cart
    location.reload(); // Reload the page to reflect changes
}

// Function to update the quantity of an item
function updateQuantity(index, newQuantity) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart[index].quantity = parseInt(newQuantity);
    localStorage.setItem('cart', JSON.stringify(cart)); // Save updated cart
    location.reload(); // Reload the page to show changes
}

// Load cart items when the page loads
window.onload = loadCart;
window.updateQuantity = updateQuantity;
window.removeFromCart = removeFromCart;