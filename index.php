<?php
// Load staff data
$staffData = json_decode(file_get_contents("staff.json"), true);

// Get staff ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 1;
$selected = $staffData[$id];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $selected['name']; ?> - Digital Business Card</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #e8f3ff;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        max-width: 420px;
        width: 100%;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        border-top: 6px solid #4da3ff;
        text-align: center;
    }
    h2 { color: #003f7f; margin-bottom: 5px; }
    .position { color: #4da3ff; font-size: 18px; margin-bottom: 20px; }
    .info { margin: 10px 0; font-size: 16px; }
    .btn {
        background: #4da3ff;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 6px;
        display: inline-block;
        margin-top: 20px;
        font-weight: bold;
        transition: background 0.3s ease, transform 0.2s ease;
    }
    .btn:hover {
        background: #003f7f;
        transform: scale(1.05);
    }
    img.logo { width: 40%; max-width: 300px; height: auto; }

</style>
</head>
<body>

<div class="card">
    <!-- Company Logo -->
    <img src="cropped-cropped-kfa-logo-1-1.png" alt="Kenya Farmer's Association" class="logo">

    <h2><?php echo $selected['name']; ?></h2>
    <div class="position"><?php echo $selected['position']; ?></div>

    <?php if (!empty($selected['phones'])): ?>
        <?php foreach ($selected['phones'] as $i => $phone): ?>
            <div class="info">
                <strong><?php echo ($i == 0 ? 'Mobile' : 'Work'); ?>:</strong>
                <?php echo htmlspecialchars($phone); ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>


      <div class="info"><strong>Email:</strong> <?php echo $selected['email']; ?></div>

    <!-- vCard Download -->
    <a class="btn" href="generate_vcard.php?id=<?php echo $id; ?>">Download vCard</a>
</div>

</body>
</html>
