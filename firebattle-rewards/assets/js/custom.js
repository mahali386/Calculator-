/**
 * FireBattle Rewards - Custom JavaScript
 * Disable text selection, right-click, zoom, and UI utilities
 */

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
    // Disable Ctrl/Cmd + Plus/Minus/0 (zoom)
    if ((e.ctrlKey || e.metaKey) && (e.key === '+' || e.key === '-' || e.key === '0' || e.key === '=')) {
        e.preventDefault();
        return false;
    }
    
    // Disable F12 (dev tools)
    if (e.key === 'F12') {
        e.preventDefault();
        return false;
    }
    
    // Disable Ctrl+Shift+I (dev tools)
    if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key === 'I') {
        e.preventDefault();
        return false;
    }
    
    // Disable Ctrl+Shift+J (console)
    if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key === 'J') {
        e.preventDefault();
        return false;
    }
    
    // Disable Ctrl+U (view source)
    if ((e.ctrlKey || e.metaKey) && e.key === 'u') {
        e.preventDefault();
        return false;
    }
    
    // Disable Ctrl+S (save)
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        return false;
    }
    
    // Disable Ctrl+C (copy)
    if ((e.ctrlKey || e.metaKey) && e.key === 'c') {
        e.preventDefault();
        return false;
    }
});

// Disable pinch zoom on mobile
document.addEventListener('touchmove', function(e) {
    if (e.touches.length > 1) {
        e.preventDefault();
    }
}, { passive: false });

// Disable double-tap zoom on mobile
let lastTouchEnd = 0;
document.addEventListener('touchend', function(e) {
    const now = Date.now();
    if (now - lastTouchEnd <= 300) {
        e.preventDefault();
    }
    lastTouchEnd = now;
}, false);

// Disable mouse wheel zoom
document.addEventListener('wheel', function(e) {
    if (e.ctrlKey || e.metaKey) {
        e.preventDefault();
        return false;
    }
}, { passive: false });

/**
 * UI Utilities
 */

// Toggle login/signup forms
function toggleAuthForm(form) {
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');
    const loginTab = document.getElementById('loginTab');
    const signupTab = document.getElementById('signupTab');
    
    if (form === 'login') {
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

// Confirm dialog
function confirmAction(message) {
    return confirm(message);
}

// Show/hide password
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}

// File preview
function previewFile(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);
    
    if (file && preview) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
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

// Filter tasks
function filterTasks(filter) {
    const tasks = document.querySelectorAll('.task-card');
    const buttons = document.querySelectorAll('.filter-btn');
    
    buttons.forEach(btn => {
        btn.classList.remove('bg-orange-500', 'text-white');
        btn.classList.add('bg-gray-700', 'text-gray-300');
    });
    
    event.target.classList.remove('bg-gray-700', 'text-gray-300');
    event.target.classList.add('bg-orange-500', 'text-white');
    
    tasks.forEach(task => {
        if (filter === 'all') {
            task.style.display = 'block';
        } else {
            const taskType = task.getAttribute('data-type');
            task.style.display = taskType === filter ? 'block' : 'none';
        }
    });
}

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

// Quiz timer
let quizTimer;
function startQuizTimer(duration, displayId) {
    let timer = duration;
    const display = document.getElementById(displayId);
    
    quizTimer = setInterval(function() {
        const minutes = parseInt(timer / 60, 10);
        const seconds = parseInt(timer % 60, 10);
        
        display.textContent = minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
        
        if (--timer < 0) {
            clearInterval(quizTimer);
            document.getElementById('quizForm').submit();
        }
    }, 1000);
}

// Game score submission
function submitGameScore(gameId, score) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/mini_games.php';
    
    const gameInput = document.createElement('input');
    gameInput.type = 'hidden';
    gameInput.name = 'game_id';
    gameInput.value = gameId;
    
    const scoreInput = document.createElement('input');
    scoreInput.type = 'hidden';
    scoreInput.name = 'score';
    scoreInput.value = score;
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'submit_score';
    
    form.appendChild(gameInput);
    form.appendChild(scoreInput);
    form.appendChild(actionInput);
    
    document.body.appendChild(form);
    form.submit();
}
