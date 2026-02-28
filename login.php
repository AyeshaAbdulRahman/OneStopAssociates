<?php
// Include functions for PHP processing
require_once 'includes/functions.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | One Stop Associates</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body data-theme="light">

    <a href="https://wa.me/923322193728" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                ONE STOP <span>ASSOCIATES</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.html">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="projects.html">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item ms-lg-3 d-flex gap-2">
                        <button class="theme-switch" onclick="toggleTheme()"><i class="fas fa-adjust"></i></button>
                        <div id="auth-buttons" class="d-flex gap-2">
                            <a href="login.php" class="btn btn-sm btn-outline px-3 active">Login</a>
                            <a href="signup.php" class="btn btn-sm btn-outline px-3">Signup</a>
                        </div>
                        <div id="profile-dropdown" class="dropdown d-none">
                            <button class="btn btn-outline dropdown-toggle d-flex align-items-center" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-2"></i>
                                <span id="userName">User</span>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="profileDropdown">
                                <li><a class="dropdown-item" href="#" onclick="changeProfile()"><i class="fas fa-edit me-2"></i>Change Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" onclick="logout()"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="section-padding" style="padding-top: 120px; min-height: 80vh;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5 col-md-7">
                        <div class="service-card border-0 shadow-lg p-5" data-aos="fade-up">
                            <div class="text-center mb-4">
                                <i class="fas fa-user-circle fa-4x text-warning mb-3"></i>
                                <h2 class="section-title mb-2">Welcome Back</h2>
                                <p class="text-muted">Sign in to your account to continue</p>
                            </div>

                            <form id="loginForm" action="backend/auth.php?action=login" method="POST">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control" placeholder="Enter your email" value="<?php echo getOldInput()['email'] ?? ''; ?>" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                                    </div>
                                </div>

                                <div class="mb-3 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember_me" id="rememberMe">
                                        <label class="form-check-label small" for="rememberMe">
                                            Remember me
                                        </label>
                                    </div>
                                    <a href="#" class="text-decoration-none small">Forgot password?</a>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-3 mb-3">
                                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                </button>

                                <div class="text-center">
                                    <p class="mb-0">Don't have an account?
                                        <a href="signup.php" class="text-decoration-none fw-bold">Sign up here</a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-4">ONE STOP <span>ASSOCIATES</span></h5>
                    <p class="text-muted">Pakistan's leading firm for end-to-end real estate and construction solutions. Quality, Trust, and Excellence.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="btn btn-sm btn-outline"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-sm btn-outline"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-outline"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h6 class="fw-bold mb-4">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.html" class="text-decoration-none text-muted">Home</a></li>
                        <li><a href="about.html" class="text-decoration-none text-muted">About</a></li>
                        <li><a href="services.html" class="text-decoration-none text-muted">Services</a></li>
                        <li><a href="projects.html" class="text-decoration-none text-muted">Projects</a></li>
                        <li><a href="contact.php" class="text-decoration-none text-muted">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-4">Contact</h6>
                    <p class="text-muted small"><i class="fas fa-map-marker-alt text-warning me-2"></i> DHA Phase 6, Karachi, Pakistan</p>
                    <p class="text-muted small"><i class="fas fa-phone text-warning me-2"></i> +92 332 2193728</p>
                    <p class="text-muted small"><i class="fas fa-envelope text-warning me-2"></i> info.onestopassociates@gmail.com</p>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-4">Location</h6>
                    <div class="rounded overflow-hidden shadow-sm" style="height: 120px;">
                        <iframe src="https://www.google.com/maps?q=DHA+Phase+6,+Karachi,+Pakistan&output=embed" width="100%" height="120" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
            <hr class="my-5 border-border">
            <p class="text-center text-muted small">© 2026 One Stop Associates. Built for Excellence.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({ duration: 1000, once: true });

        function toggleTheme() {
            const body = document.body;
            const target = body.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            body.setAttribute('data-theme', target);
            localStorage.setItem('theme', target);
        }

        const savedTheme = localStorage.getItem('theme') || 'light';
        document.body.setAttribute('data-theme', savedTheme);

        // Check if user is already logged in
        const user = localStorage.getItem('user');
        if (user) {
            // Hide login/signup buttons and show profile dropdown
            document.getElementById('auth-buttons').classList.add('d-none');
            document.getElementById('profile-dropdown').classList.remove('d-none');
            document.getElementById('userName').textContent = user;
        }

        function changeProfile() {
            alert('Profile change functionality would be implemented here');
        }

        function logout() {
            localStorage.removeItem('user');
            window.location.href = 'index.html';
        }

        // Remove client-side form handling - now handled by PHP backend
    </script>
</body>
</html>
