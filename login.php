<?php
session_start();
include 'dbconnect.php';

$message = '';   // what went wrong, if anything
$ranQuery = false; // true once we've actually attempted a login

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // grab and trim the values posted from admin_login.html
        $inputUsername = trim($_POST['username']);
        $inputPassword = trim($_POST['password']);

        if ($inputUsername === '' || $inputPassword === '') {
            $message = "Please enter both a username and password.";
        } else {
            // prepared statement - prevents SQL injection
            $sql = "SELECT * FROM user WHERE username = :username AND password = :password";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':username', $inputUsername);
            $stmt->bindParam(':password', $inputPassword);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                // credentials matched a row in the user table - log in and leave immediately,
                // no need to render any HTML below for this case
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $row['username'];

                header("Location: admin_menu.php");
                exit();
            } else {
                $message = "Incorrect username or password.";
            }
        }

    } catch (PDOException $e) {
        $message = "A database error occurred: " . $e->getMessage();
    }
} else {
    $message = "You arrived at this page by mistake. Please use the login form.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Rajdhani:wght@600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <div class="cit-e-stripe"></div>
    <nav class="navbar navbar-dark cit-e-navbar">
        <div class="container">
            <span class="navbar-brand mb-0">🚴 Cit-E Cycling</span>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card shadow-sm mt-5 cit-e-result-card">
                    <div class="card-body text-center p-5">
                        <div class="cit-e-result-icon cit-e-result-icon-error mb-3">
                            <i class="bi bi-exclamation-lg"></i>
                        </div>
                        <h1 class="h3 mb-3">Login failed</h1>
                        <p class="text-muted mb-4"><?php echo htmlspecialchars($message); ?></p>
                        <a href="admin_login.html" class="btn btn-primary px-4">Try again</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>