// FireBattle Rewards - Custom JavaScript
// Disable text selection, right-click, and zoom

(function() {
    'use strict';
    
    // Disable right-click
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Disable text selection
    document.addEventListener('selectstart', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Disable copy
    document.addEventListener('copy', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Disable cut
    document.addEventListener('cut', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Disable keyboard shortcuts for zoom and dev tools
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + Plus/Minus/0 (zoom)
        if ((e.ctrlKey || e.metaKey) && (e.key === '+' || e.key === '-' || e.key === '=' || e.key === '0')) {
            e.preventDefault();
            return false;
        }
        
        // Ctrl/Cmd + Mouse Wheel (zoom)
        if ((e.ctrlKey || e.metaKey) && e.type === 'wheel') {
            e.preventDefault();
            return false;
        }
        
        // F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U (dev tools)
        if (e.key === 'F12' || 
            ((e.ctrlKey || e.metaKey) && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C')) ||
            ((e.ctrlKey || e.metaKey) && e.key === 'U')) {
            e.preventDefault();
            return false;
        }
    });
    
    // Disable pinch zoom on touch devices
    document.addEventListener('touchstart', function(e) {
        if (e.touches.length > 1) {
            e.preventDefault();
        }
    }, { passive: false });
    
    document.addEventListener('touchmove', function(e) {
        if (e.touches.length > 1) {
            e.preventDefault();
        }
    }, { passive: false });
    
    // Disable mouse wheel zoom
    document.addEventListener('wheel', function(e) {
        if (e.ctrlKey || e.metaKey) {
            e.preventDefault();
            return false;
        }
    }, { passive: false });
    
    // Prevent zoom via viewport manipulation
    document.addEventListener('gesturestart', function(e) {
        e.preventDefault();
    });
    
})();

// Utility Functions

// Confirm dialog
function confirmAction(message) {
    return confirm(message || 'Are you sure you want to proceed?');
}

// Toggle password visibility
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Toggle between login and signup forms
function toggleAuthForm(formType) {
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');
    const loginTab = document.getElementById('loginTab');
    const signupTab = document.getElementById('signupTab');
    
    if (formType === 'login') {
        loginForm.classList.remove('hidden');
        signupForm.classList.add('hidden');
        loginTab.classList.add('border-b-2', 'border-orange-500', 'text-orange-500');
        loginTab.classList.remove('text-gray-400');
        signupTab.classList.remove('border-b-2', 'border-orange-500', 'text-orange-500');
        signupTab.classList.add('text-gray-400');
    } else {
        signupForm.classList.remove('hidden');
        loginForm.classList.add('hidden');
        signupTab.classList.add('border-b-2', 'border-orange-500', 'text-orange-500');
        signupTab.classList.remove('text-gray-400');
        loginTab.classList.remove('border-b-2', 'border-orange-500', 'text-orange-500');
        loginTab.classList.add('text-gray-400');
    }
}

// Auto-hide flash messages
document.addEventListener('DOMContentLoaded', function() {
    const flashMessage = document.getElementById('flashMessage');
    if (flashMessage) {
        setTimeout(function() {
            flashMessage.style.opacity = '0';
            setTimeout(function() {
                flashMessage.remove();
            }, 300);
        }, 5000);
    }
});

// Copy to clipboard
function copyToClipboard(text) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    
    try {
        document.execCommand('copy');
        alert('Copied to clipboard!');
    } catch (err) {
        alert('Failed to copy');
    }
    
    document.body.removeChild(textarea);
}

// File upload preview
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Form validation helper
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(function(input) {
        if (!input.value.trim()) {
            input.classList.add('border-red-500');
            isValid = false;
        } else {
            input.classList.remove('border-red-500');
        }
    });
    
    return isValid;
}
