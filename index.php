<?php
require 'includes/config.php';
require 'includes/language.php';

// Redirect to selected language
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = in_array($_GET['lang'], ['en', 'sv']) ? $_GET['lang'] : 'en';
    header('Location: ' . $_SESSION['lang'] . '/index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR On Demand - Select Language</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .language-selector {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }
        .language-card {
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
            background: white;
            max-width: 500px;
            width: 100%;
        }
        .language-card img {
            height: 100px;
            margin-bottom: 2rem;
        }
        .language-btn {
            margin: 0.5rem;
            min-width: 120px;
        }
        .btn-primary {
            background-color: #2a5a8a;
            border-color: #2a5a8a;
        }
        .btn-primary:hover {
            background-color: #1e4a75;
            border-color: #1e4a75;
        }
    </style>
</head>
<body>
    <div class="language-selector">
        <div class="language-card">
            <img src="assets/images/logo.png" alt="HR On Demand">
            <h1 class="mb-4">Select Your Language</h1>
            <div class="d-flex justify-content-center flex-wrap">
                <a href="en/index.php" class="btn btn-primary btn-lg language-btn">English</a>
                <a href="sv/index.php" class="btn btn-primary btn-lg language-btn">Svenska</a>
            </div>
        </div>
    </div>
</body>
</html>