<?php
session_start();
require_once "../backend/db.php";

// Check kama user ame-login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];

    $username = $_SESSION['user']['username']; // au email, tegemea ulichotumia
    $sql = "SELECT * FROM admin WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($current_password, $user['password'])) {
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_sql = "UPDATE admin SET password = ? WHERE username = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->execute([$new_hashed_password, $username]);
        $success = "Password changed successfully!";
    } else {
        $error = "Invalid current password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <style>
        body { background-color: #101820; color: #fff; font-family: Arial; padding: 20px; }
        .box { background: #1c1c1c; padding: 20px; border-radius: 10px; max-width: 400px; margin: auto; }
        input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: none; }
        button { background: #27ae60; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        .success { color: lightgreen; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="box">
    <h2>Change Password</h2>

    <?php if ($success): ?>
        <p class="success" id="success-msg"><?= $success ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error" id="error-msg"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <button type="submit">Change Password</button>
    </form>
</div>

<script>
    // Futa ujumbe baada ya sekunde 3
    setTimeout(() => {
        const success = document.getElementById("success-msg");
        const error = document.getElementById("error-msg");
        if (success) success.remove();
        if (error) error.remove();
    }, 3000);
</script>
</body>
</html>
