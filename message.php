<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Message</title>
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
    .message-box {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        text-align: center;
        max-width: 400px;
        width: 100%;
    }
    .success {
        color: #2e7d32;
        font-weight: bold;
    }
    .error {
        color: #c62828;
        font-weight: bold;
    }
    a.btn {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 20px;
        background: #4da3ff;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        transition: background 0.3s ease, transform 0.2s ease;
    }
    a.btn:hover {
        background: #003f7f;
        transform: scale(1.05);
    }
</style>
</head>
<body>
<div class="message-box">
    <h2 class="<?php echo $status; ?>"><?php echo $message; ?></h2>
    <a class="btn" href="add_staff_form.html">Back to Form</a>
    <a class="btn" href="index.php">Go to Landing Page</a>
</div>
</body>
</html>
