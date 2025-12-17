<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — Casandra ERP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="<?= base_url('uploads/logo/logo-casandra.png') ?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
      --gold-gradient: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: var(--primary-gradient);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    /* Animated Background */
    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
      animation: float 20s ease-in-out infinite;
      z-index: 1;
    }

    .floating-shapes {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 2;
    }

    .shape {
      position: absolute;
      opacity: 0.1;
      animation: float 15s ease-in-out infinite;
    }

    .shape:nth-child(1) {
      top: 10%;
      left: 20%;
      width: 80px;
      height: 80px;
      background: var(--gold-gradient);
      border-radius: 50%;
      animation-delay: 0s;
    }

    .shape:nth-child(2) {
      top: 70%;
      right: 20%;
      width: 60px;
      height: 60px;
      background: var(--secondary-gradient);
      border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
      animation-delay: 5s;
    }

    .shape:nth-child(3) {
      bottom: 20%;
      left: 10%;
      width: 100px;
      height: 100px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      transform: rotate(45deg);
      animation-delay: 10s;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      33% { transform: translateY(-20px) rotate(5deg); }
      66% { transform: translateY(10px) rotate(-5deg); }
    }

    .login-container {
      position: relative;
      z-index: 10;
      max-width: 440px;
      width: 100%;
      margin: 0 20px;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.15),
        0 8px 32px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.2);
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 
        0 25px 80px rgba(0, 0, 0, 0.2),
        0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .card-header {
      background: var(--dark-gradient);
      padding: 40px 40px 30px;
      text-align: center;
      position: relative;
    }

    .card-header::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 50px;
      height: 3px;
      background: var(--gold-gradient);
      border-radius: 2px;
    }

    .app-logo {
      width: 64px;
      height: 64px;
      background: var(--gold-gradient);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      transform: rotate(-5deg);
      transition: all 0.3s ease;
    }

    .app-logo:hover {
      transform: rotate(0deg) scale(1.05);
    }

    .app-logo i {
      font-size: 28px;
      color: white;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .app-title {
      color: white;
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 8px;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
      letter-spacing: -0.5px;
    }

    .app-subtitle {
      color: rgba(255, 255, 255, 0.8);
      font-size: 14px;
      font-weight: 400;
    }

    .card-body {
      padding: 40px;
    }

    .form-floating {
      margin-bottom: 24px;
      position: relative;
    }

    .form-floating input {
      height: 58px;
      border: 2px solid rgba(0, 0, 0, 0.08);
      border-radius: 16px;
      padding: 20px 20px 8px 20px;
      font-size: 16px;
      background: rgba(248, 249, 250, 0.8);
      transition: all 0.3s ease;
    }

    .form-floating input:focus {
      border-color: #667eea;
      background: white;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
      transform: translateY(-2px);
    }

    .form-floating label {
      color: rgba(0, 0, 0, 0.6);
      font-weight: 500;
      padding: 16px 20px;
      transition: all 0.3s ease;
    }

    .input-icon {
      position: absolute;
      right: 20px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(0, 0, 0, 0.4);
      z-index: 5;
      transition: all 0.3s ease;
    }

    .form-floating input:focus + label + .input-icon {
      color: #667eea;
    }

    .login-btn {
      width: 100%;
      height: 56px;
      background: var(--primary-gradient);
      border: none;
      border-radius: 16px;
      color: white;
      font-size: 16px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
    }

    .login-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 32px rgba(102, 126, 234, 0.4);
    }

    .login-btn:hover::before {
      left: 100%;
    }

    .login-btn:active {
      transform: translateY(0);
    }

    .login-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .forgot-password {
      text-align: center;
      margin-top: 24px;
    }

    .forgot-password a {
      color: #667eea;
      text-decoration: none;
      font-weight: 500;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .forgot-password a:hover {
      color: #764ba2;
      text-decoration: underline;
    }

    .footer {
      text-align: center;
      margin-top: 32px;
      padding: 0 20px;
    }

    .footer-text {
      color: rgba(255, 255, 255, 0.8);
      font-size: 14px;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .loading-spinner {
      display: none;
      width: 20px;
      height: 20px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      border-top: 2px solid white;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin-right: 8px;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Responsive */
    @media (max-width: 576px) {
      .login-container {
        margin: 0 15px;
      }
      
      .card-header,
      .card-body {
        padding: 30px 25px;
      }
      
      .app-title {
        font-size: 24px;
      }
      
      .form-floating input {
        height: 54px;
      }
      
      .login-btn {
        height: 52px;
      }
    }

    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
      .login-card {
        background: rgba(30, 30, 30, 0.95);
        color: white;
      }
      
      .form-floating input {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border-color: rgba(255, 255, 255, 0.15);
      }
      
      .form-floating label {
        color: rgba(255, 255, 255, 0.7);
      }
      
      .input-icon {
        color: rgba(255, 255, 255, 0.5);
      }
    }

    /* Accessibility */
    @media (prefers-reduced-motion: reduce) {
      * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }

    /* Focus indicators */
    *:focus {
      outline: 2px solid #667eea;
      outline-offset: 2px;
    }

    .login-btn:focus {
      outline: none;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.4);
    }
  </style>
</head>
<body>
  <!-- Floating Shapes -->
  <div class="floating-shapes">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
  </div>

  <div class="login-container">
    <div class="login-card">
      <div class="card-header">
        <div class="app-logo">
          <img src="<?= base_url('uploads/logo/logo-casandra.png') ?>" alt="Logo" style="width:55px; height:55px;"></i>
        </div>
        <h1 class="app-title">Casandra</h1>
        <p class="app-subtitle">Enterprise Management System</p>
      </div>
      
      <div class="card-body">
        <form action="/auth/attempt" method="post" id="loginForm">
          <input type="hidden" name="csrf_token_name" value="csrf_token_value">
          
          <div class="form-floating">
            <input 
              type="text" 
              class="form-control" 
              id="username" 
              name="username" 
              placeholder="Username"
              required 
              autofocus
              autocomplete="username"
            >
            <label for="username">Username</label>
            <i class="bi bi-person-circle input-icon"></i>
          </div>

          <div class="form-floating">
            <input 
              type="password" 
              class="form-control" 
              id="password" 
              name="password" 
              placeholder="Password"
              required
              autocomplete="current-password"
            >
            <label for="password">Password</label>
            <i class="bi bi-lock-fill input-icon"></i>
          </div>

          <button type="submit" class="login-btn" id="loginButton">
            <span class="loading-spinner" id="loadingSpinner"></span>
            <span id="buttonText">Masuk</span>
          </button>
        </form>

        <div class="forgot-password">
          <a href="#" onclick="showForgotPassword()">Lupa password?</a>
        </div>
      </div>
    </div>

    <div class="footer">
      <p class="footer-text">&copy; <?= date('Y') ?> Casandra. All rights reserved.</p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Form submission with loading state
    document.getElementById('loginForm').addEventListener('submit', function() {
      const button = document.getElementById('loginButton');
      const spinner = document.getElementById('loadingSpinner');
      const buttonText = document.getElementById('buttonText');
      
      button.disabled = true;
      spinner.style.display = 'inline-block';
      buttonText.textContent = 'Memproses...';
      
      // Re-enable button after 5 seconds if no response
      setTimeout(() => {
        button.disabled = false;
        spinner.style.display = 'none';
        buttonText.textContent = 'Masuk';
      }, 5000);
    });

    // Enhanced input animations
    document.querySelectorAll('.form-floating input').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
      });
    });

    // Keyboard navigation enhancement
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && document.activeElement.tagName !== 'BUTTON') {
        const form = document.getElementById('loginForm');
        const inputs = form.querySelectorAll('input[required]');
        const activeIndex = Array.from(inputs).indexOf(document.activeElement);
        
        if (activeIndex < inputs.length - 1) {
          inputs[activeIndex + 1].focus();
          e.preventDefault();
        }
      }
    });

    // Forgot password handler
    function showForgotPassword() {
      Swal.fire({
        title: 'Lupa Password?',
        text: 'Hubungi administrator untuk reset password.',
        icon: 'info',
        confirmButtonText: 'OK',
        confirmButtonColor: '#667eea',
        customClass: {
          popup: 'swal-custom'
        }
      });
    }

    // Animate elements on load
    window.addEventListener('load', function() {
      document.querySelector('.login-card').style.animation = 'fadeInUp 0.6s ease forwards';
      
      // Add fade in animation
      const style = document.createElement('style');
      style.textContent = `
        @keyframes fadeInUp {
          from {
            opacity: 0;
            transform: translateY(30px);
          }
          to {
            opacity: 1;
            transform: translateY(0);
          }
        }
        
        .swal-custom {
          border-radius: 16px !important;
        }
      `;
      document.head.appendChild(style);
    });

    // SweetAlert integration placeholder
    <?php if ($swal = session()->getFlashdata('swal')): ?>
  window.addEventListener('DOMContentLoaded', () => {
    Swal.fire(<?= json_encode($swal) ?>);
  });
  <?php endif; ?>
  </script>
</body>
</html>
