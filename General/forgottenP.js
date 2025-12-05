document.getElementById('forgotPasswordForm').addEventListener('submit', function (e) {
    e.preventDefault();
    
    const emailInput = document.getElementById('email').value;
    
    if (emailInput) {
        // Simulate sending an email to the server
        document.querySelector('.message').style.display = 'block';
        
        // Reset the form
        this.reset();
    }
});
