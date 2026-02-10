// Client-Side Form Validation for Nepal Freight Brokerage
// Validates forms before submission to ensure data quality

// Validate Post Load Form
function validatePostLoadForm() {
    let isValid = true;
    
    // Get form elements
    const loadType = document.getElementById('load_type');
    const material = document.getElementById('material');
    const origin = document.getElementById('origin');
    const destination = document.getElementById('destination');
    const weight = document.getElementById('weight');
    const budget = document.getElementById('budget');
    const pickupDate = document.getElementById('pickup_date');
    
    // Clear previous errors
    clearErrors();
    
    // Validate Load Type
    if (!loadType.value.trim()) {
        showError(loadType, 'Please select a load type');
        isValid = false;
    }
    
    // Validate Material
    if (!material.value.trim()) {
        showError(material, 'Please enter the material/cargo type');
        isValid = false;
    } else if (material.value.trim().length < 3) {
        showError(material, 'Material name must be at least 3 characters');
        isValid = false;
    }
    
    // Validate Origin
    if (!origin.value.trim()) {
        showError(origin, 'Please select origin city');
        isValid = false;
    }
    
    // Validate Destination
    if (!destination.value.trim()) {
        showError(destination, 'Please select destination city');
        isValid = false;
    }
    
    // Check if origin and destination are the same
    if (origin.value && destination.value && origin.value === destination.value) {
        showError(destination, 'Origin and destination cannot be the same');
        isValid = false;
    }
    
    // Validate Weight (must be a positive number)
    if (!weight.value.trim()) {
        showError(weight, 'Please enter the weight');
        isValid = false;
    } else if (isNaN(weight.value) || parseFloat(weight.value) <= 0) {
        showError(weight, 'Weight must be a positive number');
        isValid = false;
    } else if (parseFloat(weight.value) > 50000) {
        showError(weight, 'Weight cannot exceed 50,000 kg');
        isValid = false;
    }
    
    // Validate Budget (must be a positive integer)
    if (!budget.value.trim()) {
        showError(budget, 'Please enter your budget');
        isValid = false;
    } else if (isNaN(budget.value) || parseFloat(budget.value) <= 0) {
        showError(budget, 'Budget must be a positive number');
        isValid = false;
    } else if (!Number.isInteger(parseFloat(budget.value))) {
        showError(budget, 'Budget must be a whole number (integer)');
        isValid = false;
    } else if (parseFloat(budget.value) < 1000) {
        showError(budget, 'Budget must be at least NPR 1,000');
        isValid = false;
    }
    
    // Validate Pickup Date
    if (!pickupDate.value) {
        showError(pickupDate, 'Please select a pickup date');
        isValid = false;
    } else {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const selectedDate = new Date(pickupDate.value);
        
        if (selectedDate < today) {
            showError(pickupDate, 'Pickup date cannot be in the past');
            isValid = false;
        }
    }
    
    return isValid;
}

// Validate Place Bid Form
function validatePlaceBidForm() {
    let isValid = true;
    
    const bidAmount = document.getElementById('bid_amount');
    const deliveryTime = document.getElementById('delivery_time');
    
    clearErrors();
    
    // Validate Bid Amount
    if (!bidAmount.value.trim()) {
        showError(bidAmount, 'Please enter your bid amount');
        isValid = false;
    } else if (isNaN(bidAmount.value) || parseFloat(bidAmount.value) <= 0) {
        showError(bidAmount, 'Bid amount must be a positive number');
        isValid = false;
    } else if (!Number.isInteger(parseFloat(bidAmount.value))) {
        showError(bidAmount, 'Bid amount must be a whole number');
        isValid = false;
    }
    
    // Validate Delivery Time
    if (!deliveryTime.value.trim()) {
        showError(deliveryTime, 'Please enter estimated delivery time');
        isValid = false;
    } else if (isNaN(deliveryTime.value) || parseInt(deliveryTime.value) <= 0) {
        showError(deliveryTime, 'Delivery time must be a positive number');
        isValid = false;
    } else if (!Number.isInteger(parseFloat(deliveryTime.value))) {
        showError(deliveryTime, 'Delivery time must be a whole number (hours)');
        isValid = false;
    }
    
    return isValid;
}

// Validate Registration Form
function validateRegistrationForm() {
    let isValid = true;
    
    const fullName = document.getElementById('full_name');
    const email = document.getElementById('email');
    const phone = document.getElementById('phone');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const role = document.getElementById('role');
    
    clearErrors();
    
    // Validate Full Name
    if (!fullName.value.trim()) {
        showError(fullName, 'Please enter your full name');
        isValid = false;
    } else if (fullName.value.trim().length < 3) {
        showError(fullName, 'Name must be at least 3 characters');
        isValid = false;
    }
    
    // Validate Email
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email.value.trim()) {
        showError(email, 'Please enter your email');
        isValid = false;
    } else if (!emailPattern.test(email.value)) {
        showError(email, 'Please enter a valid email address');
        isValid = false;
    }
    
    // Validate Phone (must be 10 digits for Nepal)
    const phonePattern = /^[0-9]{10}$/;
    if (!phone.value.trim()) {
        showError(phone, 'Please enter your phone number');
        isValid = false;
    } else if (!phonePattern.test(phone.value)) {
        showError(phone, 'Phone number must be exactly 10 digits');
        isValid = false;
    } else if (!phone.value.startsWith('98') && !phone.value.startsWith('97')) {
        showError(phone, 'Phone number must start with 98 or 97');
        isValid = false;
    }
    
    // Validate Password
    if (!password.value) {
        showError(password, 'Please enter a password');
        isValid = false;
    } else if (password.value.length < 6) {
        showError(password, 'Password must be at least 6 characters');
        isValid = false;
    }
    
    // Validate Confirm Password
    if (!confirmPassword.value) {
        showError(confirmPassword, 'Please confirm your password');
        isValid = false;
    } else if (password.value !== confirmPassword.value) {
        showError(confirmPassword, 'Passwords do not match');
        isValid = false;
    }
    
    // Validate Role
    if (!role.value) {
        showError(role, 'Please select a role');
        isValid = false;
    }
    
    return isValid;
}

// Validate Login Form
function validateLoginForm() {
    let isValid = true;
    
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    
    clearErrors();
    
    // Validate Email
    if (!email.value.trim()) {
        showError(email, 'Please enter your email');
        isValid = false;
    }
    
    // Validate Password
    if (!password.value) {
        showError(password, 'Please enter your password');
        isValid = false;
    }
    
    return isValid;
}

// Show error message
function showError(element, message) {
    element.classList.add('error');
    
    // Check if error message already exists
    let errorDiv = element.nextElementSibling;
    if (!errorDiv || !errorDiv.classList.contains('form-error')) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'form-error';
        element.parentNode.insertBefore(errorDiv, element.nextSibling);
    }
    
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}

// Clear all error messages
function clearErrors() {
    const errorInputs = document.querySelectorAll('.form-input.error, .form-select.error');
    errorInputs.forEach(input => {
        input.classList.remove('error');
    });
    
    const errorMessages = document.querySelectorAll('.form-error');
    errorMessages.forEach(msg => {
        msg.style.display = 'none';
    });
}

// Real-time validation on input
function setupRealtimeValidation() {
    const inputs = document.querySelectorAll('.form-input, .form-select');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            // Clear error when user starts typing
            this.classList.remove('error');
            const errorMsg = this.nextElementSibling;
            if (errorMsg && errorMsg.classList.contains('form-error')) {
                errorMsg.style.display = 'none';
            }
        });
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    setupRealtimeValidation();
    
    // Mobile menu toggle
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    }
});

// Format currency (Nepali Rupees)
function formatCurrency(amount) {
    return 'NPR ' + parseFloat(amount).toLocaleString('en-NP');
}

// Calculate route from origin and destination
function updateRoute() {
    const origin = document.getElementById('origin');
    const destination = document.getElementById('destination');
    const route = document.getElementById('route');
    
    if (origin && destination && route) {
        if (origin.value && destination.value) {
            route.value = origin.value + ' to ' + destination.value;
        }
    }
}
