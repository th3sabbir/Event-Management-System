// JavaScript for Event Management System

// Confirm registration
document.addEventListener('DOMContentLoaded', function() {
    const registerButtons = document.querySelectorAll('form button[type="submit"]');
    registerButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.textContent.includes('Register')) {
                if (!confirm('Are you sure you want to register for this event?')) {
                    e.preventDefault();
                }
            }
        });
    });
});

// Simple form validation
function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    for (let input of inputs) {
        if (!input.value.trim()) {
            alert('Please fill in all required fields.');
            input.focus();
            return false;
        }
    }
    return true;
}

// Attach validation to forms
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
});
