<?php
require_once __DIR__ . '/phpqrcode.php';

// Load staff data
$staffData = json_decode(file_get_contents(__DIR__ . '/staff.json'), true);

// Get staff ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!isset($staffData[$id])) {
    die("Error: Staff not found");
}

// Build landing page URL for this staff member
$baseUrl = "http://yourdomain.com/index.php?id="; // replace with your domain or LAN IP
$url = $baseUrl . $id;

// Output QR code directly as PNG
header('Content-Type: image/png');
QRcode::png($url, false, QR_ECLEVEL_H, 8, 2);
?>