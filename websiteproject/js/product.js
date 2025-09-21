// Cart functionality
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

function removeFromCart(index) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    location.reload();
}

function updateQuantity(index, newQuantity) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart[index].quantity = parseInt(newQuantity);
    localStorage.setItem('cart', JSON.stringify(cart));
    location.reload();
}

// Product page functionality
function addToCart(productName, price) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let existingItem = cart.find(item => item.name === productName);

    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            name: productName,
            price: price,
            quantity: 1
        });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    showModal();
}

function buyNow(productName, price) {
    // Create a temporary cart with just this item
    const cart = [{
        name: productName,
        price: price,
        quantity: 1
    }];
    
    // Encode for URL
    const encodedCart = encodeURIComponent(JSON.stringify(cart));
    
    // Redirect to checkout
    window.location.href = `http://localhost/websiteproject/checkout.php?cart=${encodedCart}`;
}

function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let totalItems = cart.reduce((total, item) => total + item.quantity, 0);
    document.getElementById('cart-count').textContent = totalItems;
}

function showModal() {
    const modal = document.getElementById('cart-modal');
    modal.style.display = 'block';
    
    setTimeout(() => {
        modal.style.display = 'none';
    }, 2000);
}

function hideModal() {
    document.getElementById('cart-modal').style.display = 'none';
}

    
window.onload = function() {

    if (document.getElementById('product-list')) {
        loadCart();
    }
    
    
    updateCartCount();
};

// Make functions available globally
window.updateQuantity = updateQuantity;
window.removeFromCart = removeFromCart;
window.addToCart = addToCart;
window.buyNow = buyNow;
window.hideModal = hideModal;