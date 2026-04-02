<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Member Area</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Welcome to Member Area</h2>

<p>You are logged in as: <?php echo $_SESSION['user']; ?></p>

<a href="logout.php" class="btn btn-danger">Logout</a>

</body>
</html>