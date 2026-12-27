<?php

session_start();

require_once __DIR__ . "/../config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../users/login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $departure = trim($_POST["departure"] ?? "");
    $arrival = trim($_POST["arrival"] ?? "");
    $date = $_POST["date"] ?? "";
    $time = $_POST["time"] ?? "";
    $price = $_POST["price"] ?? "";
    $seats = $_POST["seats"] ?? "";

    if (
        $departure == "" ||
        $arrival == "" ||
        $date == "" ||
        $time == "" ||
        $price == "" ||
        $seats == ""
    ) {

        $message = "Veuillez remplir tous les champs.";

    } elseif ($departure == $arrival) {

        $message = "Les villes doivent être différentes.";

    } elseif (!is_numeric($price) || $price < 0 || !filter_var($seats, FILTER_VALIDATE_INT) || $seats < 1) {

        $message = "Prix ou nombre de places invalide.";

    } elseif ($date < date("Y-m-d")) {

        $message = "La date doit être aujourd'hui ou dans le futur.";

    } else {

        $query = "INSERT INTO trips
        (driver_id, depatrure_city, arrial_cty, trip_date, departure_time, price, available_seats)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($connexion, $query);

        $driver_id = $_SESSION["user_id"];

        mysqli_stmt_bind_param(
            $stmt,
            "issssdi",
            $driver_id,
            $departure,
            $arrival,
            $date,
            $time,
            $price,
            $seats
        );

        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            header("Location: ../index.php");
            exit;

        } else {

            $message = "Erreur lors de la publication du trajet.";
        }

        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Publier un trajet - CovoitGo</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FAF9F6] min-h-screen">

    <nav class="bg-white px-8 py-5 shadow-sm flex justify-between">

        <a href="../index.php" class="text-2xl font-bold text-orange-500">
            CovoitGo
        </a>

        <a href="../users/logout.php" class="text-gray-600">
            Déconnexion
        </a>

    </nav>

    <main class="max-w-xl mx-auto px-5 py-12">

        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            Publier un trajet
        </h1>

        <p class="text-gray-500 mb-8">
            Partagez votre trajet avec d'autres voyageurs.
        </p>

        <?php if ($message != ""): ?>

            <p class="bg-red-100 text-red-600 p-3 rounded-lg mb-5">
                <?= htmlspecialchars($message) ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="create.php"
              class="bg-white p-7 rounded-2xl shadow-sm space-y-5">

            <div>
                <label class="block mb-2 font-medium">Ville de départ</label>
                <input type="text" name="departure" required
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 font-medium">Ville d'arrivée</label>
                <input type="text" name="arrival" required
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 font-medium">Date</label>
                <input type="date" name="date" required
                       min="<?= date('Y-m-d') ?>"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 font-medium">Heure de départ</label>
                <input type="time" name="time" required
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 font-medium">Prix (DH)</label>
                <input type="number" name="price" min="0" step="0.01" required
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 font-medium">Places disponibles</label>
                <input type="number" name="seats" min="1" required
                       class="w-full border rounded-lg p-3">
            </div>

            <button type="submit"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold p-3 rounded-lg">
                Publier le trajet
            </button>

        </form>

    </main>

</body>
</html>
