<?php
$memberList = [
    ["name" => "Patrick Jane", "email" => "jane@gmail.com", "phone" => "08123456789", "level" => "VIP"],
    ["name" => "Erwin Smith", "email" => "erwin@gmail.com", "phone" => "08561234123", "level" => "Gold"],
    ["name" => "Edward Norton", "email" => "edward@gmail.com", "phone" => "08959876543", "level" => "Basic"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Management - Admin</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

    <h1>Customer Database Management</h1>
    <hr>

    <h2>Member List</h2>
    <a href="index.php"><button type="button">Back to Registration Form</button></a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Level</th>
                
            </tr>
        </thead>
        <tbody>
            <?php foreach ($memberList as $index => $member): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= $member['name']; ?></td>
                    <td><?= $member['email']; ?></td>
                    <td><?= $member['phone']; ?></td>
                    <td><strong><?= $member['level']; ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>