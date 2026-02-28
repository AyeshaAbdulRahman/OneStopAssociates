<?php
require_once '../backend/session_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | One Stop Associates</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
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
                    <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link " href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link " href="projects.php">Projects</a></li>
                    <li class="nav-item"><a class="nav-link " href="contact.php">Contact</a></li>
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
                    <h1 class="section-title">About One Stop Associates</h1>
                    <p class="lead text-muted">Building Dreams, Creating Futures - Your Trusted Partner in Construction & Real Estate</p>
                </div>

                <div class="row align-items-center g-5">
                    <div class="col-lg-6" data-aos="fade-right">
                        <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80" class="about-story-image" alt="Construction project overview">
                    </div>
                    <div class="col-lg-6" data-aos="fade-left">
                        <h2 class="section-title mb-4">Our Story</h2>
                        <p class="text-muted mb-4">Founded in 2009, One Stop Associates has been at the forefront of Pakistan's construction and real estate industry. What started as a small architectural firm has evolved into a comprehensive "One Stop" solution provider, offering end-to-end services from conceptualization to completion.</p>
                        <p class="text-muted mb-4">With over 15 years of experience and a portfolio of more than 500 successful projects, we have established ourselves as Pakistan's leading firm for integrated construction and real estate solutions. Our commitment to quality, innovation, and client satisfaction has made us the preferred choice for residential, commercial, and industrial developments across Karachi, Lahore, and Islamabad.</p>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="text-center">
                                    <h3 class="text-warning fw-bold"><span class="count-number" data-target="500">0</span>+</h3>
                                    <p class="text-muted small">Projects Completed</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center">
                                    <h3 class="text-warning fw-bold"><span class="count-number" data-target="15">0</span>+</h3>
                                    <p class="text-muted small">Years Experience</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding bg-alt">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h2 class="section-title">Why Choose Us</h2>
                    <p class="lead text-muted">What sets One Stop Associates apart from the competition</p>
                </div>

                <div class="row g-4">
                    <div class="col-lg-3 col-md-6" data-aos="fade-up">
                        <div class="service-card text-center h-100">
                            <i class="fas fa-award fa-3x mb-4 text-warning"></i>
                            <h4>Excellence</h4>
                            <p class="text-muted">Award-winning quality in every project we undertake, recognized by industry leaders.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-card text-center h-100">
                            <i class="fas fa-clock fa-3x mb-4 text-warning"></i>
                            <h4>Timely Delivery</h4>
                            <p class="text-muted">We respect your time and consistently deliver projects on schedule without compromise.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-card text-center h-100">
                            <i class="fas fa-handshake fa-3x mb-4 text-warning"></i>
                            <h4>Trust & Integrity</h4>
                            <p class="text-muted">Building lasting relationships through transparency, honesty, and ethical practices.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-card text-center h-100">
                            <i class="fas fa-lightbulb fa-3x mb-4 text-warning"></i>
                            <h4>Innovation</h4>
                            <p class="text-muted">Embracing cutting-edge technology and modern construction methodologies.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h2 class="section-title">Our Leadership Team</h2>
                    <p class="lead text-muted">Meet the visionaries driving One Stop Associates forward</p>
                </div>

                <div class="row g-4">
                    <div class="col-lg-3 col-md-6" data-aos="fade-up">
                        <div class="service-card text-center">
                            <div class="mb-3">
                                <i class="fas fa-user-tie fa-4x text-warning"></i>
                            </div>
                            <h5 class="fw-bold">Ahmed Raza</h5>
                            <p class="text-muted">Founder & CEO</p>
                            <p class="small">Visionary leader with 18+ years in real estate and construction, driving innovation and excellence.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-card text-center">
                            <div class="mb-3">
                                <i class="fas fa-user-tie fa-4x text-warning"></i>
                            </div>
                            <h5 class="fw-bold">Sara Khan</h5>
                            <p class="text-muted">Chief Operations Officer</p>
                            <p class="small">Strategic operations expert ensuring seamless project execution and client satisfaction.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-card text-center">
                            <div class="mb-3">
                                <i class="fas fa-user-tie fa-4x text-warning"></i>
                            </div>
                            <h5 class="fw-bold">Ali Hassan</h5>
                            <p class="text-muted">Head of Marketing</p>
                            <p class="small">Digital marketing strategist specializing in real estate promotion and brand development.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-card text-center">
                            <div class="mb-3">
                                <i class="fas fa-user-tie fa-4x text-warning"></i>
                            </div>
                            <h5 class="fw-bold">Fatima Ahmed</h5>
                            <p class="text-muted">Design Director</p>
                            <p class="small">Award-winning interior designer creating spaces that blend functionality with aesthetics.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up">
                        <div class="service-card text-center">
                            <div class="mb-3">
                                <i class="fas fa-user-tie fa-4x text-warning"></i>
                            </div>
                            <h5 class="fw-bold">Hassan Ali</h5>
                            <p class="text-muted">Technical Director</p>
                            <p class="small">Engineering expert overseeing technical excellence and quality assurance across all projects.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-card text-center">
                            <div class="mb-3">
                                <i class="fas fa-user-tie fa-4x text-warning"></i>
                            </div>
                            <h5 class="fw-bold">Zara Iqbal</h5>
                            <p class="text-muted">Business Development Manager</p>
                            <p class="small">Relationship builder expanding our network and bringing new opportunities to the team.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-card text-center">
                            <div class="mb-3">
                                <i class="fas fa-user-tie fa-4x text-warning"></i>
                            </div>
                            <h5 class="fw-bold">Omar Farooq</h5>
                            <p class="text-muted">Project Manager</p>
                            <p class="small">Experienced project coordinator ensuring timelines, budgets, and quality standards are met.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-card text-center">
                            <div class="mb-3">
                                <i class="fas fa-user-tie fa-4x text-warning"></i>
                            </div>
                            <h5 class="fw-bold">Ayesha Malik</h5>
                            <p class="text-muted">Client Relations Manager</p>
                            <p class="small">Dedicated to providing exceptional customer service and building lasting client relationships.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding bg-alt">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h2 class="section-title">Our Values</h2>
                    <p class="lead text-muted">The principles that guide everything we do</p>
                </div>

                <div class="row g-4 justify-content-center">
                    <div class="col-lg-4" data-aos="fade-up">
                        <div class="service-card text-center border-0 shadow-sm">
                            <h4 class="text-warning fw-bold mb-3">Quality First</h4>
                            <p class="text-muted">We never compromise on quality. Every project reflects our commitment to excellence and attention to detail.</p>
                        </div>
                    </div>
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-card text-center border-0 shadow-sm">
                            <h4 class="text-warning fw-bold mb-3">Client-Centric</h4>
                            <p class="text-muted">Your satisfaction is our success. We listen, understand, and deliver solutions tailored to your needs.</p>
                        </div>
                    </div>
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-card text-center border-0 shadow-sm">
                            <h4 class="text-warning fw-bold mb-3">Innovation</h4>
                            <p class="text-muted">We embrace new technologies and methodologies to deliver cutting-edge solutions for modern challenges.</p>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">       function changeProfile() {           alert('Profile change functionality would be implemented here');       }   </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js">       function changeProfile() {           alert('Profile change functionality would be implemented here');       }   </script>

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

        const counters = document.querySelectorAll('.count-number');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'), 10);
            const duration = 1600;
            const start = performance.now();

            function update(now) {
                const progress = Math.min((now - start) / duration, 1);
                const value = Math.floor(progress * target);
                counter.textContent = value.toString();
                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    counter.textContent = target.toString();
                }
            }

            requestAnimationFrame(update);
        });
           function changeProfile() {           alert('Profile change functionality would be implemented here');       }   </script>
</body>
</html>



