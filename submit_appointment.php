<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = htmlspecialchars(trim($_POST['firstName'] ?? ''));
    $lastName = htmlspecialchars(trim($_POST['lastName'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $date = htmlspecialchars(trim($_POST['date'] ?? ''));
    $time = htmlspecialchars(trim($_POST['time'] ?? ''));
    $department = htmlspecialchars(trim($_POST['department'] ?? ''));
    $doctor = htmlspecialchars(trim($_POST['doctor'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // Basic validation
    if (empty($firstName) || empty($lastName) || empty($email) || empty($phone) || empty($date)) {
        header('Location: appointments.php?error=1');
        exit;
    }

    $appointmentData = [
        'id' => uniqid('apt_'),
        'submitted_at' => date('Y-m-d H:i:s'),
        'firstName' => $firstName,
        'lastName' => $lastName,
        'email' => $email,
        'phone' => $phone,
        'date' => $date,
        'time' => $time,
        'department' => $department,
        'doctor' => $doctor,
        'message' => $message,
        'status' => 'Pending'
    ];

    $file = 'data/appointments.json';
    
    // Create data directory if it doesn't exist
    if (!is_dir('data')) {
        mkdir('data', 0777, true);
    }

    // Read existing data
    $currentData = [];
    if (file_exists($file)) {
        $json = file_get_contents($file);
        $decoded = json_decode($json, true);
        if (is_array($decoded)) {
            $currentData = $decoded;
        }
    }

    // Append new appointment
    $currentData[] = $appointmentData;

    // Save back to file
    if (file_put_contents($file, json_encode($currentData, JSON_PRETTY_PRINT))) {
        header('Location: appointments.php?success=1');
        exit;
    } else {
        header('Location: appointments.php?error=1');
        exit;
    }
} else {
    header('Location: appointments.php');
    exit;
}
