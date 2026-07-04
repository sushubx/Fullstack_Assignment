<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search</title>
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

        <h1 class="mb-4">Search</h1>

        <div class="row g-4 mb-5">

            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header cit-e-header">Search a participant</div>
                    <div class="card-body p-4">
                        <form action="search_result.php" method="POST">
                            <div class="mb-3">
                                <label for="firstname" class="form-label">Firstname or surname</label>
                                <input type="text" class="form-control" id="firstname" name="firstname" required>
                            </div>
                            <input type="hidden" name="participant" value="1">
                            <button type="submit" class="btn btn-primary w-100">Search participant</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header cit-e-header">Search a club</div>
                    <div class="card-body p-4">
                        <form action="search_result.php" method="POST">
                            <div class="mb-3">
                                <label for="club" class="form-label">Club name</label>
                                <input type="text" class="form-control" id="club" name="club" required>
                            </div>
                            <input type="hidden" name="participant" value="0">
                            <button type="submit" class="btn btn-primary w-100">Search club</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>