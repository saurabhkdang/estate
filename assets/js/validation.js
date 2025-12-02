/**
 * Client-side Form Validation
 * Property Bazzar Platform
 */

// Password strength indicator
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordStrength = document.getElementById('passwordStrength');
    const registerForm = document.getElementById('registerForm');
    
    // Password strength checker
    if (passwordInput && passwordStrength) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            // Check length
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            
            // Check for lowercase
            if (/[a-z]/.test(password)) strength++;
            
            // Check for uppercase
            if (/[A-Z]/.test(password)) strength++;
            
            // Check for numbers
            if (/[0-9]/.test(password)) strength++;
            
            // Check for special characters
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            // Update strength indicator
            let color = '';
            let width = '0%';
            
            if (strength <= 2) {
                color = 'bg-red-500';
                width = '33%';
            } else if (strength <= 4) {
                color = 'bg-yellow-500';
                width = '66%';
            } else {
                color = 'bg-green-500';
                width = '100%';
            }
            
            passwordStrength.className = `mt-2 h-2 rounded transition-all ${color}`;
            passwordStrength.style.width = width;
        });
    }
    
    // Password confirmation validation
    if (confirmPasswordInput && passwordInput) {
        confirmPasswordInput.addEventListener('input', function() {
            if (this.value !== passwordInput.value) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
        
        passwordInput.addEventListener('input', function() {
            if (confirmPasswordInput.value && confirmPasswordInput.value !== this.value) {
                confirmPasswordInput.setCustomValidity('Passwords do not match');
            } else {
                confirmPasswordInput.setCustomValidity('');
            }
        });
    }
    
    // Email validation
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && !emailRegex.test(email)) {
                this.setCustomValidity('Please enter a valid email address');
            } else {
                this.setCustomValidity('');
            }
        });
    }
    
    // Phone validation
    const contactInput = document.getElementById('contact');
    if (contactInput) {
        contactInput.addEventListener('input', function() {
            // Remove non-numeric characters
            this.value = this.value.replace(/[^\d\s\-+()]/g, '');
        });
        
        contactInput.addEventListener('blur', function() {
            const phone = this.value.replace(/[\s\-+()]/g, '');
            
            if (phone && (phone.length < 10 || phone.length > 15)) {
                this.setCustomValidity('Phone number must be between 10-15 digits');
            } else {
                this.setCustomValidity('');
            }
        });
    }
    
    // Form validation on submit
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = passwordInput ? passwordInput.value : '';
            const confirmPassword = confirmPasswordInput ? confirmPasswordInput.value : '';
            
            // Validate password complexity
            if (password) {
                const hasUpperCase = /[A-Z]/.test(password);
                const hasLowerCase = /[a-z]/.test(password);
                const hasNumber = /[0-9]/.test(password);
                const isLongEnough = password.length >= 8;
                
                if (!hasUpperCase || !hasLowerCase || !hasNumber || !isLongEnough) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters with uppercase, lowercase, and number');
                    passwordInput.focus();
                    return false;
                }
            }
            
            // Validate password match
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match');
                confirmPasswordInput.focus();
                return false;
            }
        });
    }
    
    // Login form validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            
            if (email && !email.value.trim()) {
                e.preventDefault();
                alert('Please enter your email');
                email.focus();
                return false;
            }
            
            if (password && !password.value) {
                e.preventDefault();
                alert('Please enter your password');
                password.focus();
                return false;
            }
        });
    }
    
    // Property form validation
    const propertyForm = document.getElementById('propertyForm');
    if (propertyForm) {
        propertyForm.addEventListener('submit', function(e) {
            const price = document.getElementById('price');
            
            if (price && price.value) {
                const priceValue = parseFloat(price.value);
                if (isNaN(priceValue) || priceValue <= 0) {
                    e.preventDefault();
                    alert('Please enter a valid price greater than 0');
                    price.focus();
                    return false;
                }
            }
        });
    }
    
    // File upload preview
    const imageInput = document.getElementById('images');
    const imagePreview = document.getElementById('imagePreview');
    
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function() {
            imagePreview.innerHTML = '';
            const files = this.files;
            
            if (files.length > 0) {
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    
                    // Validate file type
                    if (!file.type.match('image.*')) {
                        alert('Please select only image files');
                        this.value = '';
                        return;
                    }
                    
                    // Validate file size (5MB)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('File size must be less than 5MB');
                        this.value = '';
                        return;
                    }
                    
                    // Create preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-24 h-24 object-cover rounded';
                        imagePreview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            }
        });
    }
    
    // Price formatting
    const priceInputs = document.querySelectorAll('input[type="number"][name="price"], input[type="number"][name="amount"]');
    priceInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            // Remove negative values
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });
    
    // Character counter for textareas
    const textareas = document.querySelectorAll('textarea[maxlength]');
    textareas.forEach(function(textarea) {
        const maxLength = textarea.getAttribute('maxlength');
        const counter = document.createElement('div');
        counter.className = 'text-sm text-gray-500 mt-1 text-right';
        counter.textContent = `0 / ${maxLength}`;
        textarea.parentNode.appendChild(counter);
        
        textarea.addEventListener('input', function() {
            const currentLength = this.value.length;
            counter.textContent = `${currentLength} / ${maxLength}`;
            
            if (currentLength >= maxLength * 0.9) {
                counter.className = 'text-sm text-red-500 mt-1 text-right';
            } else {
                counter.className = 'text-sm text-gray-500 mt-1 text-right';
            }
        });
    });
});

