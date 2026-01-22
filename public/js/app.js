// Bootstrap 5.3.0 Minimal JS
(function(){
    'use strict';
    
    // Simple dropdown toggle
    document.addEventListener('click', function(e) {
        if (e.target.matches('[data-bs-toggle="dropdown"]')) {
            e.preventDefault();
            const dropdown = e.target.nextElementSibling;
            if (dropdown) {
                dropdown.classList.toggle('show');
            }
        }
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.matches('[data-bs-toggle="dropdown"]')) {
            const dropdowns = document.querySelectorAll('.dropdown-menu.show');
            dropdowns.forEach(dropdown => dropdown.classList.remove('show'));
        }
    });
    
    // Simple alert dismiss
    document.addEventListener('click', function(e) {
        if (e.target.matches('[data-bs-dismiss="alert"]')) {
            e.target.closest('.alert').remove();
        }
    });
})();