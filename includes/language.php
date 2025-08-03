<?php
require 'config.php';

// Set default language to English if not set
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

// Handle language switch
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = in_array($_GET['lang'], ['en', 'sv']) ? $_GET['lang'] : 'en';
    header('Location: ' . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

function translate($key) {
    $translations = [
        'en' => [
            'home' => 'Home',
            'services' => 'Services',
            'about' => 'About Us',
            'contact' => 'Contact',
            'login' => 'Login',
            'register' => 'Register',
            'hero_title' => 'Your HR Partner. On Demand',
            'hero_text' => 'Professional HR services when you need them, without the overhead of a full-time department.',
            'get_started' => 'Get Started',
            'learn_more' => 'Learn More',
            'contact_us' => 'Contact Us',
            'full_name' => 'Full Name',
            'email' => 'Email Address',
            'phone' => 'Phone Number',
            'message' => 'Your Message',
            'submit' => 'Submit',
            'name_required' => 'Name is required',
            'email_invalid' => 'Please enter a valid email',
            'message_required' => 'Message is required',
            'contact_success' => 'Thank you! We will contact you soon.'
        ],
        'sv' => [
            'home' => 'Hem',
            'services' => 'Tjänster',
            'about' => 'Om oss',
            'contact' => 'Kontakt',
            'login' => 'Logga in',
            'register' => 'Registrera',
            'hero_title' => 'Din HR-partner. På begäran',
            'hero_text' => 'Professionella HR-tjänster när du behöver dem, utan kostnaden för en heltidsavdelning.',
            'get_started' => 'Kom igång',
            'learn_more' => 'Läs mer',
            'contact_us' => 'Kontakta oss',
            'full_name' => 'Fullständigt namn',
            'email' => 'E-postadress',
            'phone' => 'Telefonnummer',
            'message' => 'Ditt meddelande',
            'submit' => 'Skicka',
            'name_required' => 'Namn krävs',
            'email_invalid' => 'Ange en giltig e-postadress',
            'message_required' => 'Meddelande krävs',
            'contact_success' => 'Tack! Vi kontaktar dig snart.'
        ]
    ];
    
    return $translations[$_SESSION['lang']][$key] ?? $key;
}
?>