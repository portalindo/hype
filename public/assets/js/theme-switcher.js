/**
 * Theme Switcher
 * 
 * This script handles theme switching functionality for the application.
 * It updates CSS variables to change the theme colors dynamically.
 * Version: 1.1.0
 */

// Available themes - must match with the ones defined in base.blade.php
const themes = {
    default: {
        primaryColor: '#212529',
        secondaryColor: '#495057',
        textColor: '#FFFFFF',
        name: 'Default (Dark Gray)'
    },
    dark: {
        primaryColor: '#1e293b',
        secondaryColor: '#334155',
        textColor: '#FFFFFF',
        name: 'Dark'
    },
    blue: {
        primaryColor: '#0D6EFD',
        secondaryColor: '#6C757D',
        textColor: '#FFFFFF',
        name: 'Blue'
    },
    green: {
        primaryColor: '#198754',
        secondaryColor: '#6C757D',
        textColor: '#FFFFFF',
        name: 'Green'
    },
    red: {
        primaryColor: '#DC3545',
        secondaryColor: '#6C757D',
        textColor: '#FFFFFF',
        name: 'Red'
    }
};

/**
 * Apply theme colors to CSS variables
 * @param {string} theme - Theme key from themes object
 */
function applyTheme(theme) {
    if (!themes[theme]) {
        console.error('Theme not found:', theme);
        theme = 'default'; // Fallback to default theme
    }
    
    // Apply CSS variables
    document.documentElement.style.setProperty('--primary-color', themes[theme].primaryColor);
    document.documentElement.style.setProperty('--secondary-color', themes[theme].secondaryColor);
    document.documentElement.style.setProperty('--text-color', themes[theme].textColor);
    
    // Update active state on theme selector buttons
    document.querySelectorAll('.theme-color, .theme-selector').forEach(el => {
        if (el.dataset.theme === theme) {
            el.classList.add('active');
        } else {
            el.classList.remove('active');
        }
    });
    
    // Store theme preference in localStorage
    localStorage.setItem('theme', theme);
    
    // Dispatch theme change event
    document.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: theme } }));
}

/**
 * Initialize theme from localStorage or default
 */
function initTheme() {
    const savedTheme = localStorage.getItem('theme') || 'default';
    applyTheme(savedTheme);
    
    // Update UI to reflect current theme
    updateThemeUI(savedTheme);
}

/**
 * Update UI elements to reflect current theme
 * @param {string} theme - Current theme key
 */
function updateThemeUI(theme) {
    // Add active class to current theme selector
    document.querySelectorAll('.theme-color, .theme-selector').forEach(el => {
        if (el.dataset.theme === theme) {
            el.classList.add('active');
        } else {
            el.classList.remove('active');
        }
    });
}

/**
 * Save theme to server via AJAX
 * @param {string} theme - Theme key to save
 * @param {Function} callback - Optional callback function
 */
function saveThemeToServer(theme, callback) {
    // Try to get token from meta tag first
    let token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        token = token.getAttribute('content');
    } else {
        // Fallback for jQuery
        token = typeof $?.ajaxSetup === 'function' ? $('meta[name="csrf-token"]').attr('content') : null;
    }
    
    // Use jQuery AJAX if available (for compatibility with older code)
    if (typeof $ !== 'undefined' && typeof $.ajax === 'function') {
        $.ajax({
            url: '/panel/theme/change',
            type: 'POST',
            data: {
                theme: theme,
                _token: token
            },
            success: function(response) {
                if (response.status === 200) {
                    applyTheme(theme);
                    if (typeof alertToatstr === 'function') {
                        alertToatstr('success', 'Theme changed successfully');
                    }
                    if (callback) callback(true, response);
                } else {
                    console.error('Failed to save theme');
                    if (typeof alertToatstr === 'function') {
                        alertToatstr('error', 'Failed to change theme');
                    }
                    if (callback) callback(false, response);
                }
            },
            error: function(error) {
                console.error('Error:', error);
                if (typeof alertToatstr === 'function') {
                    alertToatstr('error', 'Failed to change theme');
                }
                if (callback) callback(false, error);
            }
        });
    } else {
        // Fallback to fetch API
        fetch('/panel/theme/change', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ theme: theme, _token: token })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 200) {
                applyTheme(theme);
                if (callback) callback(true, data);
            } else {
                console.error('Failed to save theme');
                if (callback) callback(false, data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (callback) callback(false, error);
        });
    }
}

// Set up theme switcher on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize theme from localStorage
    initTheme();
    
    // Add click event to theme color buttons
    document.querySelectorAll('.theme-color, .theme-selector').forEach(el => {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            const theme = this.dataset.theme;
            
            // Apply theme immediately for better UX
            applyTheme(theme);
            
            // Save to server if in authenticated context
            if (document.body.classList.contains('logged-in') || 
                window.location.pathname.includes('/panel/')) {
                saveThemeToServer(theme);
            }
        });
    });
});

// Export functions for external use
window.ThemeSwitcher = {
    applyTheme,
    initTheme,
    saveThemeToServer,
    getThemes: () => themes,
    getCurrentTheme: () => localStorage.getItem('theme') || 'default'
};
