/**
 * Alert Component
 * Reusable alert system for displaying messages
 */

export class Alert {
    /**
     * Show an alert message
     * @param {string} message - Alert message
     * @param {string} type - Alert type (success, error, warning, info)
     * @param {number} duration - Duration in milliseconds (0 = no auto-dismiss)
     * @returns {HTMLElement} Alert element
     */
    static show(message, type = 'info', duration = 5000) {
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible`;
        alert.innerHTML = `
            <span>${message}</span>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        `;
        
        const container = this.getContainer();
        container.appendChild(alert);
        
        // Auto-dismiss after duration
        if (duration > 0) {
            setTimeout(() => {
                alert.style.animation = 'slideOutRight 0.3s ease-out';
                setTimeout(() => alert.remove(), 300);
            }, duration);
        }
        
        return alert;
    }

    /**
     * Show success alert
     * @param {string} message - Alert message
     * @param {number} duration - Duration in milliseconds
     * @returns {HTMLElement} Alert element
     */
    static success(message, duration = 5000) {
        return this.show(message, 'success', duration);
    }

    /**
     * Show error alert
     * @param {string} message - Alert message
     * @param {number} duration - Duration in milliseconds
     * @returns {HTMLElement} Alert element
     */
    static error(message, duration = 5000) {
        return this.show(message, 'error', duration);
    }

    /**
     * Show warning alert
     * @param {string} message - Alert message
     * @param {number} duration - Duration in milliseconds
     * @returns {HTMLElement} Alert element
     */
    static warning(message, duration = 5000) {
        return this.show(message, 'warning', duration);
    }

    /**
     * Show info alert
     * @param {string} message - Alert message
     * @param {number} duration - Duration in milliseconds
     * @returns {HTMLElement} Alert element
     */
    static info(message, duration = 5000) {
        return this.show(message, 'info', duration);
    }

    /**
     * Get or create alert container
     * @returns {HTMLElement} Alert container
     */
    static getContainer() {
        let container = document.getElementById('alert-container');
        
        if (!container) {
            container = document.createElement('div');
            container.id = 'alert-container';
            container.className = 'alert-container';
            document.body.appendChild(container);
        }
        
        return container;
    }

    /**
     * Clear all alerts
     */
    static clearAll() {
        const container = document.getElementById('alert-container');
        if (container) {
            container.innerHTML = '';
        }
    }
}

// Add slideOutRight animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

