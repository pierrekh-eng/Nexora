// Initialize AOS
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
    
    initializeAdminLogin();
    createFloatingShapes();
    addInputEffects();
});

// Admin login functionality
function initializeAdminLogin() {
    const loginForm = document.getElementById('adminLoginForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // Simple validation (in real app, this would be server-side)
            if (username && password) {
                // Show loading state
                const submitBtn = loginForm.querySelector('.btn-admin-login');
                const originalText = submitBtn.querySelector('.btn-text').textContent;
                
                submitBtn.querySelector('.btn-text').textContent = 'Authenticating...';
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                
                // Simulate authentication
                setTimeout(() => {
                    // Show success modal
                    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                    successModal.show();
                    
                    // Reset button
                    submitBtn.querySelector('.btn-text').textContent = originalText;
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('loading');
                    
                    // Redirect after modal closes
                    setTimeout(() => {
                        successModal.hide();
                        // In real app, redirect to actual dashboard
                        showNotification('Welcome to NEXORA Admin Dashboard!', 'success');
                        setTimeout(() => {
                            // window.location.href = 'dashboard.html';
                        }, 2000);
                    }, 2000);
                }, 2000);
            } else {
                showNotification('Please enter username and password', 'error');
            }
        });
    }
}

// Create floating shapes for background animation
function createFloatingShapes() {
    const shapesContainer = document.querySelector('.floating-shapes');
    if (!shapesContainer) return;
    
    const shapes = ['circle', 'square', 'triangle'];
    const colors = ['#D1001F', '#00FFFF', '#9B00FF', '#FFD700'];
    
    for (let i = 0; i < 15; i++) {
        const shape = document.createElement('div');
        const shapeType = shapes[Math.floor(Math.random() * shapes.length)];
        const color = colors[Math.floor(Math.random() * colors.length)];
        
        shape.className = `floating-shape ${shapeType}`;
        shape.style.cssText = `
            position: absolute;
            width: ${Math.random() * 60 + 20}px;
            height: ${Math.random() * 60 + 20}px;
            background: ${color}20;
            border: 2px solid ${color}40;
            left: ${Math.random() * 100}%;
            top: ${Math.random() * 100}%;
            animation: float ${Math.random() * 10 + 10}s linear infinite;
            opacity: ${Math.random() * 0.5 + 0.1};
        `;
        
        if (shapeType === 'circle') {
            shape.style.borderRadius = '50%';
        } else if (shapeType === 'triangle') {
            shape.style.width = '0';
            shape.style.height = '0';
            shape.style.borderLeft = `${Math.random() * 30 + 15}px solid transparent`;
            shape.style.borderRight = `${Math.random() * 30 + 15}px solid transparent`;
            shape.style.borderBottom = `${Math.random() * 30 + 15}px solid ${color}20`;
            shape.style.background = 'transparent';
            shape.style.borderTop = 'none';
        }
        
        shapesContainer.appendChild(shape);
    }
}

// Add input focus effects
function addInputEffects() {
    const inputs = document.querySelectorAll('.admin-input');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            const inputGroup = this.closest('.input-group');
            const glow = inputGroup.querySelector('.input-glow');
            if (glow) {
                glow.style.opacity = '1';
                glow.style.transform = 'scale(1.05)';
            }
        });
        
        input.addEventListener('blur', function() {
            const inputGroup = this.closest('.input-group');
            const glow = inputGroup.querySelector('.input-glow');
            if (glow) {
                glow.style.opacity = '0';
                glow.style.transform = 'scale(1)';
            }
        });
        
        input.addEventListener('input', function() {
            if (this.value.length > 0) {
                this.classList.add('has-value');
            } else {
                this.classList.remove('has-value');
            }
        });
    });
}

// Show notification
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Add CSS for admin login page specific styles
const adminStyles = `
    .admin-login-body {
        background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Open Sans', sans-serif;
        overflow: hidden;
        position: relative;
    }
    
    .admin-bg-animation {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    
    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        50% {
            transform: translateY(-100vh) rotate(360deg);
        }
    }
    
    .admin-login-container {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 450px;
        padding: 20px;
    }
    
    .login-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(209, 0, 31, 0.3);
        border: 1px solid rgba(209, 0, 31, 0.2);
        position: relative;
        overflow: hidden;
    }
    
    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #D1001F, #00FFFF, #9B00FF);
        animation: shimmer 3s linear infinite;
    }
    
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    
    .login-header {
        text-align: center;
        margin-bottom: 40px;
    }
    
    .logo-container {
        position: relative;
        display: inline-block;
        margin-bottom: 10px;
    }
    
    .admin-logo {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 3rem;
        color: #2E2E2E;
        text-shadow: 0 0 20px #D1001F, 0 0 40px #D1001F;
        letter-spacing: 3px;
        margin: 0;
    }
    
    .logo-glow {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 150%;
        height: 150%;
        background: radial-gradient(circle, rgba(209, 0, 31, 0.3), transparent 70%);
        animation: pulse 2s infinite;
        pointer-events: none;
    }
    
    .admin-subtitle {
        color: #666;
        font-size: 1.1rem;
        margin: 0;
    }
    
    .input-group {
        position: relative;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .input-group:focus-within {
        box-shadow: 0 0 20px rgba(209, 0, 31, 0.3);
        transform: translateY(-2px);
    }
    
    .input-group-text {
        background: linear-gradient(135deg, #D1001F, #9B00FF);
        color: white;
        border: none;
        width: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .admin-input {
        border: none;
        padding: 15px;
        font-size: 1rem;
        background: transparent;
        outline: none;
        transition: all 0.3s ease;
    }
    
    .admin-input:focus {
        box-shadow: none;
    }
    
    .input-glow {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(209, 0, 31, 0.1), rgba(0, 255, 255, 0.1));
        opacity: 0;
        transition: all 0.3s ease;
        pointer-events: none;
        border-radius: 10px;
    }
    
    .btn-admin-login {
        width: 100%;
        background: linear-gradient(45deg, #D1001F, #9B00FF);
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .btn-admin-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(209, 0, 31, 0.4);
    }
    
    .btn-admin-login.loading {
        pointer-events: none;
        opacity: 0.8;
    }
    
    .btn-glow {
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .btn-admin-login:hover .btn-glow {
        left: 100%;
    }
    
    .login-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .back-to-site, .forgot-password {
        color: #666;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s ease;
    }
    
    .back-to-site:hover, .forgot-password:hover {
        color: #D1001F;
    }
    
    .security-badge {
        text-align: center;
        margin-top: 30px;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .security-badge i {
        color: #28a745;
    }
    
    .success-icon {
        font-size: 4rem;
        color: #28a745;
        animation: scaleIn 0.5s ease;
    }
    
    @keyframes scaleIn {
        0% { transform: scale(0); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
    
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        z-index: 9999;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        max-width: 350px;
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .notification.success {
        border-left: 4px solid #28a745;
    }
    
    .notification.error {
        border-left: 4px solid #dc3545;
    }
    
    .notification-content {
        padding: 15px 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .notification.success .notification-content i {
        color: #28a745;
    }
    
    .notification.error .notification-content i {
        color: #dc3545;
    }
`;

// Add admin-specific styles to the page
const styleSheet = document.createElement('style');
styleSheet.textContent = adminStyles;
document.head.appendChild(styleSheet);
