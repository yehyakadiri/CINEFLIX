// cinema.js - Consolidated JavaScript functions for Cineflix

// DOM Ready function
document.addEventListener("DOMContentLoaded", function() {
    // Initialize menu toggle functionality
    initMenuToggle();
    
    // Initialize scroll event for navbar
    initNavbarScroll();
    
    // Initialize signup link in login form
    initSignupLink();
    
    // Show login form if there's an error parameter
    if (window.location.search.includes('error=')) {
        showLoginForm();
    }
    
    // Show signup form if there's an err parameter
    if (window.location.search.includes('err=')) {
        showSignupForm();
    }
});

// Menu toggle initialization
function initMenuToggle() {
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    
    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            
            // Change icon based on menu state
            const icon = menuToggle.querySelector('i');
            if (navLinks.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
        
        // Close menu when clicking on a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', function() {
                navLinks.classList.remove('active');
                const icon = menuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            });
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (navLinks.classList.contains('active') && 
                !navLinks.contains(e.target) && 
                !menuToggle.contains(e.target)) {
                navLinks.classList.remove('active');
                const icon = menuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }
}

// Navbar scroll effect
function initNavbarScroll() {
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(0,0,0,0.9)';
                navbar.style.padding = '10px 20px';
            } else {
                navbar.style.background = 'rgba(0,0,0,0.6)';
                navbar.style.padding = '15px 20px';
            }
        }
    });
}

// Signup link initialization
function initSignupLink() {
    const signupLink = document.querySelector('.signup-link a');
    if (signupLink) {
        signupLink.addEventListener('click', function(e) {
            e.preventDefault();
            hideLoginForm();
            showSignupForm();
        });
    }
}

// Scroll to about section
function scrollToInfo() {
    const infoSection = document.getElementById('info-section');
    if (infoSection) {
        infoSection.scrollIntoView({ behavior: 'smooth' });
    }
}

// Login form functions
function showLoginForm() {
    hideSignupForm();
    document.getElementById('loginForm').style.display = 'flex';
}

function hideLoginForm() {
    document.getElementById('loginForm').style.display = 'none';
}

// Signup form functions
function showSignupForm() {
    hideLoginForm();
    document.getElementById('signupForm').style.display = 'flex';
}

function hideSignupForm() {
    document.getElementById('signupForm').style.display = 'none';
}

// Logout confirmation
function confirmLogout() {
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = 'logout.php';
    }
}

// Filter form functions (for movies page)
function showFilterForm() {
    const filterOverlay = document.getElementById('filterOverlay');
    if (filterOverlay) {
        filterOverlay.style.display = 'block';
    }
}

function hideFilterForm() {
    window.location.href = 'movies.php';
}

// Close forms when clicking outside
document.addEventListener('click', function(e) {
    // Close login form
    const loginForm = document.getElementById('loginForm');
    if (loginForm && loginForm.style.display === 'flex' && 
        !loginForm.contains(e.target) && 
        e.target.id !== 'login' &&
        !e.target.closest('#login')) {
        hideLoginForm();
    }
    
    // Close signup form
    const signupForm = document.getElementById('signupForm');
    if (signupForm && signupForm.style.display === 'flex' && 
        !signupForm.contains(e.target)) {
        hideSignupForm();
    }
});

// Prevent form close when clicking inside forms
document.querySelectorAll('.login-container, .signup-container').forEach(container => {
    container.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});