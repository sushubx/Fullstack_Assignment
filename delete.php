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
    <title>Delete participant</title>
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
                            // user clicked "Yes, delete" on the confirmation page

                            $id = $_POST['id'];

                            $sql = "DELETE FROM participant WHERE id = :id";
                            $stmt = $conn->prepare($sql);
                            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                            $stmt->execute();
                ?>
                            <div class="card shadow-sm mb-5">
                                <div class="card-body p-4">
                                    <div class="alert alert-success mb-3">Participant deleted.</div>
                                    <a href="view_participants_edit_delete.php" class="btn btn-primary">Back to participant list</a>
                                </div>
                            </div>
                <?php
                        } else {
                            // first visit (clicked "Delete" link) - show a confirmation page, don't delete yet

                            $id = $_GET['id'];

                            $sql = "SELECT * FROM participant WHERE id = :id";
                            $stmt = $conn->prepare($sql);
                            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                            $stmt->execute();

                            $person = $stmt->fetch(PDO::FETCH_ASSOC);

                            if ($person) {
                ?>
                            <div class="card shadow-sm mb-5">
                                <div class="card-header cit-e-header">Confirm deletion</div>
                                <div class="card-body p-4">
                                    <p class="mb-4">
                                        Are you sure you want to delete
                                        <strong><?php echo htmlspecialchars($person['firstname']) . " " . htmlspecialchars($person['surname']); ?></strong>?
                                        This cannot be undone.
                                    </p>

                                    <form action="delete.php" method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($person['id']); ?>">
                                        <button type="submit" class="btn btn-danger">Yes, delete this participant</button>
                                        <a href="view_participants_edit_delete.php" class="btn btn-outline-secondary">No, cancel</a>
                                    </form>
                                </div>
                            </div>
                <?php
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