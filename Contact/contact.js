// contact.js
function validateForm() {
    let isValid = true;
    
    // Get form values
    let name = document.getElementById('name').value.trim();
    let email = document.getElementById('email').value.trim();
    let message = document.getElementById('message').value.trim();
    
    // Clear previous errors
    document.getElementById('nameError').innerHTML = '';
    document.getElementById('emailError').innerHTML = '';
    document.getElementById('messageError').innerHTML = '';
    
    // Validate Name
    if (name === '') {
        document.getElementById('nameError').innerHTML = 'Name is required';
        isValid = false;
    } else if (name.length < 2) {
        document.getElementById('nameError').innerHTML = 'Name must be at least 2 characters';
        isValid = false;
    }
    
    // Validate Email
    if (email === '') {
        document.getElementById('emailError').innerHTML = 'Email is required';
        isValid = false;
    } else if (!isValidEmail(email)) {
        document.getElementById('emailError').innerHTML = 'Please enter a valid email';
        isValid = false;
    }
    
    // Validate Message
    if (message === '') {
        document.getElementById('messageError').innerHTML = 'Message is required';
        isValid = false;
    } else if (message.length < 10) {
        document.getElementById('messageError').innerHTML = 'Message must be at least 10 characters';
        isValid = false;
    }
    
    return isValid;
}

function isValidEmail(email) {
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailPattern.test(email);
}