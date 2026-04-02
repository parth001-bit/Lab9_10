<?php
session_start();

$conn = new mysqli("localhost", "root", "", "second_hand_marketplace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if (!$result) {
        die("SQL Error: " . $conn->error);
    }

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        echo "Entered email: " . $email . "<br>";
        echo "Entered password: " . $password . "<br>";
        echo "Database email: " . $row["email"] . "<br>";
        echo "Database password: " . $row["password"] . "<br>";

        if ($row["password"] == $password) {
            $_SESSION["user"] = $email;
            setcookie("user", $email, time() + 3600, "/");
            header("Location: member.php");
            exit();
        } else {
            $error = "Password does not match";
        }
    } else {
        $error = "Email not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Login</h2>

<?php if ($error != "") { ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">
    <div class="mb-3">
        <label>Email</label>
        <input type="text" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="text" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Login</button>
</form>

</body>
</html>