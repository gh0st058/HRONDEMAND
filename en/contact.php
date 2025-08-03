<?php
require '../includes/header.php';
require '../includes/db.php';

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);
    
    // Validation
    if (empty($name)) {
        $errors['name'] = 'Name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email';
    }
    
    if (empty($message)) {
        $errors['message'] = 'Message is required';
    }
    
    if (empty($errors)) {
        // Save to database
        $stmt = $pdo->prepare("INSERT INTO contact_requests (name, email, phone, message, language) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $message, 'en']);
        
        $success = true;
    }
}
?>

<div class="container my-5">
    <h1 class="mb-4">Contact Us</h1>
    
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">Get in Touch</h2>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            Thank you for your message! We'll get back to you within 24 hours.
                        </div>
                    <?php else: ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Your Message *</label>
                                <textarea class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>" id="message" name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['message']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title mb-4">Our Office</h2>
                    
                    <div class="mb-4">
                        <h5>Headquarters</h5>
                        <address>
                            HR On Demand AB<br>
                            Business Park 123<br>
                            111 22 Stockholm<br>
                            Sweden
                        </address>
                    </div>
                    
                    <div class="mb-4">
                        <h5>Contact Information</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <strong>Email:</strong> <a href="mailto:info@hron-demand.com">info@hron-demand.com</a>
                            </li>
                            <li class="mb-2">
                                <strong>Phone:</strong> <a href="tel:+46123456789">+46 123 456 789</a>
                            </li>
                            <li class="mb-2">
                                <strong>Support:</strong> <a href="mailto:support@hron-demand.com">support@hron-demand.com</a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="mb-4">
                        <h5>Business Hours</h5>
                        <ul class="list-unstyled">
                            <li>Monday - Friday: 8:00 AM to 6:00 PM</li>
                            <li>Saturday: 10:00 AM to 2:00 PM</li>
                            <li>Sunday: Closed</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h5>Follow Us</h5>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-primary"><i class="bi bi-linkedin" style="font-size: 1.5rem;"></i></a>
                            <a href="#" class="text-primary"><i class="bi bi-facebook" style="font-size: 1.5rem;"></i></a>
                            <a href="#" class="text-primary"><i class="bi bi-twitter" style="font-size: 1.5rem;"></i></a>
                            <a href="#" class="text-primary"><i class="bi bi-instagram" style="font-size: 1.5rem;"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="container-fluid p-0">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d8141.033944833728!2d18.06388876977539!3d59.33499999999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x465f9d86c5590a35%3A0xac5dd727a529fe56!2sStockholm!5e0!3m2!1sen!2sse!4v1620000000000!5m2!1sen!2sse" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>

<?php
require '../includes/footer.php';
?>