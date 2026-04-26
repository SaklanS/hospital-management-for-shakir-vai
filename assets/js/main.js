/**
 * Hospital Management System - Main JavaScript with jQuery & Tailwind
 * Features: Dark Mode Toggle, Form Validation, Animations, Smooth Interactions
 */

$(document).ready(function() {
    console.log('🏥 Hospital Management System Loaded');
    
    // Initialize all modules
    initializeDarkMode();
    initializeFormHandling();
    initializeTableFeatures();
    initializeConfirmDialogs();
    initializeAnimations();
    initializeAlert();
});

/**
 * Dark Mode Toggle with Tailwind Classes
 */
function initializeDarkMode() {
    const $themeToggle = $('#themeToggle');
    const $html = $('html');
    
    if ($themeToggle.length === 0) return;
    
    // Check for saved theme preference
    const currentTheme = localStorage.getItem('theme') || 'light';
    updateTheme(currentTheme);
    
    // Toggle on click
    $themeToggle.on('click', function() {
        const newTheme = $html.hasClass('dark') ? 'light' : 'dark';
        updateTheme(newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Add rotation animation
        $(this).css({'transform': 'rotate(180deg)', 'transition': 'transform 0.3s'});
        setTimeout(() => $(this).css('transform', 'rotate(0deg)'), 300);
    });
}

function updateTheme(theme) {
    const $html = $('html');
    const $themeToggle = $('#themeToggle');
    
    if (theme === 'dark') {
        $html.addClass('dark');
        $themeToggle.text('☀️');
        document.documentElement.style.colorScheme = 'dark';
    } else {
        $html.removeClass('dark');
        $themeToggle.text('🌙');
        document.documentElement.style.colorScheme = 'light';
    }
}

/**
 * Form Validation & Handling
 */
function initializeFormHandling() {
    // Form validation on submit
    $('form').on('submit', function(e) {
        let isValid = true;
        
        $(this).find('input[required], textarea[required], select[required]').each(function() {
            if (!$(this).val()) {
                $(this).addClass('border-red-500 dark:border-red-400');
                isValid = false;
            } else {
                $(this).removeClass('border-red-500 dark:border-red-400');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            showAlert('Please fill in all required fields', 'error');
        }
    });
    
    // Remove error styling on input
    $('input, textarea, select').on('focus', function() {
        $(this).removeClass('border-red-500 dark:border-red-400');
    });
    
    // Email validation
    $('input[type="email"]').on('blur', function() {
        const email = $(this).val();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email && !emailRegex.test(email)) {
            $(this).addClass('border-red-500 dark:border-red-400');
            showAlert('Invalid email format', 'error');
        }
    });
}

/**
 * Table Features - Sorting, Filtering, Highlighting
 */
function initializeTableFeatures() {
    // Add hover effect to table rows
    $('table tbody tr').on('mouseenter', function() {
        $(this).addClass('bg-blue-50 dark:bg-blue-900/20');
    }).on('mouseleave', function() {
        $(this).removeClass('bg-blue-50 dark:bg-blue-900/20');
    });
}

/**
 * Confirm Dialogs for Delete Actions
 */
function initializeConfirmDialogs() {
    $('.btn-danger').on('click', function(e) {
        if (!$(this).attr('onclick')) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                window.location.href = $(this).attr('href');
            }
        }
    });
}

/**
 * Smooth Animations
 */
function initializeAnimations() {
    // Fade in page content
    $('main').css('opacity', 0).animate({ opacity: 1 }, 300);
    
    // Slide in cards
    $('.form-card, .info-card, .stat-card').each(function(index) {
        $(this).css({
            opacity: 0,
            transform: 'translateY(20px)',
            transition: 'all 0.3s ease'
        }).delay(index * 100).animate({
            opacity: 1
        }, 300, function() {
            $(this).css('transform', 'translateY(0)');
        });
    });
    
    // Button hover effects
    $('.btn').on('mouseenter', function() {
        $(this).css('transform', 'translateY(-2px)');
    }).on('mouseleave', function() {
        $(this).css('transform', 'translateY(0)');
    });
}

/**
 * Alert/Toast Notifications with Tailwind
 */
function showAlert(message, type = 'info') {
    const alertClass = {
        'success': 'bg-green-100 text-green-800 border-green-300 dark:bg-green-900/30 dark:text-green-200',
        'error': 'bg-red-100 text-red-800 border-red-300 dark:bg-red-900/30 dark:text-red-200',
        'warning': 'bg-yellow-100 text-yellow-800 border-yellow-300 dark:bg-yellow-900/30 dark:text-yellow-200',
        'info': 'bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-900/30 dark:text-blue-200'
    }[type] || 'bg-gray-100 text-gray-800 border-gray-300';
    
    const $alert = $(`
        <div class="fixed top-4 right-4 p-4 rounded border ${alertClass} shadow-lg z-50 max-w-md">
            ${message}
            <button class="ml-2 font-bold">×</button>
        </div>
    `);
    
    $alert.find('button').on('click', function() {
        $alert.fadeOut(300, function() { $(this).remove(); });
    });
    
    $('body').append($alert);
    
    // Auto-dismiss after 5 seconds
    setTimeout(function() {
        $alert.fadeOut(300, function() { $(this).remove(); });
    }, 5000);
}

function initializeAlert() {
    // Show existing alert messages
    $('.alert').each(function() {
        const $alert = $(this);
        setTimeout(function() {
            $alert.fadeOut(300, function() { $(this).remove(); });
        }, 5000);
    });
}

/**
 * Global error handler
 */
window.addEventListener('error', function(event) {
    console.error('Error:', event.error);
});

/**
 * Utility: Format currency
 */
function formatCurrency(amount) {
    return '$' + parseFloat(amount).toFixed(2);
}

/**
 * Utility: Format date
 */
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}
