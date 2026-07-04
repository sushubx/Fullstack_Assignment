<?php
include 'dbconnect.php';

$errors = array();
$success = false;
$firstname = '';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    $firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
    $surname   = isset($_POST['surname'])   ? trim($_POST['surname'])   : '';
    $email     = isset($_POST['email'])     ? trim($_POST['email'])     : '';
    $terms     = isset($_POST['terms'])     ? $_POST['terms']           : '';

    $namePattern = "/^[A-Za-z\-' ]{2,50}$/";

    if ($firstname === '') {
        
        $errors[] = "Firstname is required.";
    } elseif (!preg_match($namePattern, $firstname)) {
        $errors[] = "Firstname must contain only letters.";
    }

    if ($surname === '') {
        $errors[] = "Surname is required.";
    } elseif (!preg_match($namePattern, $surname)) {
        $errors[] = "Surname must contain only letters.";
    }

    if ($email === '') {
        $errors[] = "Email is required.";
    } elseif (!preg_match("/^[^@\s]+@[^@\s]+\.[a-zA-Z]{2,}$/", $email)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($terms !== 'yes') {
        $errors[] = "You must accept the terms and conditions.";
    }
    

    if (count($errors) == 0) {
 
        $termsValue = 1; 

        $sql = "INSERT INTO interest (firstname, surname, email, terms) VALUES (:firstname, :surname, :email, :terms)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':surname', $surname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':terms', $termsValue, PDO::PARAM_INT);
        $stmt->execute();

        $success = true;
    }

} catch (PDOException $e) {
    $errors[] = "A database error occurred: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register your interest</title>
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

                <?php if ($success) { ?>

                    <div class="card shadow-sm mt-5 cit-e-result-card">
                        <div class="card-body text-center p-5">
                            <div class="cit-e-result-icon cit-e-result-icon-success mb-3">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h1 class="h3 mb-3">Thanks, <?php echo htmlspecialchars($firstname); ?>!</h1>
                            <p class="text-muted mb-4">Your interest has been registered. We'll be in touch about future Cit-E Cycling events near you.</p>
                            <a href="." class="btn btn-primary px-4">Back to homepage</a>
                        </div>
                    </div>

                <?php } else { ?>

                    <div class="card shadow-sm mt-5 cit-e-result-card">
                        <div class="card-body text-center p-5">
                            <div class="cit-e-result-icon cit-e-result-icon-error mb-3">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <h1 class="h3 mb-3">There was a problem</h1>
                            <ul class="text-start d-inline-block text-muted mb-4">
                                <?php foreach ($errors as $error) { ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php } ?>
                            </ul><br>
                            <a href="register_form.html" class="btn btn-primary px-4">Go back and try again</a>
                        </div>
                    </div>

                <?php } ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>