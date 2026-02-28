<?php
require_once '../backend/session_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One Stop Associates | Construction & Real Estate Experts</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles.css">
</head>

<body data-theme="light">
    <div id="page-loader" class="page-loader" aria-hidden="true">
        <div class="loader-card" role="status" aria-live="polite">
            <div class="loader-site">
                <div class="loader-crane">
                    <span class="crane-head"></span>
                    <span class="crane-arm"></span>
                    <span class="crane-hook"></span>
                </div>
                <div class="loader-buildings">
                    <span class="bld bld-1"></span>
                    <span class="bld bld-2"></span>
                    <span class="bld bld-3"></span>
                </div>
                <div class="loader-ground"></div>
            </div>
            <p class="loader-text">Building your vision...</p>
        </div>
    </div>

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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link " href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link " href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link " href="projects.php">Projects</a></li>
                    <li class="nav-item"><a class="nav-link " href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">User Dashboard</a></li>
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

    <main id="spa-container">
        
        <div id="home-content" class="spa-page active">
            <section id="hero">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6" data-aos="fade-right">
                            <h1 class="display-4 fw-bold">Your Complete Construction & Real Estate Partner</h1>
                            <p class="lead text-muted my-4">Expertise in Property Sale, Modern Construction, and Project Management. We build structures that define the future.</p>
                            <div class="d-flex gap-3 mt-5">
                                <a href="services.php" class="btn btn-primary">Our Services</a>
                                <a href="contact.php" class="btn btn-outline">Get Consultation</a>
                            </div>
                        </div>
                        <div class="col-lg-6" data-aos="zoom-in">
                            <div class="lottie-container" id="constructionLottie"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section-padding">
                <div class="container">
                    <div class="text-center mb-5">
                        <h2 class="section-title">Core Services</h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6" data-aos="fade-up">
                            <div class="service-card">
                                <i class="fas fa-home fa-2x mb-4 text-warning"></i>
                                <h4>Property Sale & Purchase</h4>
                                <p class="text-muted">Buying or selling assets made easy with our legal and market expertise.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="service-card">
                                <i class="fas fa-building fa-2x mb-4 text-warning"></i>
                                <h4>Construction Projects</h4>
                                <p class="text-muted">Residential, Commercial, and Industrial builds with world-class quality.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="service-card">
                                <i class="fas fa-couch fa-2x mb-4 text-warning"></i>
                                <h4>Interior Design</h4>
                                <p class="text-muted">Transforming spaces with modern aesthetics and practical functionality.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up">
                            <div class="service-card">
                                <i class="fas fa-bullhorn fa-2x mb-4 text-warning"></i>
                                <h4>Builder's Marketing</h4>
                                <p class="text-muted">Strategic promotion for housing societies and large project societies.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="service-card">
                                <i class="fas fa-key fa-2x mb-4 text-warning"></i>
                                <h4>Rental Services</h4>
                                <p class="text-muted">Dedicated rental management for both landlords and premium tenants.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="service-card">
                                <i class="fas fa-user-tie fa-2x mb-4 text-warning"></i>
                                <h4>Consultancy</h4>
                                <p class="text-muted">Professional project management consultancy for streamlined execution.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section-padding bg-alt">
                <div class="container text-center">
                    <h2 class="section-title">Client Feedback</h2>
                    <div class="row mt-5">
                        <div class="col-md-4">
                            <div class="service-card border-0 shadow-sm">
                                <p>"Best construction service in Karachi. Highly professional team!"</p>
                                <h6 class="fw-bold mt-3">- Ahmed Raza</h6>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="service-card border-0 shadow-sm">
                                <p>"Their marketing strategy helped our society grow 2x faster."</p>
                                <h6 class="fw-bold mt-3">- Vision Developers</h6>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="service-card border-0 shadow-sm">
                                <p>"Transparency and quality is what makes them 'One Stop'."</p>
                                <h6 class="fw-bold mt-3">- Mrs. Khan</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section-padding">
                <div class="container">
                    <h2 class="section-title mb-5">Frequently Asked Questions</h2>
                    <div class="accordion shadow-sm" id="faqAccordion">
                        <div class="accordion-item bg-transparent text-main">
                            <h2 class="accordion-header"><button class="accordion-button collapsed bg-alt text-main" type="button" data-bs-toggle="collapse" data-bs-target="#f1">Do you provide free consultation?</button></h2>
                            <div id="f1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes, we provide initial project assessment and consultancy free of charge.</div></div>
                        </div>
                        <div class="accordion-item bg-transparent text-main">
                            <h2 class="accordion-header"><button class="accordion-button collapsed bg-alt text-main" type="button" data-bs-toggle="collapse" data-bs-target="#f2">What cities do you cover?</button></h2>
                            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Currently, we are operating in major cities including Karachi, Lahore, and Islamabad.</div></div>
                        </div>
                        <div class="accordion-item bg-transparent text-main">
                            <h2 class="accordion-header"><button class="accordion-button collapsed bg-alt text-main" type="button" data-bs-toggle="collapse" data-bs-target="#f3">What types of construction projects do you handle?</button></h2>
                            <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">We handle residential, commercial, and industrial construction projects, from small renovations to large-scale developments.</div></div>
                        </div>
                        <div class="accordion-item bg-transparent text-main">
                            <h2 class="accordion-header"><button class="accordion-button collapsed bg-alt text-main" type="button" data-bs-toggle="collapse" data-bs-target="#f4">Do you offer interior design services?</button></h2>
                            <div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes, we provide comprehensive interior design services to transform spaces with modern aesthetics and functionality.</div></div>
                        </div>
                        <div class="accordion-item bg-transparent text-main">
                            <h2 class="accordion-header"><button class="accordion-button collapsed bg-alt text-main" type="button" data-bs-toggle="collapse" data-bs-target="#f5">How do I get started with a project?</button></h2>
                            <div id="f5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Contact us for a free consultation, and we'll guide you through the entire process from planning to completion.</div></div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div id="about-page" class="spa-page container section-padding">
            <h2 class="section-title">About Our Legacy</h2>
            <p class="mt-4">One Stop Associates is a multi-disciplinary firm dedicated to streamlining the construction and real estate lifecycle...</p>
        </div>

        <div id="contact-page" class="spa-page container section-padding">
            <h2 class="section-title">Contact Us</h2>
            <div class="row mt-5">
                <div class="col-lg-4">
                    <div class="card service-card mb-4">
                        <h5>Call Us</h5>
                        <p class="text-muted">+92 332 2193728</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <form class="row g-3">
                        <div class="col-md-6"><input type="text" class="form-control" placeholder="Name"></div>
                        <div class="col-md-6"><input type="email" class="form-control" placeholder="Email"></div>
                        <div class="col-12"><textarea class="form-control" rows="5" placeholder="Your Message"></textarea></div>
                        <div class="col-12"><button type="submit" class="btn btn-primary">Submit</button></div>
                    </form>
                </div>
            </div>
        </div>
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
            <p class="text-center text-muted small">Â© 2026 One Stop Associates. Built for Excellence.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>

    <script>
        AOS.init({ duration: 1000, once: true });

        const loader = document.getElementById('page-loader');
        window.addEventListener('load', () => {
            const minVisibleMs = 2000;
            setTimeout(() => {
                loader.classList.add('is-hiding');
                setTimeout(() => loader.classList.add('is-hidden'), 900);
            }, minVisibleMs);
        });

        function toggleTheme() {
            const body = document.body;
            const target = body.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            body.setAttribute('data-theme', target);
            localStorage.setItem('theme', target);
        }

        const savedTheme = localStorage.getItem('theme') || 'light';
        document.body.setAttribute('data-theme', savedTheme);

        function showPage(pageId) {
            document.querySelectorAll('.spa-page').forEach(p => p.classList.remove('active'));
            document.getElementById(pageId).classList.add('active');
            window.scrollTo(0, 0);
            AOS.refresh();
        }

        lottie.loadAnimation({
            container: document.getElementById('constructionLottie'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: 'https://assets9.lottiefiles.com/packages/lf20_iv4ce99f.json'
        });

        function changeProfile() {
            alert('Profile change functionality would be implemented here');
        }

        function logout() {
            window.location.href = '../backend/auth.php?action=logout';
        }
    </script>
</body>
</html>

