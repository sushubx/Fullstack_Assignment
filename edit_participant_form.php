<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();}
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.html");
    exit();
}

if (!isset($person)) {
    header("Location: view_participants_edit_delete.php");
    exit();
}
?>
<div class="card shadow-sm mb-5">
    <div class="card-header cit-e-header">Update rider</div>
    <div class="card-body p-4">

        <form action="edit_participant.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Firstname</label>
                <input type="text" class="form-control" name="firstname" disabled value="<?php echo htmlspecialchars($person['firstname']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Surname</label>
                <input type="text" class="form-control" name="surname" disabled value="<?php echo htmlspecialchars($person['surname']); ?>">
            </div>

            <div class="mb-3">
                <label for="power_output" class="form-label">Power output (watts)</label>
                <input type="number" step="any" min="0" class="form-control scoreboard-figure" id="power_output" name="power_output" value="<?php echo htmlspecialchars($person['power_output']); ?>" required>
            </div>

            <div class="mb-4">
                <label for="distance_travelled" class="form-label">Distance (km)</label>
                <input type="number" step="any" min="0" class="form-control scoreboard-figure" id="distance_travelled" name="distance_travelled" value="<?php echo htmlspecialchars($person['distance']); ?>" required>
            </div>

            <input type="hidden" name="id" value="<?php echo htmlspecialchars($person['id']); ?>">

            <button type="submit" class="btn btn-primary w-100">Update this rider</button>

        </form>

    </div>
</div>