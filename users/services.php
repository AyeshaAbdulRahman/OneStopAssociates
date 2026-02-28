<?php
require_once '../backend/session_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | One Stop Associates</title>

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
                    <li class="nav-item"><a class="nav-link active" href="services.php">Services</a></li>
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
        <section class="services-hero">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7" data-aos="fade-right">
                        <p class="services-eyebrow">Construction and Property</p>
                        <h2 class="services-title">Our Specialized Services</h2>
                        <p class="text-muted">From site planning to handover, we deliver reliable, transparent, and modern construction and property solutions tailored to your goals.</p>
                        <div class="d-flex gap-3 mt-4 flex-wrap">
                            <a href="contact.php" class="btn btn-primary">Book Consultation</a>
                            <a href="projects.php" class="btn btn-outline">View Projects</a>
                        </div>
                    </div>
                    <div class="col-lg-5" data-aos="fade-left">
                        <div class="services-hero-card">
                            <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80" alt="Construction site planning" class="services-hero-image">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h3 class="section-title">Core Services in Detail</h3>
                    <p class="text-muted">We focus on quality, documentation, and on-time delivery for every project.</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-6" data-aos="fade-up">
                        <div class="service-detail-card">
                            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80" alt="Property sale and purchase" class="service-detail-image">
                            <div class="service-detail-body">
                                <h4>Property Sale and Purchase</h4>
                                <p class="text-muted">Verified listings, legal checks, pricing analysis, and negotiation support so you buy or sell with confidence.</p>
                                <ul class="service-points">
                                    <li>Market valuation and feasibility</li>
                                    <li>Ownership and documentation verification</li>
                                    <li>Deal structuring and smooth transfer</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-detail-card">
                            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80" alt="Construction project management" class="service-detail-image">
                            <div class="service-detail-body">
                                <h4>Construction Projects</h4>
                                <p class="text-muted">Residential, commercial, and industrial builds managed by experienced engineers and site teams.</p>
                                <ul class="service-points">
                                    <li>Planning, budgeting, and scheduling</li>
                                    <li>Quality control and safety compliance</li>
                                    <li>On-site supervision and reporting</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-detail-card">
                            <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1200&q=80" alt="Interior design and finishing" class="service-detail-image">
                            <div class="service-detail-body">
                                <h4>Interior Design and Finishing</h4>
                                <p class="text-muted">Modern interior planning with optimized layouts, premium finishes, and functional aesthetics.</p>
                                <ul class="service-points">
                                    <li>Concept design and 3D visualization</li>
                                    <li>Material and lighting selection</li>
                                    <li>Final detailing and handover</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-detail-card">
                            <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1200&q=80" alt="Builder marketing" class="service-detail-image">
                            <div class="service-detail-body">
                                <h4>Builder Marketing and Promotion</h4>
                                <p class="text-muted">Targeted campaigns and branding strategies for housing societies and development projects.</p>
                                <ul class="service-points">
                                    <li>Branding and launch strategy</li>
                                    <li>Digital and on-ground promotion</li>
                                    <li>Lead management and reporting</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="service-detail-card">
                            <img src="https://images.unsplash.com/photo-1449844908441-8829872d2607?auto=format&fit=crop&w=1200&q=80" alt="Rental services" class="service-detail-image">
                            <div class="service-detail-body">
                                <h4>Rental Services</h4>
                                <p class="text-muted">Tenant screening, leasing support, and rent management for residential and commercial properties.</p>
                                <ul class="service-points">
                                    <li>Tenant verification and onboarding</li>
                                    <li>Lease drafting and renewals</li>
                                    <li>Ongoing rental support</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
                        <div class="service-detail-card">
                            <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80" alt="Consultancy services" class="service-detail-image">
                            <div class="service-detail-body">
                                <h4>Consultancy and Project Advisory</h4>
                                <p class="text-muted">End-to-end advisory for feasibility, approvals, and optimized execution strategies.</p>
                                <ul class="service-points">
                                    <li>Feasibility and risk assessment</li>
                                    <li>Budget optimization</li>
                                    <li>Vendor and contractor selection</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding bg-alt">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h3 class="section-title">Additional Related Services</h3>
                    <p class="text-muted">Complete support for property owners, investors, and developers.</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6" data-aos="zoom-in">
                        <div class="service-card service-mini">
                            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80" alt="Site inspection" class="service-mini-image">
                            <h5>Site Inspection</h5>
                            <p class="text-muted">Structural checks, measurements, and on-site guidance.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                        <div class="service-card service-mini">
                            <img src="https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1200&q=80" alt="Renovation service" class="service-mini-image">
                            <h5>Renovation and Remodeling</h5>
                            <p class="text-muted">Upgrade kitchens, living spaces, and commercial interiors.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                        <div class="service-card service-mini">
                            <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1200&q=80" alt="Property management" class="service-mini-image">
                            <h5>Property Management</h5>
                            <p class="text-muted">Maintenance coordination and tenant support.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                        <div class="service-card service-mini">
                            <img src="https://images.unsplash.com/photo-1454165205744-3b78555e5572?auto=format&fit=crop&w=1200&q=80" alt="Legal documentation" class="service-mini-image">
                            <h5>Legal Documentation</h5>
                            <p class="text-muted">Property file verification and compliance checks.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="services-footer">
            <div class="container">
                <div class="services-footer-card" data-aos="fade-up">
                    <div>
                        <h4>Ready to start your project?</h4>
                        <p class="text-muted">Share your requirements and get a tailored plan with timelines and budget.</p>
                    </div>
                    <a href="contact.php" class="btn btn-primary">Get a Free Quote</a>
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



