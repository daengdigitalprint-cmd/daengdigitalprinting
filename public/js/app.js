// Production Fallback JavaScript
console.log('Production mode: Using fallback assets');

// Basic error handling
window.addEventListener('error', function(e) {
    console.error('Asset loading error:', e);
});

// Show loading message
document.addEventListener('DOMContentLoaded', function() {
    const loadingEl = document.querySelector('.loading');
    if (loadingEl) {
        loadingEl.style.display = 'none';
    }
});

// Fallback for Inertia
if (typeof window.Inertia === 'undefined') {
    console.warn('Inertia not loaded, using fallback navigation');
    
    // Basic form submission
    document.addEventListener('submit', function(e) {
        if (e.target.method === 'POST') {
            e.preventDefault();
            console.log('Form submission intercepted (fallback mode)');
        }
    });
}
