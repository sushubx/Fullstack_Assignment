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
    <title>Search results</title>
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

        <a href="search_form.php" class="d-inline-block mt-4 mb-2 text-decoration-none">&larr; Back to search</a>

        <?php
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if ($_POST['participant'] == "1") {
                    // ---- searching for an individual participant ----

                    $searchTerm = trim($_POST['firstname']);

                    $sql = "SELECT * FROM participant WHERE firstname LIKE :term OR surname LIKE :term";
                    $stmt = $conn->prepare($sql);
                    $likeTerm = "%" . $searchTerm . "%";
                    $stmt->bindParam(':term', $likeTerm);
                    $stmt->execute();

                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
                    <h1 class="mb-4">Results for "<?php echo htmlspecialchars($searchTerm); ?>"</h1>

        <?php
                    if (count($results) > 0) {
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
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($results as $person) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($person['firstname']); ?></td>
                                        <td><?php echo htmlspecialchars($person['surname']); ?></td>
                                        <td><?php echo htmlspecialchars($person['email']); ?></td>
                                        <td class="scoreboard-figure"><?php echo htmlspecialchars($person['power_output']); ?></td>
                                        <td class="scoreboard-figure"><?php echo htmlspecialchars($person['distance']); ?></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
        <?php
                    } else {
                        echo "<div class='alert alert-danger mb-5'>No participants found matching that name.</div>";
                    }

                } else {
                    // ---- searching for a club ----

                    $clubSearchTerm = trim($_POST['club']);

                    $clubSql = "SELECT * FROM club WHERE name LIKE :term";
                    $clubStmt = $conn->prepare($clubSql);
                    $likeTerm = "%" . $clubSearchTerm . "%";
                    $clubStmt->bindParam(':term', $likeTerm);
                    $clubStmt->execute();

                    $clubs = $clubStmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
                    <h1 class="mb-4">Club results for "<?php echo htmlspecialchars($clubSearchTerm); ?>"</h1>
        <?php
                    if (count($clubs) > 0) {
                        foreach ($clubs as $club) {

                            $memberSql = "SELECT * FROM participant WHERE club_id = :club_id";
                            $memberStmt = $conn->prepare($memberSql);
                            $memberStmt->bindParam(':club_id', $club['id'], PDO::PARAM_INT);
                            $memberStmt->execute();

                            $members = $memberStmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
                    <div class="card shadow-sm mb-4">
                        <div class="card-header cit-e-header">
                            <?php echo htmlspecialchars($club['name']); ?>
                            <span class="fw-normal text-uppercase small">&mdash; <?php echo htmlspecialchars($club['location']); ?></span>
                        </div>

        <?php
                            if (count($members) > 0) {

                                $totalPower = 0;
                                $totalDistance = 0;
        ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Firstname</th>
                                        <th>Surname</th>
                                        <th class="text-end">Power (W)</th>
                                        <th class="text-end">Distance (km)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($members as $person) {
                                        $totalPower += $person['power_output'];
                                        $totalDistance += $person['distance'];
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($person['firstname']); ?></td>
                                        <td><?php echo htmlspecialchars($person['surname']); ?></td>
                                        <td class="scoreboard-figure"><?php echo htmlspecialchars($person['power_output']); ?></td>
                                        <td class="scoreboard-figure"><?php echo htmlspecialchars($person['distance']); ?></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

        <?php
                                $memberCount = count($members);
                                $averagePower = $totalPower / $memberCount;
                                $averageDistance = $totalDistance / $memberCount;
        ?>
                        <div class="card-body p-3 bg-light border-top">
                            <div class="row text-center">
                                <div class="col-6 col-md-3">
                                    <div class="small text-uppercase text-muted">Total power</div>
                                    <div class="scoreboard-figure fs-5"><?php echo $totalPower; ?> W</div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="small text-uppercase text-muted">Total distance</div>
                                    <div class="scoreboard-figure fs-5"><?php echo $totalDistance; ?> km</div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="small text-uppercase text-muted">Avg power</div>
                                    <div class="scoreboard-figure fs-5"><?php echo round($averagePower, 2); ?> W</div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="small text-uppercase text-muted">Avg distance</div>
                                    <div class="scoreboard-figure fs-5"><?php echo round($averageDistance, 2); ?> km</div>
                                </div>
                            </div>
                        </div>
        <?php
                            } else {
                                echo "<div class='card-body'><div class='alert alert-danger mb-0'>This club has no participants yet.</div></div>";
                            }
        ?>
                    </div>
        <?php
                        }
                    } else {
                        echo "<div class='alert alert-danger mb-5'>No clubs found matching that name.</div>";
                    }
                }
            } catch (PDOException $e) {
                echo "<div class='alert alert-danger mb-5'>" . htmlspecialchars($e->getMessage()) . "</div>";
            }
        ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>