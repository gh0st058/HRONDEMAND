<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
require '../includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section bg-primary text-white py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Your HR Partner. On Demand</h1>
                <p class="lead mb-4">Professional HR services when you need them, without the overhead of a full-time department. We provide flexible, scalable HR solutions tailored to your business needs.</p>
                <div class="d-flex gap-3">
                    <a href="contact.php" class="btn btn-light btn-lg">Get Started</a>
                    <a href="services.php" class="btn btn-outline-light btn-lg">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="../assets/images/hr-team.jpg" alt="HR Team" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</div>

<!-- Services Overview -->
<div class="container my-5">
    <h2 class="text-center mb-5">Our Core Services</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                        </svg>
                    </div>
                    <h3 class="card-title">Recruitment</h3>
                    <p class="card-text">End-to-end recruitment solutions from job posting to onboarding. We find the right talent for your organization.</p>
                    <a href="services.php#recruitment" class="btn btn-outline-primary mt-3">Details</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4V.5zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2zm-5.146-5.146-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708.708z"/>
                        </svg>
                    </div>
                    <h3 class="card-title">Payroll Services</h3>
                    <p class="card-text">Accurate and compliant payroll processing. We handle all calculations, taxes, and filings for you.</p>
                    <a href="services.php#payroll" class="btn btn-outline-primary mt-3">Details</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zM7 6.5C7 7.328 6.552 8 6 8s-1-.672-1-1.5S5.448 5 6 5s1 .672 1 1.5zM4.285 9.567a.5.5 0 0 1 .683.183A3.498 3.498 0 0 0 8 11.5a3.498 3.498 0 0 0 3.032-1.75.5.5 0 1 1 .866.5A4.498 4.498 0 0 1 8 12.5a4.498 4.498 0 0 1-3.898-2.25.5.5 0 0 1 .183-.683zM10 8c-.552 0-1-.672-1-1.5S9.448 5 10 5s1 .672 1 1.5S10.552 8 10 8z"/>
                        </svg>
                    </div>
                    <h3 class="card-title">Training & Development</h3>
                    <p class="card-text">Customized training programs to upskill your workforce in leadership, compliance, and technical skills.</p>
                    <a href="services.php#training" class="btn btn-outline-primary mt-3">Details</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials -->
<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5">What Our Clients Say</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3 text-warning">
                            ★ ★ ★ ★ ★
                        </div>
                        <p class="card-text">"HR On Demand transformed our HR operations. Their payroll services saved us 20 hours per month!"</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="../assets/images/client1.jpg" alt="Client" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="mb-0">Sarah Johnson</h6>
                                <small class="text-muted">CEO, TechStart Inc.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3 text-warning">
                            ★ ★ ★ ★ ★
                        </div>
                        <p class="card-text">"The recruitment team found us perfect candidates in half the time it usually takes. Highly recommended!"</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="../assets/images/client2.jpg" alt="Client" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="mb-0">Michael Chen</h6>
                                <small class="text-muted">HR Director, RetailCorp</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3 text-warning">
                            ★ ★ ★ ★ ★
                        </div>
                        <p class="card-text">"Their compliance training kept us audit-ready and saved us from potential fines. Professional service throughout."</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="../assets/images/client3.jpg" alt="Client" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="mb-0">Emma Rodriguez</h6>
                                <small class="text-muted">COO, HealthPlus</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h2 class="mb-4">Ready to Transform Your HR Operations?</h2>
        <p class="lead mb-4">Get started with our expert HR services today.</p>
        <a href="contact.php" class="btn btn-light btn-lg px-4 me-2">Contact Us</a>
        <a href="tel:+46123456789" class="btn btn-outline-light btn-lg px-4">Call Now</a>
    </div>
</div>

<?php
require '../includes/footer.php';
?>