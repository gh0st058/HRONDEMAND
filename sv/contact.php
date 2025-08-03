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
    
    // Validering
    if (empty($name)) {
        $errors['name'] = 'Namn är obligatoriskt';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Ange en giltig e-postadress';
    }
    
    if (empty($message)) {
        $errors['message'] = 'Meddelande är obligatoriskt';
    }
    
    if (empty($errors)) {
        // Spara i databas
        $stmt = $pdo->prepare("INSERT INTO contact_requests (name, email, phone, message, language) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $message, 'sv']);
        
        $success = true;
    }
}
?>

<div class="container my-5">
    <h1 class="mb-4">Kontakta Oss</h1>
    
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="card-title mb-4">Kontakta Oss</h2>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            Tack för ditt meddelande! Vi återkommer inom 24 timmar.
                        </div>
                    <?php else: ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Fullständigt namn *</label>
                                <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">E-postadress *</label>
                                <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Telefonnummer</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Ditt meddelande *</label>
                                <textarea class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>" id="message" name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['message']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Skicka meddelande</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="card-title mb-4">Vårt Kontor</h2>
                    
                    <div class="mb-4">
                        <h5>Huvudkontor</h5>
                        <address>
                            HR On Demand AB<br>
                            Business Park 123<br>
                            111 22 Stockholm<br>
                            Sverige
                        </address>
                    </div>
                    
                    <div class="mb-4">
                        <h5>Kontaktinformation</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <strong>E-post:</strong> <a href="mailto:info@hron-demand.com">info@hron-demand.com</a>
                            </li>
                            <li class="mb-2">
                                <strong>Telefon:</strong> <a href="tel:+46123456789">+46 123 456 789</a>
                            </li>
                            <li class="mb-2">
                                <strong>Support:</strong> <a href="mailto:support@hron-demand.com">support@hron-demand.com</a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="mb-4">
                        <h5>Öppettider</h5>
                        <ul class="list-unstyled">
                            <li>Måndag - Fredag: 08:00 - 18:00</li>
                            <li>Lördag: 10:00 - 14:00</li>
                            <li>Söndag: Stängt</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h5>Följ Oss</h5>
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

<!-- Karta -->
<div class="container-fluid p-0">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d8141.033944833728!2d18.06388876977539!3d59.33499999999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x465f9d86c5590a35%3A0xac5dd727a529fe56!2sStockholm!5e0!3m2!1sen!2sse!4v1620000000000!5m2!1sen!2sse" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>

<?php
require '../includes/footer.php';
?>