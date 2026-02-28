<?php
// Include functions for PHP processing
require_once '../includes/functions.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | One Stop Associates</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.php">
</head>
<body data-theme="light">

    <a href="https://wa.me/923322193728" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

            <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                ONE STOP <span>ASSOCIATES</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link " href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link " href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link " href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link " href="projects.php">Projects</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="../dashboard.php">User Dashboard</a></li>
                    <li class="nav-item ms-lg-3 d-flex gap-2">
                        <button class="theme-switch" onclick="toggleTheme()"><i class="fas fa-adjust"></i></button>
                        <div class="dropdown">
                            <button class="btn btn-outline dropdown-toggle d-flex align-items-center" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-2"></i>
                                <span id="userName"><?php echo htmlspecialchars(getCurrentUserName() ?? 'User', ENT_QUOTES, 'UTF-8'); ?></span>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="profileDropdown">
                                <li><a class="dropdown-item" href="../dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="#" onclick="changeProfile()"><i class="fas fa-edit me-2"></i>Change Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="../backend/auth.php?action=logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="section-padding" style="padding-top: 120px;">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h1 class="section-title">Get In Touch</h1>
                    <p class="lead text-muted">Ready to start your next project? Let's discuss how we can bring your vision to life.</p>
                </div>

                <div class="row g-5">
                    <div class="col-lg-4" data-aos="fade-right">
                        <div class="service-card text-center h-100">
                            <i class="fas fa-phone-alt fa-3x mb-4 text-warning"></i>
                            <h4>Call Us</h4>
                            <p class="text-muted">Speak directly with our experts</p>
                            <p class="fw-bold">+92 332 2193728<br>+92 316 8612087</p>
                        </div>
                    </div>
                    <div class="col-lg-4" data-aos="fade-up">
                        <div class="service-card text-center h-100">
                            <i class="fas fa-envelope fa-3x mb-4 text-warning"></i>
                            <h4>Email Us</h4>
                            <p class="text-muted">Send us your inquiries</p>
                            <p class="fw-bold">info.onestopassociates@gmail.com</p>
                        </div>
                    </div>
                    <div class="col-lg-4" data-aos="fade-left">
                        <div class="service-card text-center h-100">
                            <i class="fas fa-map-marker-alt fa-3x mb-4 text-warning"></i>
                            <h4>Visit Us</h4>
                            <p class="text-muted">Our main office location</p>
                            <p class="fw-bold">DHA Phase 6, Karachi, Pakistan</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding">
            <div class="container text-center" data-aos="fade-up">
                <h2 class="section-title mb-4">Office Hours</h2>
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="service-card border-0 shadow-sm">
                            <div class="row">
                                <div class="col-6">
                                    <h6 class="fw-bold">Monday - Friday</h6>
                                    <p class="text-muted">9:00 AM - 6:00 PM</p>
                                </div>
                                <div class="col-6">
                                    <h6 class="fw-bold">Saturday</h6>
                                    <p class="text-muted">10:00 AM - 4:00 PM</p>
                                </div>
                            </div>
                            <hr>
                            <p class="text-muted small">Sunday: Closed<br>Emergency calls: 24/7</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="section-padding bg-alt">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6" data-aos="fade-right">
                        <h2 class="section-title mb-4">Send Us a Message</h2>
                        <p class="text-muted mb-4">Fill out the form below and we'll get back to you within 24 hours.</p>

                        <div class="card service-card border-0 shadow-sm p-4">
                            <?php
                            $success = getSuccessMessage();
                            $error = getErrorMessage();
                            $errors = getValidationErrors();

                            if ($success) {
                                echo '<div class="alert alert-success">' . htmlspecialchars($success) . '</div>';
                            }

                            if ($error) {
                                echo '<div class="alert alert-danger">' . htmlspecialchars($error) . '</div>';
                            }

                            if (!empty($errors)) {
                                echo '<div class="alert alert-danger">';
                                foreach ($errors as $err) {
                                    echo '<p class="mb-0">' . htmlspecialchars($err) . '</p>';
                                }
                                echo '</div>';
                            }
                            ?>
                            <form id="contactForm" action="../backend/contact.php" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Full Name *</label>
                                        <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Phone Number *</label>
                                        <input type="tel" name="phone" class="form-control" placeholder="+92 ..." required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Email Address *</label>
                                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Service Interested In</label>
                                        <select name="service_interest" class="form-control">
                                            <option>Property Sale & Purchase</option>
                                            <option>Construction Projects</option>
                                            <option>Interior Design</option>
                                            <option>Builder's Marketing</option>
                                            <option>Rental Services</option>
                                            <option>Consultancy</option>
                                            <option>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Project Details *</label>
                                        <textarea name="message" class="form-control" rows="5" placeholder="Tell us about your project, timeline, budget, and any specific requirements..." required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary w-100 py-3">Send Inquiry</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left">
                        <div class="map-container shadow-sm rounded overflow-hidden" style="height: 500px;">
                            <iframe
                                src="https://www.google.com/maps?q=DHA+Phase+6,+Karachi,+Pakistan&output=embed"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
                        <li><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
                        <li><a href="about.php" class="text-decoration-none text-muted">About</a></li>
                        <li><a href="services.php" class="text-decoration-none text-muted">Services</a></li>
                        <li><a href="projects.php" class="text-decoration-none text-muted">Projects</a></li>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">      function changeProfile() {           alert('Profile change functionality would be implemented here');       }   </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js">
         function changeProfile() {          alert('Profile change functionality would be implemented here');      }  </script>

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

        // Remove client-side form handling - now handled by PHP backend
          function changeProfile() {          alert('Profile change functionality would be implemented here');      }  </script>
</body>
</html>



