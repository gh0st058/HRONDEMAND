<?php
require '../includes/header.php';
require '../includes/db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $company = trim($_POST['company']);
    $phone = trim($_POST['phone']);
    
    // Validering
    if (empty($name)) {
        $errors['name'] = 'Namn krävs';
    }
    
    if (empty($email)) {
        $errors['email'] = 'E-post krävs';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Ange en giltig e-postadress';
    } else {
        // Kontrollera om e-post finns
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = 'E-postadressen är redan registrerad';
        }
    }
    
    if (empty($password)) {
        $errors['password'] = 'Lösenord krävs';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Lösenordet måste vara minst 8 tecken';
    }
    
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Lösenorden matchar inte';
    }
    
    if (empty($errors)) {
        // Hasha lösenord
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Skapa användare
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashed_password]);

        $success = true;
    }
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="card-title text-center mb-4">Skapa Ditt Konto</h1>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <h4 class="alert-heading">Registrering Lyckades!</h4>
                            <p>Ditt konto har skapats. Du kan nu <a href="login.php">logga in</a> för att komma åt din kundportal.</p>
                            <hr>
                            <p class="mb-0">Vi har skickat ett bekräftelsemail till din adress med vidare instruktioner.</p>
                        </div>
                    <?php else: ?>
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Fullständigt namn *</label>
                                        <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                        <?php if (isset($errors['name'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">E-postadress *</label>
                                        <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                        <?php if (isset($errors['email'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Lösenord *</label>
                                        <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" id="password" name="password" required>
                                        <?php if (isset($errors['password'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['password']; ?></div>
                                        <?php endif; ?>
                                        <div class="form-text">Minst 8 tecken</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Bekräfta lösenord *</label>
                                        <input type="password" class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>" id="confirm_password" name="confirm_password" required>
                                        <?php if (isset($errors['confirm_password'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['confirm_password']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="company" class="form-label">Företagsnamn</label>
                                        <input type="text" class="form-control" id="company" name="company" value="<?php echo htmlspecialchars($_POST['company'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Telefonnummer</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" id="terms" required>
                                        <label class="form-check-label" for="terms">
                                            Jag godkänner <a href="#">Användarvillkoren</a> och <a href="#">Integritetspolicyn</a>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg">Skapa Konto</button>
                                    </div>
                                </div>
                                
                                <div class="col-12 text-center mt-3">
                                    <p>Har du redan ett konto? <a href="login.php">Logga in</a></p>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require '../includes/footer.php';
?>