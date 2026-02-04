<?php
// backend/generate_vcard.php
$staff = json_decode(file_get_contents(__DIR__ . '/staff.json'), true);
$id = intval($_GET['id']);
$person = $staff[$id];

$name = $person['name'];
$phone = $person['phone'];
$email = $person['email'];
$position = $person['position'];

$vcf = "BEGIN:VCARD\n" .
       "VERSION:3.0\n" .
       "FN:$name\n" .
       "TITLE:$position\n" .
       "TEL;TYPE=WORK,VOICE:$phone\n" .
       "EMAIL:$email\n" .
       "END:VCARD";

$filename = strtolower(str_replace(' ', '_', $name)) . ".vcf";

header("Content-Type: text/vcard; charset=UTF-8");
header("Content-Disposition: attachment; filename=$filename");

echo $vcf;
exit;
?>
