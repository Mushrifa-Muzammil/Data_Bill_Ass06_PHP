// Package details for display
const packageDetails = {
    "Basic": "2 Mbps speed with 50GB monthly data",
    "Web Lite": "10 Mbps speed with 100GB monthly data",
    "Any Blast": "30 Mbps speed with 300GB monthly data",
    "Family Plan": "100 Mbps speed with Unlimited monthly data"
};

// Package monthly rental rates
const packageRates = {
    "Basic": 760,
    "Web Lite": 1520,
    "Any Blast": 2340,
    "Family Plan": 3790
};

// DOM elements
const form = document.getElementById('internetForm');
const packageSelect = document.getElementById('package');
const packageDetailsEl = document.getElementById('packageDetails');

// Update package details when selection changes
packageSelect.addEventListener('change', function() {
    const selectedPackage = this.value;
    packageDetailsEl.textContent = packageDetails[selectedPackage];
});

// Initialize package details on page load
if (packageDetailsEl) {
    packageDetailsEl.textContent = packageDetails[packageSelect.value];
}

// Form validation
function validateForm() {
    let isValid = true;
    
    // Reset error messages
    document.querySelectorAll('.error-message').forEach(el => {
        el.style.display = 'none';
    });
    
    // Validate name
    const name = document.getElementById('name').value.trim();
    if (name === '') {
        document.getElementById('nameError').style.display = 'block';
        isValid = false;
    }
    
    // Validate account number (must be numeric)
    const account = document.getElementById('account').value.trim();
    if (account === '' || isNaN(account) || account.length < 3) {
        document.getElementById('accountError').style.display = 'block';
        isValid = false;
    }
    
    // Validate extra GB (must be a number between 0 and 1000)
    const extraGb = document.getElementById('extra_gb').value;
    if (extraGb === '' || isNaN(extraGb) || extraGb < 0 || extraGb > 1000) {
        document.getElementById('extraGbError').style.display = 'block';
        isValid = false;
    }
    
    return isValid;
}

// Initialize form with default values for testing (optional)
window.onload = function() {
    // You can uncomment these lines for testing
    // document.getElementById('name').value = "John Doe";
    // document.getElementById('account').value = "123456";
    // document.getElementById('extra_gb').value = "12";
};