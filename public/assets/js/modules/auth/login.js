/**
 * Login Module
 * Handles login form submission and validation
 */

import { api } from '../../core/api.js';
import { Alert } from '../../components/Alert.js';

class LoginForm {
    constructor() {
        this.form = document.getElementById('loginForm');
        this.submitBtn = document.getElementById('submitBtn');
        this.loading = document.getElementById('loading');
        
        this.init();
    }

    /**
     * Initialize login form
     */
    init() {
        if (!this.form) {
            console.warn('Login form not found');
            return;
        }
        
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
    }

    /**
     * Handle form submission
     * @param {Event} e - Submit event
     */
    async handleSubmit(e) {
        e.preventDefault();
        
        // Clear previous errors
        this.clearErrors();
        
        // Get form data
        const formData = new FormData(this.form);
        const data = {
            email: formData.get('email'),
            password: formData.get('password')
        };

        // Set loading state
        this.setLoading(true);

        try {
            const result = await api.post('/login', data);
            
            if (result.ok) {
                Alert.success(result.message || 'Inicio de sesión exitoso');
                
                // Redirect after short delay
                setTimeout(() => {
                    window.location.href = result.redirect || '/';
                }, 500);
            }
        } catch (error) {
            // Handle validation errors
            if (error.errors) {
                this.showErrors(error.errors);
            } else {
                Alert.error(error.message || 'Error al iniciar sesión');
            }
        } finally {
            this.setLoading(false);
        }
    }

    /**
     * Set loading state
     * @param {boolean} isLoading - Loading state
     */
    setLoading(isLoading) {
        if (this.submitBtn) {
            this.submitBtn.disabled = isLoading;
            
            if (isLoading) {
                this.submitBtn.classList.add('is-loading');
            } else {
                this.submitBtn.classList.remove('is-loading');
            }
        }
        
        if (this.loading) {
            this.loading.style.display = isLoading ? 'block' : 'none';
        }
    }

    /**
     * Clear all error messages
     */
    clearErrors() {
        // Remove error class from form groups
        document.querySelectorAll('.form-group').forEach(group => {
            group.classList.remove('error');
        });
        
        // Clear error messages
        document.querySelectorAll('.error-message').forEach(msg => {
            msg.textContent = '';
        });
        
        // Remove dynamic alerts
        document.querySelectorAll('.alert').forEach(alert => {
            alert.remove();
        });
    }

    /**
     * Show validation errors
     * @param {object} errors - Validation errors
     */
    showErrors(errors) {
        for (const [field, message] of Object.entries(errors)) {
            const group = document.getElementById(field + 'Group');
            const errorMsg = document.getElementById(field + 'Error');
            
            if (group && errorMsg) {
                group.classList.add('error');
                errorMsg.textContent = message;
            }
        }
    }
}

// Initialize login form
new LoginForm();

