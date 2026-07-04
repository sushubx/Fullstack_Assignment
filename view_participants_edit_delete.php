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
    <title>View participants</title>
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

        <a href="admin_menu.php" class="d-inline-block mt-4 mb-2 text-decoration-none">&larr; Back to admin menu</a>

        <h1 class="mb-4">All participants</h1>

        <?php
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $sql = "SELECT * FROM participant ORDER BY surname, firstname";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <div class="card shadow-sm mb-5">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Firstname</th>
                            <th>Surname</th>
                            <th>Email</th>
                            <th class="text-end">Power (W)</th>
                            <th class="text-end">Distance (km)</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $person) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($person['firstname']); ?></td>
                            <td><?php echo htmlspecialchars($person['surname']); ?></td>
                            <td><?php echo htmlspecialchars($person['email']); ?></td>
                            <td class="scoreboard-figure"><?php echo htmlspecialchars($person['power_output']); ?></td>
                            <td class="scoreboard-figure"><?php echo htmlspecialchars($person['distance']); ?></td>
                            <td>
                                <a href="edit_participant.php?id=<?php echo $person['id']; ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
                            </td>
                            <td>
                                <a href="delete.php?id=<?php echo $person['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php
            } catch (PDOException $e) {
                echo "<div class='alert alert-danger'>" . htmlspecialchars($e->getMessage()) . "</div>";
            }
        ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>