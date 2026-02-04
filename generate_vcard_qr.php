<?php
require_once __DIR__ . '/phpqrcode.php'; // include PHP QR Code library

// Load staff data
$staffFile = __DIR__ . '/staff.json';
$staffData = json_decode(file_get_contents($staffFile), true);

// Make sure the output folder exists
$outputDir = __DIR__ . '/qr_codes/';
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
}

foreach ($staffData as $id => &$staff) {
    // Extract contact info
    $name     = $staff['name'] ?? 'Unknown';
    $position = $staff['position'] ?? '';
    $phone    = $staff['phone'] ?? '';
    $email    = $staff['email'] ?? '';
    $company  = "Kenya Farmers Association"; // or use $staff['company'] if available
    $location = "Kenya"; // optional address or region

    // Build vCard string
    $vcard = "BEGIN:VCARD\n";
    $vcard .= "VERSION:3.0\n";
    $vcard .= "FN:$name\n";
    $vcard .= "TITLE:$position\n";
    $vcard .= "ORG:$company\n";
    $vcard .= "ADR:$location\n";
    // Loop through multiple phone numbers
    if (!empty($staff['phones'])) {
        foreach ($staff['phones'] as $i => $phone) {
            // Assign type based on index or your preference
            $type = ($i == 0) ? "CELL" : "WORK";
            $vcard .= "TEL;TYPE=$type:$phone\n";
        }
    }

    $vcard .= "EMAIL:$email\n";
    $vcard .= "END:VCARD";

    // Create filename
    $fileName = strtolower(str_replace(' ', '_', $name)) . "_vcard.png";
    $filePath = $outputDir . $fileName;

    // Generate QR code with embedded vCard
    QRcode::png($vcard, $filePath, QR_ECLEVEL_Q, 6, 2);

    // Save QR code reference in staff.json
    $staff['qr_vcard'] = "qr_codes/" . $fileName;
}

// Save updated staff.json
file_put_contents($staffFile, json_encode($staffData, JSON_PRETTY_PRINT));

echo "✅ Embedded vCard QR codes generated and saved in /qr_codes folder.";
?>