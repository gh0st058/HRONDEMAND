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
                <h1 class="display-4 fw-bold mb-4">Din HR-partner. När du behöver oss</h1>
                <p class="lead mb-4">Professionella HR-tjänster när du behöver dem, utan kostnaden för en heltidsavdelning. Vi erbjuder flexibla, skalbara HR-lösningar skräddarsydda för dina behov.</p>
                <div class="d-flex gap-3">
                    <a href="contact.php" class="btn btn-light btn-lg">Kom igång</a>
                    <a href="services.php" class="btn btn-outline-light btn-lg">Läs mer</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="../assets/images/hr-team.jpg" alt="HR-team" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</div>

<!-- Tjänsteöversikt -->
<div class="container my-5">
    <h2 class="text-center mb-5">Våra Kärntjänster</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                        </svg>
                    </div>
                    <h3 class="card-title">Rekrytering</h3>
                    <p class="card-text">Helhetslösningar för rekrytering från annonsering till onboarding. Vi hittar rätt talang till din organisation.</p>
                    <a href="services.php#recruitment" class="btn btn-outline-primary mt-3">Detaljer</a>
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
                    <h3 class="card-title">Lönehantering</h3>
                    <p class="card-text">Korrekt och regelrätt lönehantering. Vi hanterar alla beräkningar, skatter och deklarationer åt dig.</p>
                    <a href="services.php#payroll" class="btn btn-outline-primary mt-3">Detaljer</a>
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
                    <h3 class="card-title">Utbildning & Utveckling</h3>
                    <p class="card-text">Skräddarsydda utbildningsprogram för att utveckla din personal inom ledarskap, compliance och tekniska färdigheter.</p>
                    <a href="services.php#training" class="btn btn-outline-primary mt-3">Detaljer</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kundberättelser -->
<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5">Vad Våra Kunder Säger</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3 text-warning">
                            ★ ★ ★ ★ ★
                        </div>
                        <p class="card-text">"HR On Demand förvandlade vår HR-verksamhet. Deras lönetjänster sparade oss 20 timmar i månaden!"</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="../assets/images/client1.jpg" alt="Kund" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="mb-0">Sarah Johnson</h6>
                                <small class="text-muted">VD, TechStart Inc.</small>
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
                        <p class="card-text">"Rekryteringsteamet hittade perfekta kandidater på hälften av tiden det brukar ta. Starkt rekommenderat!"</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="../assets/images/client2.jpg" alt="Kund" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="mb-0">Michael Chen</h6>
                                <small class="text-muted">HR-chef, RetailCorp</small>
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
                        <p class="card-text">"Deras compliance-utbildning höll oss redo för revision och räddade oss från potentiella böter. Professionell service genomgående."</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="../assets/images/client3.jpg" alt="Kund" class="rounded-circle me-3" width="50">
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

<!-- Uppmaning till handling -->
<div class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h2 class="mb-4">Redo att Förändra Din HR-verksamhet?</h2>
        <p class="lead mb-4">Kom igång med våra expert-HR-tjänster idag.</p>
        <a href="contact.php" class="btn btn-light btn-lg px-4 me-2">Kontakta Oss</a>
        <a href="tel:+46123456789" class="btn btn-outline-light btn-lg px-4">Ring Nu</a>
    </div>
</div>

<?php
require '../includes/footer.php';
?>