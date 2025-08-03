<?php
declare(strict_types=1);

// 1. Load configuration first
require_once __DIR__.'/config.php';

// 2. Proper session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle language change
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    // Redirect to same page without lang parameter to avoid resubmission
    $currentUrl = strtok($_SERVER['REQUEST_URI'], '?');
    header('Location: '.$currentUrl);
    exit();
}

// 3. Set defaults
$pageTitle = $pageTitle ?? 'Home';
$currentLang = $_SESSION['lang'] ?? 'en';
$basePath = defined('BASE_URL') ? BASE_URL : '/';

// 4. Validate paths
$logoPath = $basePath.'assets/images/logo.png';
$cssPath = $basePath.'assets/css/style.css';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR On Demand - <?= htmlspecialchars($pageTitle) ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link href="<?= htmlspecialchars($cssPath) ?>" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" href="<?= htmlspecialchars($logoPath) ?>">
</head>
<body>
    <header class="bg-white shadow-sm sticky-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <a class="navbar-brand" href="<?= htmlspecialchars($basePath) ?>">
                        <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo" height="40">
                    </a>
                    
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarContent">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= htmlspecialchars($basePath) ?>index.php">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= htmlspecialchars($basePath) ?>services.php">Services</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= htmlspecialchars($basePath) ?>about.php">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= htmlspecialchars($basePath) ?>contact.php">Contact</a>
                            </li>
                        </ul>
                        
                        <div class="d-flex">
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?= strtoupper($currentLang) ?>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
                                    <li><a class="dropdown-item" href="?lang=en">English</a></li>
                                    <li><a class="dropdown-item" href="?lang=sv">Svenska</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    
    <main class="flex-shrink-0">