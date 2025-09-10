// This file contains JavaScript functionality for the frontend, such as form validation and dynamic content updates.

document.addEventListener('DOMContentLoaded', function() {
    // Example: Form validation for login and registration
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');

    if (loginForm) {
        loginForm.addEventListener('submit', function(event) {
            const email = loginForm.email.value;
            const password = loginForm.password.value;
            if (!email || !password) {
                event.preventDefault();
                alert('Please fill in all fields.');
            }
        });
    }

    if (registerForm) {
        registerForm.addEventListener('submit', function(event) {
            const username = registerForm.username.value;
            const email = registerForm.email.value;
            const password = registerForm.password.value;
            if (!username || !email || !password) {
                event.preventDefault();
                alert('Please fill in all fields.');
            }
        });
    }

    // Example: Dynamic content updates for the cart
    const cartItems = document.querySelectorAll('.cart-item');
    const totalPriceElement = document.getElementById('total-price');
    let totalPrice = 0;

    cartItems.forEach(item => {
        const price = parseFloat(item.dataset.price);
        const quantity = parseInt(item.querySelector('.quantity').value);
        totalPrice += price * quantity;
    });

    totalPriceElement.textContent = `Total Price: $${totalPrice.toFixed(2)}`;
});