// public/js/script.js

document.addEventListener('DOMContentLoaded', function() {
    console.log('Davon Pharmacy website loaded!');

    // Example: Simple "Add to Cart" alert (before full functionality)
    const addToCartButtons = document.querySelectorAll('.product-card .btn');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            // Prevent default form submission if it's a form button
            // event.preventDefault();
            // In your case, these buttons will likely link to login if not logged in,
            // or trigger an AJAX call to add to cart if logged in.
            // For now, let's assume they might be simple links or prompt login.
            console.log('Add to cart button clicked!');
        });
    });

    // Simple dropdown toggle for navigation (if not using CSS :hover only)
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(dropdown => {
        const dropbtn = dropdown.querySelector('.dropbtn');
        dropbtn.addEventListener('click', function() {
            dropdown.querySelector('.dropdown-content').classList.toggle('show');
        });
    });

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
        if (!event.target.matches('.dropbtn')) {
            const dropdowns = document.querySelectorAll('.dropdown-content');
            dropdowns.forEach(openDropdown => {
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            });
        }
    }
});