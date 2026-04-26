<?php
/**
 * Home Page View
 * Public landing page shown to unauthenticated users
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <link rel="stylesheet" href="<?php echo ASSET_URL; ?>css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <h1>🏥 Hospital MS</h1>
        </div>
        <div class="navbar-menu">
            <ul class="navbar-nav">
                <li><a href="<?php echo BASE_URL; ?>">Home</a></li>
                <li><a href="<?php echo BASE_URL; ?>?page=login">Login</a></li>
                <li><a href="<?php echo BASE_URL; ?>?page=register">Register</a></li>
            </ul>
            <button class="theme-toggle" id="themeToggle" title="Toggle Dark Mode">🌙</button>
        </div>
    </nav>

    <!-- Main Content Wrapper (grows to fill space) -->
    <main style="flex: 1;">
        <!-- Hero Section -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 5rem 2rem; text-align: center;">
            <div class="container">
                <h1 style="font-size: 3rem; font-weight: 700; margin-bottom: 1rem;">Welcome to Hospital Management System</h1>
                <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.95;">
                    Modern, efficient healthcare management for patients and doctors
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo BASE_URL; ?>?page=login" class="btn" style="background: white; color: #667eea; font-weight: bold; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; cursor: pointer; border: none;">
                        🔐 Login
                    </a>
                    <a href="<?php echo BASE_URL; ?>?page=register" class="btn" style="background: rgba(255, 255, 255, 0.2); color: white; border: 2px solid white; font-weight: bold; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; cursor: pointer;">
                        ✍️ Register
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div style="background: var(--bg-primary); padding: 4rem 2rem;">
            <div class="container">
                <!-- Features Section -->
                <div style="margin-bottom: 4rem;">
                    <h2 style="font-size: 2rem; font-weight: 700; text-align: center; margin-bottom: 3rem; color: var(--text-primary);">
                        ✨ Key Features
                    </h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                        <!-- Patient Management -->
                        <div class="card" style="padding: 2rem; border-radius: 12px; box-shadow: var(--shadow-md); transition: var(--transition); cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">👥</div>
                            <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 1rem; color: var(--text-primary);">Patient Management</h3>
                            <p style="color: var(--text-secondary); line-height: 1.8;">
                                Complete patient profiles, medical history, contact information, and emergency contacts all in one place.
                            </p>
                        </div>

                        <!-- Doctor Management -->
                        <div class="card" style="padding: 2rem; border-radius: 12px; box-shadow: var(--shadow-md); transition: var(--transition); cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">🩺</div>
                            <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 1rem; color: var(--text-primary);">Doctor Management</h3>
                            <p style="color: var(--text-secondary); line-height: 1.8;">
                                Manage doctor profiles, specializations, medical licenses, qualifications, and availability schedules.
                            </p>
                        </div>

                        <!-- Appointment Scheduling -->
                        <div class="card" style="padding: 2rem; border-radius: 12px; box-shadow: var(--shadow-md); transition: var(--transition); cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">📅</div>
                            <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 1rem; color: var(--text-primary);">Appointment Scheduling</h3>
                            <p style="color: var(--text-secondary); line-height: 1.8;">
                                Smart scheduling system with automatic doctor availability checking and conflict prevention.
                            </p>
                        </div>

                        <!-- Billing & Payments -->
                        <div class="card" style="padding: 2rem; border-radius: 12px; box-shadow: var(--shadow-md); transition: var(--transition); cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">💳</div>
                            <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 1rem; color: var(--text-primary);">Billing & Payments</h3>
                            <p style="color: var(--text-secondary); line-height: 1.8;">
                                Invoice generation, payment tracking, multiple payment methods, and financial reports.
                            </p>
                        </div>

                        <!-- Lab & Diagnostics -->
                        <div class="card" style="padding: 2rem; border-radius: 12px; box-shadow: var(--shadow-md); transition: var(--transition); cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">🔬</div>
                            <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 1rem; color: var(--text-primary);">Lab & Diagnostics</h3>
                            <p style="color: var(--text-secondary); line-height: 1.8;">
                                Test ordering, result management, and comprehensive diagnostic tracking for patients.
                            </p>
                        </div>

                        <!-- Modern Design -->
                        <div class="card" style="padding: 2rem; border-radius: 12px; box-shadow: var(--shadow-md); transition: var(--transition); cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">🌙</div>
                            <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 1rem; color: var(--text-primary);">Dark & Light Mode</h3>
                            <p style="color: var(--text-secondary); line-height: 1.8;">
                                Beautiful responsive interface with dark/light mode toggle, optimized for all devices.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- How to Get Started -->
                <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 3rem; border-radius: 12px; text-align: center;">
                    <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 2rem;">🚀 Getting Started</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; max-width: 900px; margin: 0 auto;">
                        <div>
                            <div style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem;">1</div>
                            <h3 style="margin-bottom: 0.5rem;">Create Account</h3>
                            <p>Register as a patient or doctor</p>
                        </div>
                        <div>
                            <div style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem;">2</div>
                            <h3 style="margin-bottom: 0.5rem;">Log In</h3>
                            <p>Access your personalized dashboard</p>
                        </div>
                        <div>
                            <div style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem;">3</div>
                            <h3 style="margin-bottom: 0.5rem;">Manage</h3>
                            <p>Schedule appointments and track health</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer at the bottom -->
    <footer style="background: var(--bg-secondary); color: var(--text-secondary); padding: 2rem; text-align: center; border-top: 1px solid var(--border-color); margin-top: auto;">
        <p>&copy; 2026 Hospital Management System. All rights reserved.</p>
    </footer>

    <script src="<?php echo ASSET_URL; ?>js/main.js"></script>
</body>
</html>
