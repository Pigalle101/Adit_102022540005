<?php
$data = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = [
        'name'  => htmlspecialchars($_POST['name']),
        'email' => htmlspecialchars($_POST['email']),
        'phone' => htmlspecialchars($_POST['phone']),
        'level' => htmlspecialchars($_POST['level'])
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

    <h1>Customer Registration</h1>
    <hr>

    <div class="form-box">
        <h2>Add New Member</h2>
        <form method="POST" action="index.php">
            <input type="text" name="name" placeholder="Name" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="text" name="phone" placeholder="Phone Number" required><br><br>
            <select name="level" required>
                <option value="Basic">Basic</option>
                <option value="Gold">Gold</option>
                <option value="VIP">VIP</option>
            </select><br><br>
            <button type="submit">Add Member</button>
        </form>
    </div>

    <?php if ($data): ?>
        <div class="form-box" style="margin-top: 20px; background-color: #e9f7ef;">
            <h3>Submitted Member Profile:</h3>
            <p><strong>Name:</strong> <?= $data['name']; ?></p>
            <p><strong>Email:</strong> <?= $data['email']; ?></p>
            <p><strong>Phone:</strong> <?= $data['phone']; ?></p>
            <p><strong>Level:</strong> <?= $data['level']; ?></p>
        </div>
    <?php endif; ?>

    <br>
    <a href="admin_dashboard.php"><button type="button">Go to Admin View</button></a>

</body>
</html>