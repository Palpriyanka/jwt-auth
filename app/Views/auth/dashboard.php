<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>
    <h2>Welcome to Dashboard</h2>
    <p>Your User ID (from JWT): <?= $userId ?></p>
    <a href="<?php echo base_url('logout') ?>">Logout</a>
</body>

</html>