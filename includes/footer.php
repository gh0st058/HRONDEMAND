<?php
// Get the current language
$currentLang = $_SESSION['lang'] ?? 'en';
$basePath = defined('BASE_URL') ? BASE_URL : '/HRDemand/';
?>

<footer class="bg-dark text-white py-5 mt-auto">
   <div class="container">
    <div class="row g-4">
        <!-- Company Info -->
        <div class="col-lg-4">
            <img src="<?= BASE_URL ?>assets/images/logo.png" alt="HR On Demand" height="40" class="mb-3">
            <p class="mb-3">Your trusted HR partner providing flexible, professional human resources solutions tailored to your business needs.</p>
            <div class="social-icons">
                <a href="https://linkedin.com/company/hr-on-demand" class="text-white me-3" target="_blank"><i class="bi bi-linkedin"></i></a>
                <a href="https://facebook.com/hrondemand" class="text-white me-3" target="_blank"><i class="bi bi-facebook"></i></a>
                <a href="https://twitter.com/hrondemand" class="text-white me-3" target="_blank"><i class="bi bi-twitter-x"></i></a>
                <a href="https://instagram.com/hrondemand" class="text-white" target="_blank"><i class="bi bi-instagram"></i></a>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="col-lg-2 col-md-4">
            <h5 class="mb-4">Quick Links</h5>
            <ul class="list-unstyled">
                <li class="mb-2"><a href="<?= BASE_URL ?>index.php" class="text-white text-decoration-none">Home</a></li>
                <li class="mb-2"><a href="<?= BASE_URL ?>services.php" class="text-white text-decoration-none">Services</a></li>
                <li class="mb-2"><a href="<?= BASE_URL ?>about.php" class="text-white text-decoration-none">About Us</a></li>
                <li class="mb-2"><a href="<?= BASE_URL ?>contact.php" class="text-white text-decoration-none">Contact</a></li>
                <li class="mb-2"><a href="<?= BASE_URL ?>login.php" class="text-white text-decoration-none">Client Login</a></li>
            </ul>
        </div>

        <!-- Services -->
        <div class="col-lg-2 col-md-4">
            <h5 class="mb-4">Services</h5>
            <ul class="list-unstyled">
                <li class="mb-2"><a href="<?= BASE_URL ?>services.php#recruitment" class="text-white text-decoration-none">Recruitment</a></li>
                <li class="mb-2"><a href="<?= BASE_URL ?>services.php#payroll" class="text-white text-decoration-none">Payroll</a></li>
                <li class="mb-2"><a href="<?= BASE_URL ?>services.php#training" class="text-white text-decoration-none">Training</a></li>
                <li class="mb-2"><a href="<?= BASE_URL ?>services.php#compliance" class="text-white text-decoration-none">Compliance</a></li>
            </ul>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-4 col-md-4">
            <h5 class="mb-4">Contact Us</h5>
            <ul class="list-unstyled">
                <li class="mb-3">
                    <i class="bi bi-geo-alt-fill me-2"></i>
                    Business Park 123, 111 22 Stockholm, Sweden
                </li>
                <li class="mb-3">
                    <i class="bi bi-telephone-fill me-2"></i>
                    <a href="tel:+46123456789" class="text-white text-decoration-none">+46 123 456 789</a>
                </li>
                <li class="mb-3">
                    <i class="bi bi-envelope-fill me-2"></i>
                    <a href="mailto:info@hron-demand.com" class="text-white text-decoration-none">info@hron-demand.com</a>
                </li>
                <li>
                    <i class="bi bi-clock-fill me-2"></i>
                    Mon-Fri: 8:00 AM - 6:00 PM
                </li>
            </ul>
        </div>
    </div>

    <hr class="my-4 bg-secondary">

    <div class="row">
        <div class="col-md-6 text-center text-md-start">
            <p class="mb-0">&copy; <?= date('Y') ?> HR On Demand. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
            <ul class="list-inline mb-0">
                <li class="list-inline-item"><a href="<?= BASE_URL ?>privacy.php" class="text-white text-decoration-none">Privacy Policy</a></li>
                <li class="list-inline-item mx-2">•</li>
                <li class="list-inline-item"><a href="<?= BASE_URL ?>terms.php" class="text-white text-decoration-none">Terms of Service</a></li>
                <li class="list-inline-item mx-2">•</li>
                <li class="list-inline-item"><a href="<?= BASE_URL ?>sitemap.php" class="text-white text-decoration-none">Sitemap</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="<?= BASE_URL ?>assets/js/main.js"></script>

</body>
</html>