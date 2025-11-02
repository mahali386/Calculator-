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

// Disable keyboard shortcuts for zoom
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + Plus
    if ((e.ctrlKey || e.metaKey) && (e.key === '+' || e.key === '=')) {
        e.preventDefault();
        return false;
    }
    // Ctrl/Cmd + Minus
    if ((e.ctrlKey || e.metaKey) && e.key === '-') {
        e.preventDefault();
        return false;
    }
    // Ctrl/Cmd + 0
    if ((e.ctrlKey || e.metaKey) && e.key === '0') {
        e.preventDefault();
        return false;
    }
    // Ctrl/Cmd + Scroll
    if (e.ctrlKey || e.metaKey) {
        e.preventDefault();
        return false;
    }
});

// Disable pinch-to-zoom on touch devices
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

// Auto-slide carousel functionality
function initCarousel() {
    const carousels = document.querySelectorAll('[data-carousel]');
    
    carousels.forEach(carousel => {
        const slides = carousel.querySelectorAll('[data-slide]');
        let currentSlide = 0;
        
        function showSlide(index) {
            slides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.remove('hidden');
                } else {
                    slide.classList.add('hidden');
                }
            });
        }
        
        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }
        
        // Auto-advance every 5 seconds
        if (slides.length > 1) {
            setInterval(nextSlide, 5000);
        }
        
        // Show first slide
        showSlide(0);
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initCarousel();
});

// Tab switching functionality
function switchTab(tabName) {
    const tabs = document.querySelectorAll('[data-tab]');
    const contents = document.querySelectorAll('[data-tab-content]');
    
    tabs.forEach(tab => {
        if (tab.dataset.tab === tabName) {
            tab.classList.add('border-blue-500', 'text-blue-500');
            tab.classList.remove('border-transparent', 'text-gray-400');
        } else {
            tab.classList.remove('border-blue-500', 'text-blue-500');
            tab.classList.add('border-transparent', 'text-gray-400');
        }
    });
    
    contents.forEach(content => {
        if (content.dataset.tabContent === tabName) {
            content.classList.remove('hidden');
        } else {
            content.classList.add('hidden');
        }
    });
}

// Make function globally available
window.switchTab = switchTab;
