// script.js
document.addEventListener("DOMContentLoaded", function() {

    // ----- Wishlist Buttons -----
    const wishlistButtons = document.querySelectorAll('.wishlist-btn');
    wishlistButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');

            fetch(url)
                .then(response => response.text())
                .then(data => {
                    // Toggle button text
                    if (this.textContent.includes("Add")) {
                        this.textContent = "❤️ Added";
                        this.style.transition = "0.3s";
                        this.style.transform = "scale(1.2)";
                        setTimeout(() => { this.style.transform = "scale(1)"; }, 300);
                    } else {
                        this.textContent = "🤍 Add to Wishlist";
                    }

                    // Update navbar wishlist count from server
                    fetch('wishlist_count.php')
                        .then(res => res.json())
                        .then(data => {
                            const wishlistLink = document.querySelector('.navbar a[href="wishlist.php"]');
                            if (wishlistLink) {
                                wishlistLink.textContent = `Wishlist (${data.count})`;
                            }
                        });
                })
                .catch(error => {
                    console.error("Error updating wishlist:", error);
                    alert("Unable to update wishlist. Please try again.");
                });
        });
    });

    // ----- Cart Buttons -----
    const cartButtons = document.querySelectorAll('.cart-btn, .btn-add-cart');
    cartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href') || this.closest('form')?.getAttribute('action');
            let formData = null;

            if(this.closest('form')) {
                // Form exists (product.php)
                formData = new FormData(this.closest('form'));
            }

            fetch(url, {
                method: formData ? 'POST' : 'GET',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Update navbar cart count from server
                fetch('cart_count.php') // We'll create this endpoint
                    .then(res => res.json())
                    .then(data => {
                        const cartLink = document.querySelector('.navbar a[href="cart.php"]');
                        if(cartLink) {
                            cartLink.textContent = `Cart (${data.count})`;
                        }
                    });

                // Optional: show confirmation
                alert("Item added to cart!");
            })
            .catch(error => {
                console.error("Error adding to cart:", error);
                alert("Unable to add to cart. Please try again.");
            });
        });
    });

    // ----- Optional: Alert if cart is empty -----
    const cartLink = document.querySelector('.navbar a[href="cart.php"]');
    if(cartLink) {
        cartLink.addEventListener('click', function(e) {
            fetch('cart_count.php')
                .then(response => response.json())
                .then(data => {
                    if(data.count === 0) {
                        e.preventDefault();
                        if(confirm("Your cart is empty! Go shopping?")) {
                            window.location.href = 'browse_products.php';
                        }
                    }
                });
        });
    }

});
