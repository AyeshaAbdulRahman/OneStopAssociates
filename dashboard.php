<?php
require_once 'backend/session_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | One Stop Associates</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.php">
</head>
<body data-theme="light">
    <a href="https://wa.me/923322193728" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="users/index.html">
                ONE STOP <span>ASSOCIATES</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="users/index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="users/about.html">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="users/services.html">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="users/projects.html">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="users/contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php">User Dashboard</a></li>
                    <li class="nav-item ms-lg-3 d-flex gap-2">
                        <button class="theme-switch" onclick="toggleTheme()"><i class="fas fa-adjust"></i></button>
                        <div class="dropdown">
                            <button class="btn btn-outline dropdown-toggle d-flex align-items-center" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-2"></i>
                                <span id="userName"><?php echo htmlspecialchars(getCurrentUserName() ?? 'User', ENT_QUOTES, 'UTF-8'); ?></span>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="profileDropdown">
                                <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="#" onclick="changeProfile()"><i class="fas fa-edit me-2"></i>Change Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="backend/auth.php?action=logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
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
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="text-center mb-5">
                            <h1 class="section-title">Welcome to Your Dashboard</h1>
                            <p class="lead text-muted">Manage your properties, projects, and consultations all in one place.</p>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="service-card text-center h-100">
                                    <i class="fas fa-home fa-3x mb-4 text-warning"></i>
                                    <h4>My Properties</h4>
                                    <p class="text-muted">View and manage your saved properties</p>
                                    <button class="btn btn-primary mt-3">View Properties</button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-card text-center h-100">
                                    <i class="fas fa-tools fa-3x mb-4 text-warning"></i>
                                    <h4>My Projects</h4>
                                    <p class="text-muted">Track your ongoing construction projects</p>
                                    <button class="btn btn-primary mt-3">View Projects</button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-card text-center h-100">
                                    <i class="fas fa-calendar-alt fa-3x mb-4 text-warning"></i>
                                    <h4>My Consultations</h4>
                                    <p class="text-muted">Schedule and view your appointments</p>
                                    <button class="btn btn-primary mt-3">View Consultations</button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-card text-center h-100">
                                    <i class="fas fa-file-alt fa-3x mb-4 text-warning"></i>
                                    <h4>My Documents</h4>
                                    <p class="text-muted">Access your property documents</p>
                                    <button class="btn btn-primary mt-3">View Documents</button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="service-card">
                                <h4 class="mb-4">Recent Activity</h4>
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item bg-transparent px-0">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">Property Inquiry Submitted</h6>
                                            <small>2 days ago</small>
                                        </div>
                                        <p class="mb-1 text-muted">You inquired about a property in DHA Phase 6</p>
                                    </div>
                                    <div class="list-group-item bg-transparent px-0">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">Consultation Scheduled</h6>
                                            <small>1 week ago</small>
                                        </div>
                                        <p class="mb-1 text-muted">Your consultation is scheduled for next Tuesday</p>
                                    </div>
                                    <div class="list-group-item bg-transparent px-0">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">Project Update</h6>
                                            <small>2 weeks ago</small>
                                        </div>
                                        <p class="mb-1 text-muted">Your renovation project is 75% complete</p>
                                    </div>
                                </div>
                            </div>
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
                        <li><a href="users/index.html" class="text-decoration-none text-muted">Home</a></li>
                        <li><a href="users/about.html" class="text-decoration-none text-muted">About</a></li>
                        <li><a href="users/services.html" class="text-decoration-none text-muted">Services</a></li>
                        <li><a href="users/projects.html" class="text-decoration-none text-muted">Projects</a></li>
                        <li><a href="users/contact.php" class="text-decoration-none text-muted">Contact</a></li>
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
    <script>
        function toggleTheme() {
            const body = document.body;
            const target = body.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            body.setAttribute('data-theme', target);
            localStorage.setItem('theme', target);
        }
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.body.setAttribute('data-theme', savedTheme);

        document.getElementById('userName').textContent = "<?php echo htmlspecialchars(getCurrentUserName() ?? 'User', ENT_QUOTES, 'UTF-8'); ?>";

        function changeProfile() {
            alert('Profile change functionality would be implemented here');
        }
    </script>
</body>
</html>
