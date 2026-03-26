document.addEventListener('DOMContentLoaded', () => {
    // Mobile navigation toggle
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if(menuToggle && navLinks) {
        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    // Interactive booking form validation
    const appointmentForm = document.getElementById('appointmentForm');
    if (appointmentForm) {
        appointmentForm.addEventListener('submit', (e) => {
            let isValid = true;
            
            // Validate required inputs
            const requiredFields = appointmentForm.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                const errorEl = field.nextElementSibling;
                if (!field.value.trim()) {
                    field.classList.add('invalid');
                    if(errorEl && errorEl.classList.contains('form-error')) {
                        errorEl.textContent = 'This field is required';
                    }
                    isValid = false;
                } else {
                    field.classList.remove('invalid');
                }
            });

            // Specific Email Validation
            const emailField = document.getElementById('email');
            if (emailField && emailField.value.trim()) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value.trim())) {
                    emailField.classList.add('invalid');
                    const errorEl = emailField.nextElementSibling;
                    if(errorEl && errorEl.classList.contains('form-error')) {
                        errorEl.textContent = 'Please enter a valid email address';
                    }
                    isValid = false;
                }
            }

            // Specific Phone Validation (just ensuring numbers and minimum length)
            const phoneField = document.getElementById('phone');
            if(phoneField && phoneField.value.trim()) {
                const phoneRegex = /^\+?[\d\s-]{10,}$/;
                if(!phoneRegex.test(phoneField.value.trim())) {
                    phoneField.classList.add('invalid');
                    const errorEl = phoneField.nextElementSibling;
                    if(errorEl && errorEl.classList.contains('form-error')) {
                        errorEl.textContent = 'Please enter a valid phone number';
                    }
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault(); // Stop form submission
            }
        });

        // Remove error state on input clearly
        const fields = appointmentForm.querySelectorAll('input, select, textarea');
        fields.forEach(field => {
            field.addEventListener('input', () => {
                field.classList.remove('invalid');
            });
        });
    }
});
