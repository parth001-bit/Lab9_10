<?php
require_once "includes/db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    if ($password !== $confirm) {
        $error = "Passwords do not match";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit;
        } else {
            $error = "Email already exists";
        }
    }
}
?>

<?php
$title = "Register";
require_once "includes/header.php";
?>

<h2>Register</h2>

<?php if (!empty($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="post" class="row g-3">

    <div class="col-md-6">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
    </div>

    <div class="col-md-6">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>

    <div class="col-md-6">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>

    <div class="col-md-6">
        <input type="password" name="confirm" class="form-control" placeholder="Confirm Password" required>
    </div>

    <div class="col-12">
        <button class="btn btn-success">Register</button>
    </div>

</form>

<?php require_once "includes/footer.php"; ?>