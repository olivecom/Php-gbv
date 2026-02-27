<?php
// includes/header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " - GBV Reporting" : "GBV Reporting Sierra Leone"; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="manifest" href="manifest.json">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <a href="index.php" class="brand">
        <img src="assets/images/001.png" alt="WeCare Logo" class="brand-logo">
    </a>
    
    <div class="nav-menu">
        <a href="index.php" data-i18n="home">Home</a>
        <a href="report.php" data-i18n="report">Report</a>
        <a href="track_report.php" data-i18n="track_case">Track Case</a>
        <a href="emergency.php" class="nav-emergency" data-i18n="emergency">GET HELP NOW</a>
        <a href="about_gbv.php" data-i18n="about">About</a>
        <a href="support_services.php" data-i18n="services">Services</a>
        <a href="legal_info.php" data-i18n="legal">Legal</a>
        <a href="resources.php" data-i18n="resources">Resources</a>
        <a href="contact.php" data-i18n="contact">Contact</a>
    </div>

    <div class="lang-selector">
        <select id="lang-select">
            <option value="en">🇬🇧 English</option>
            <option value="krio">🇸🇱 Krio</option>
        </select>
    </div>
</nav>

<!-- Offline Indicator -->
<div id="offline-indicator" data-i18n="offline_msg">⚠️ You are currently offline. Reports will be saved locally.</div>
