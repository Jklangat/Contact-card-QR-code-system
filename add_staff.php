<?php
// backend/add_staff.php
$staffFile = __DIR__ . '/staff.json';
$staff = json_decode(file_get_contents($staffFile), true);

// Split comma-separated phone numbers into an array
$phones = array_map('trim', explode(',', $_POST['phone']));

// Build new staff entry
$newStaff = [
    "name"     => trim($_POST['name']),
    "position" => trim($_POST['position']),
    "phones"   => $phones,   // store as array
    "email"    => trim($_POST['email'])
];

// Strict duplicate check: same name + email + phones array
foreach ($staff as $existing) {
    $sameName  = strtolower(trim($existing['name'])) === strtolower($newStaff['name']);
    $sameEmail = strtolower(trim($existing['email'])) === strtolower($newStaff['email']);

    // Compare phone arrays (order-insensitive)
    $existingPhones = $existing['phones'] ?? [];
    $newPhones      = $newStaff['phones'];

    sort($existingPhones);
    sort($newPhones);

    $samePhones = $existingPhones == $newPhones;

    if ($sameName && $sameEmail && $samePhones) {
        $message = "Error: This staff member already exists!";
        $status = "error";
        include(__DIR__ . '/message.php');
        exit;
    }
}

// Add to staff array
$staff[] = $newStaff;

// Save back to JSON file
file_put_contents($staffFile, json_encode($staff, JSON_PRETTY_PRINT));

$message = "Staff added successfully!";
$status = "success";
include(__DIR__ . '/message.php');
exit;
?>