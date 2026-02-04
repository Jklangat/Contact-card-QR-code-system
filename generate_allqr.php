<?php
require_once __DIR__ . '/phpqrcode.php';

// Load staff data
$staffFile = __DIR__ . '/staff.json';
$staffData = json_decode(file_get_contents($staffFile), true);

// Make sure the output folder exists
$outputDir = __DIR__ . '/qr_codes/';
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
}

foreach ($staffData as $id => &$staff) {
    // Build the landing page URL for this staff member
    $url = "http://localhost/Qr%20code%20system/index.php?id=" . $id;

    // Create a filename based on staff name
    $fileName = strtolower(str_replace(' ', '_', $staff['name'])) . ".png";
    $filePath = $outputDir . $fileName;

    // Generate and save QR code
    QRcode::png($url, $filePath, QR_ECLEVEL_H, 8, 2);

    // Add QR code filename to staff.json entry
    $staff['qr_code'] = "qr_codes/" . $fileName;
}

// Save updated staff.json with QR code references
file_put_contents($staffFile, json_encode($staffData, JSON_PRETTY_PRINT));

echo "✅ QR codes generated and staff.json updated with file references.";
?>