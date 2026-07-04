<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.html");
    exit();
}

include 'dbconnect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update participant score</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Rajdhani:wght@600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <div class="cit-e-stripe"></div>
    <nav class="navbar navbar-dark cit-e-navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="navbar-brand mb-0">🚴 Cit-E Cycling</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <a href="view_participants_edit_delete.php" class="d-inline-block mt-4 mb-2 text-decoration-none">&larr; Back to participant list</a>

                <?php
                    try {
                        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            // the form has been submitted - update the database

                            $id = $_POST['id'];
                            $errors = array();

                            if (!is_numeric($_POST['power_output']) || $_POST['power_output'] < 0) {
                                $errors[] = "Power output must be a positive number.";
                            }
                            if (!is_numeric($_POST['distance_travelled']) || $_POST['distance_travelled'] < 0) {
                                $errors[] = "Distance must be a positive number.";
                            }

                            if (count($errors) > 0) {
                ?>
                                <div class="card shadow-sm mb-5">
                                    <div class="card-body p-4">
                                        <div class="alert alert-danger mb-3">
                                            <strong>There was a problem:</strong>
                                            <ul class="mb-0">
                                                <?php foreach ($errors as $error) { ?>
                                                    <li><?php echo htmlspecialchars($error); ?></li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                        <a href="edit_participant.php?id=<?php echo htmlspecialchars($id); ?>" class="btn btn-outline-secondary">Go back and try again</a>
                                    </div>
                                </div>
                <?php
                            } else {
                                $power_output = $_POST['power_output'];
                                $distance_travelled = $_POST['distance_travelled'];

                                $sql = "UPDATE participant SET power_output = :power_output, distance = :distance WHERE id = :id";
                                $stmt = $conn->prepare($sql);
                                $stmt->bindParam(':power_output', $power_output);
                                $stmt->bindParam(':distance', $distance_travelled);
                                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                                $stmt->execute();
                ?>
                                <div class="card shadow-sm mb-5">
                                    <div class="card-body p-4">
                                        <div class="alert alert-success mb-3">Rider updated successfully.</div>
                                        <a href="view_participants_edit_delete.php" class="btn btn-primary">Back to participant list</a>
                                    </div>
                                </div>
                <?php
                            }

                        } else {
                            // no form submitted yet - look up the participant by id and show the form

                            $id = $_GET['id'];

                            $sql = "SELECT * FROM participant WHERE id = :id";
                            $stmt = $conn->prepare($sql);
                            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                            $stmt->execute();

                            $person = $stmt->fetch(PDO::FETCH_ASSOC);

                            if ($person) {
                                include "edit_participant_form.php";
                            } else {
                                echo "<div class='alert alert-danger'>No participant found with that ID.</div>";
                            }
                        }
                    } catch (PDOException $e) {
                        echo "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
                    }
                ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>