<?php

session_start();

require_once __DIR__ . "/../config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../users/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../index.php");
    exit;
}

$trip_id = (int) ($_POST["trip_id"] ?? 0);
$seats = (int) ($_POST["seats_reserved"] ?? 0);
$passenger_id = (int) $_SESSION["user_id"];

if ($trip_id <= 0 || $seats <= 0) {
    die("Données de réservation invalides.");
}

try {

    mysqli_begin_transaction($connexion);

    $query = "SELECT driver_id, available_seats
              FROM trips
              WHERE id = ?
              FOR UPDATE";

    $stmt = mysqli_prepare($connexion, $query);
    mysqli_stmt_bind_param($stmt, "i", $trip_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $trip = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$trip) {
        throw new Exception("Trajet introuvable.");
    }

    if ($trip["driver_id"] == $passenger_id) {
        throw new Exception("Vous ne pouvez pas réserver votre propre trajet.");
    }

    if ($seats > $trip["available_seats"]) {
        throw new Exception("Nombre de places insuffisant.");
    }

    $query = "INSERT INTO reservations
              (trip_id, passanger_id, seats_reserved, status, created_at)
              VALUES (?, ?, ?, 'pending', NOW())";

    $stmt = mysqli_prepare($connexion, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "iii",
        $trip_id,
        $passenger_id,
        $seats
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $query = "UPDATE trips
              SET available_seats = available_seats - ?
              WHERE id = ?";

    $stmt = mysqli_prepare($connexion, $query);

    mysqli_stmt_bind_param($stmt, "ii", $seats, $trip_id);

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($connexion);

    header("Location: ../index.php?reservation=success");
    exit;

} catch (Throwable $e) {

    mysqli_rollback($connexion);

    die("Erreur : " . htmlspecialchars($e->getMessage()));

}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver un trajet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">

        <h1 class="text-2xl font-bold mb-6 text-center">
            Réserver un trajet
        </h1>

        <form action="create.php" method="POST">

            <input
                type="hidden"
                name="trip_id"
                value="<?= htmlspecialchars($_GET['trip_id'] ?? '') ?>"
            >

            <label class="block mb-2 font-medium">
                Nombre de places
            </label>

            <input
                type="number"
                name="seats_reserved"
                min="1"
                required
                class="w-full border rounded-lg p-3 mb-5"
            >

            <button
                type="submit"
                class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700"
            >
                Confirmer la réservation
            </button>

        </form>

        <a href="../index.php" class="block text-center mt-4 text-gray-600">
            Retour
        </a>

    </div>

</body>
</html>