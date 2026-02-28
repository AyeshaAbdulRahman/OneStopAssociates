<?php
require_once '../backend/session_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | One Stop Associates</title>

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
                    <li class="nav-item"><a class="nav-link " href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link " href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link active" href="projects.php">Projects</a></li>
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
        <section class="projects-hero">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7" data-aos="fade-right">
                        <p class="services-eyebrow">Our Portfolio</p>
                        <h2 class="projects-title">Projects Delivered in Karachi and Beyond</h2>
                        <p class="text-muted">From premium villas to commercial build-outs, we deliver projects with strong engineering, clear documentation, and on-time execution.</p>
                        <div class="d-flex gap-3 mt-4 flex-wrap">
                            <a href="contact.php" class="btn btn-primary">Start a Project</a>
                            <a href="services.php" class="btn btn-outline">View Services</a>
                        </div>
                    </div>
                    <div class="col-lg-5" data-aos="fade-left">
                        <div class="projects-hero-card">
                            <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80" alt="Construction project overview" class="projects-hero-image">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h3 class="section-title">Featured Projects</h3>
                    <p class="text-muted">A selection of our most recent construction and real estate work.</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="project-card">
                            <img src="https://images.unsplash.com/photo-1449844908441-8829872d2607?auto=format&fit=crop&w=1200&q=80" alt="DHA Phase 6 villa" class="project-image">
                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="project-tag">Residential</span>
                                    <span class="project-location">Karachi • DHA Phase 6</span>
                                </div>
                                <h5>DHA Phase 6 Modern Villa</h5>
                                <p class="text-muted">Premium 1 Kanal residence with smart layouts, landscaped outdoor space, and custom finishes.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="project-card">
                            <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1200&q=80" alt="Clifton commercial plaza" class="project-image">
                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="project-tag">Commercial</span>
                                    <span class="project-location">Karachi • Clifton</span>
                                </div>
                                <h5>Clifton Business Plaza</h5>
                                <p class="text-muted">Multi-storey commercial plaza with retail frontage, office suites, and parking management.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="project-card">
                            <img src="https://images.unsplash.com/photo-1502005097973-6a7082348e28?auto=format&fit=crop&w=1200&q=80" alt="Gulshan apartment project" class="project-image">
                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="project-tag">Residential</span>
                                    <span class="project-location">Karachi • Gulshan-e-Iqbal</span>
                                </div>
                                <h5>Gulshan-e-Iqbal Apartments</h5>
                                <p class="text-muted">Smart apartment block with optimized ventilation, parking access, and family-friendly amenities.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="project-card">
                            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80" alt="Industrial warehouse development" class="project-image">
                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="project-tag">Industrial</span>
                                    <span class="project-location">Karachi • Korangi</span>
                                </div>
                                <h5>Korangi Industrial Warehouse</h5>
                                <p class="text-muted">High-clearance warehouse with loading bays, safety compliance, and power optimization.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="project-card">
                            <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1200&q=80" alt="North Nazimabad renovation" class="project-image">
                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="project-tag">Renovation</span>
                                    <span class="project-location">Karachi • North Nazimabad</span>
                                </div>
                                <h5>North Nazimabad Renovation</h5>
                                <p class="text-muted">Full home remodel with modern kitchens, updated bathrooms, and energy-efficient lighting.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                        <div class="project-card">
                            <img src="https://images.unsplash.com/photo-1503389152951-9f343605f61d?auto=format&fit=crop&w=1200&q=80" alt="Bahria Town Karachi construction" class="project-image">
                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="project-tag">Construction</span>
                                    <span class="project-location">Bahria Town Karachi</span>
                                </div>
                                <h5>Bahria Town Karachi Residence</h5>
                                <p class="text-muted">On-going luxury residence build with premium exterior facade and structural quality control.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding bg-alt">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h3 class="section-title">Karachi Project Highlights</h3>
                    <p class="text-muted">Trusted by homeowners, investors, and businesses across Karachi.</p>
                </div>
                <div id="karachiProjectsCarousel" class="carousel slide project-carousel" data-bs-ride="carousel" data-aos="zoom-in">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="project-mini">
                                <img src="https://images.unsplash.com/photo-1502005097973-6a7082348e28?auto=format&fit=crop&w=1200&q=80" alt="Karachi coastal residence" class="project-mini-image">
                                <h6>Seaside Family Home</h6>
                                <p class="text-muted small">Karachi • DHA Phase 8</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="project-mini">
                                <img src="https://images.unsplash.com/photo-1489515217757-5fd1be406fef?auto=format&fit=crop&w=1200&q=80" alt="Karachi commercial fit-out" class="project-mini-image">
                                <h6>Shahrah-e-Faisal Fit-out</h6>
                                <p class="text-muted small">Karachi • Commercial</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="project-mini">
                                <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1200&q=80" alt="Karachi retail plaza" class="project-mini-image">
                                <h6>Gulistan-e-Johar Retail Hub</h6>
                                <p class="text-muted small">Karachi • Retail</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="project-mini">
                                <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80" alt="Karachi industrial project" class="project-mini-image">
                                <h6>Port Area Warehouse</h6>
                                <p class="text-muted small">Karachi • Industrial</p>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#karachiProjectsCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#karachiProjectsCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>

        <section class="projects-footer">
            <div class="container">
                <div class="projects-footer-card" data-aos="fade-up">
                    <div>
                        <h4>Ready to build in Karachi?</h4>
                        <p class="text-muted">Share your timeline and budget and we will propose a complete project plan.</p>
                    </div>
                    <a href="contact.php" class="btn btn-primary">Get Project Plan</a>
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
           function changeProfile() {           alert('Profile change functionality would be implemented here');       }   </script>
</body>
</html>



