<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare - Hospital Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="container">
        <a href="index.php" class="navbar-brand">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            MediCare
        </a>
        <button class="menu-toggle" id="menuToggle">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <div class="nav-links" id="navLinks">
            <a href="index.php" class="nav-link <?= $current_page == 'index.php' || $current_page == '' ? 'active' : '' ?>">Home</a>
            <a href="services.php" class="nav-link <?= $current_page == 'services.php' ? 'active' : '' ?>">Services</a>
            <a href="doctors.php" class="nav-link <?= $current_page == 'doctors.php' ? 'active' : '' ?>">Doctors</a>
            <a href="about.php" class="nav-link <?= $current_page == 'about.php' ? 'active' : '' ?>">About</a>
            <a href="contact.php" class="nav-link <?= $current_page == 'contact.php' ? 'active' : '' ?>">Contact</a>
            <a href="appointments.php" class="btn btn-primary">Book Now</a>
        </div>
    </div>
</nav>
