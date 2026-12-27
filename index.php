<?php

session_start();

require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $departure = trim($_POST["departure"] ?? "");
    $destination = trim($_POST["destination"] ?? "");
    $date = $_POST["date"] ?? "";

    if ($departure != "" && $destination != "") {

        $query = "SELECT trips.*, users.full_name
                  FROM trips
                  INNER JOIN users ON trips.driver_id = users.id
                  WHERE depatrure_city LIKE ?
                  AND arrial_cty LIKE ?";

        if (!empty($date)) {
            $query .= " AND trip_date = ?";
        }

        $stmt = mysqli_prepare($connexion, $query);

        $departureSearch = "%" . $departure . "%";
        $destinationSearch = "%" . $destination . "%";

        if (!empty($date)) {
            mysqli_stmt_bind_param($stmt, "sss", $departureSearch, $destinationSearch, $date);
        } else {
            mysqli_stmt_bind_param($stmt, "ss", $departureSearch, $destinationSearch);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

    } else {
        $message = "Veuillez remplir les champs obligatoires.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CovoitGo - Voyagez autrement</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#F47735',
                            dark: '#D95C20',
                            light: '#FFF1E8'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FAF9F6;
        }

        .hero-bg {
            background: linear-gradient(110deg, #211C19 0%, #39302A 100%);
        }
    </style>
</head>

<body class="text-gray-800">

<header class="bg-white border-b border-gray-100">
    <nav class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

        <a href="index.php" class="text-2xl font-extrabold tracking-tight">
            Covoit<span class="text-brand">Go.</span>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
            <a href="index.php" class="text-brand">Accueil</a>
            <a href="#trajets" class="hover:text-brand">Trouver un trajet</a>
            <a href="#comment" class="hover:text-brand">Comment ça marche</a>
        </div>

        <div class="flex items-center gap-3">
            <?php if (isset($_SESSION["user_id"])) : ?>

                <span class="text-sm font-semibold text-gray-600">
                    <?= htmlspecialchars($_SESSION["user_name"]) ?>
                </span>

                <a href="users/logout.php" class="text-sm font-semibold hover:text-brand">
                    Déconnexion
                </a>

            <?php else : ?>

                <a href="users/login.php" class="text-sm font-semibold hover:text-brand">
                    Connexion
                </a>

            <?php endif; ?>

            <a href="trips/create.php" class="bg-brand hover:bg-brand-dark text-white px-5 py-3 rounded-xl text-sm font-bold transition">
                Publier un trajet
            </a>
        </div>

    </nav>
</header>

<section class="hero-bg text-white">
    <div class="max-w-7xl mx-auto px-6 py-20 md:py-28">

        <div class="max-w-2xl">
            <span class="text-brand font-bold text-sm uppercase tracking-widest">
                Le voyage commence ici
            </span>

            <h1 class="text-4xl md:text-6xl font-bold leading-tight mt-5">
                Partagez la route,
                <span class="text-brand">pas les frais.</span>
            </h1>

            <p class="text-gray-300 mt-6 text-lg leading-relaxed">
                Voyagez partout au Maroc. Trouvez votre trajet,
                partagez votre voyage et rencontrez de nouvelles personnes.
            </p>
        </div>

        <form action="index.php" method="POST"
              class="bg-white text-gray-800 rounded-2xl p-5 mt-12 shadow-2xl grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <label>Départ</label>
                <input name="departure" type="text" placeholder="Ville de départ" required
                       class="w-full mt-2 p-3 bg-gray-50 rounded-lg">
            </div>

            <div>
                <label>Destination</label>
                <input name="destination" type="text" placeholder="Où allez-vous ?" required
                       class="w-full mt-2 p-3 bg-gray-50 rounded-lg">
            </div>

            <div>
                <label>Date</label>
                <input name="date" type="date"
                       class="w-full mt-2 p-3 bg-gray-50 rounded-lg">
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full bg-brand hover:bg-brand-dark text-white font-bold p-3 rounded-lg transition">
                    Rechercher →
                </button>
            </div>

        </form>

        <?php if ($message != "") : ?>
            <p class="bg-white text-red-600 p-4 mt-4 rounded-lg">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-10">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

        <div class="bg-white p-6 rounded-2xl border border-gray-100">
            <p class="text-gray-500 text-sm">Voyages partagés</p>
            <h3 class="text-3xl font-bold mt-2">1 250+</h3>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100">
            <p class="text-gray-500 text-sm">Utilisateurs actifs</p>
            <h3 class="text-3xl font-bold mt-2">3 800+</h3>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100">
            <p class="text-gray-500 text-sm">Villes desservies</p>
            <h3 class="text-3xl font-bold mt-2">25+</h3>
        </div>

    </div>
</section>

<section id="trajets" class="max-w-7xl mx-auto px-6 py-12">

    <div class="mb-8">
        <span class="text-brand text-sm font-bold uppercase tracking-wider">
            Nos destinations
        </span>

        <h2 class="text-3xl font-bold mt-2">Trajets disponibles</h2>

        <p class="text-gray-500 mt-2">
            Découvrez les prochains voyages proposés.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php if (isset($result) && mysqli_num_rows($result) > 0) : ?>

            <?php while ($trip = mysqli_fetch_assoc($result)) : ?>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">

                    <h3 class="text-xl font-bold">
                        <?= htmlspecialchars($trip["depatrure_city"]) ?>
                        →
                        <?= htmlspecialchars($trip["arrial_cty"]) ?>
                    </h3>

                    <p class="text-gray-500 mt-3">
                        Conducteur : <?= htmlspecialchars($trip["full_name"]) ?>
                    </p>

                    <p class="text-gray-500 mt-2">
                        Date : <?= htmlspecialchars($trip["trip_date"]) ?>
                    </p>

                    <p class="text-gray-500 mt-2">
                        Prix : <?= htmlspecialchars($trip["price"]) ?> DH
                    </p>

                    <p class="text-gray-500 mt-2">
                        Places disponibles : <?= htmlspecialchars($trip["available_seats"]) ?>
                    </p>

                </div>

            <?php endwhile; ?>

        <?php elseif (isset($result)) : ?>

            <p class="text-gray-500">Aucun trajet trouvé.</p>

        <?php else : ?>

            <p class="text-gray-500">Recherchez un trajet pour afficher les résultats.</p>

        <?php endif; ?>

    </div>

</section>

<section id="comment" class="bg-white py-16 mt-10">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-12">
            <span class="text-brand text-sm font-bold uppercase">Simple et rapide</span>
            <h2 class="text-3xl font-bold mt-3">Comment ça marche ?</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            <div class="text-center">
                <div class="bg-brand-light text-brand w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-bold mx-auto">
                    01
                </div>
                <h3 class="font-bold text-xl mt-5">Recherchez</h3>
                <p class="text-gray-500 mt-3">
                    Choisissez votre ville de départ et votre destination.
                </p>
            </div>

            <div class="text-center">
                <div class="bg-brand-light text-brand w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-bold mx-auto">
                    02
                </div>
                <h3 class="font-bold text-xl mt-5">Réservez</h3>
                <p class="text-gray-500 mt-3">
                    Sélectionnez un trajet et le nombre de places souhaité.
                </p>
            </div>

            <div class="text-center">
                <div class="bg-brand-light text-brand w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-bold mx-auto">
                    03
                </div>
                <h3 class="font-bold text-xl mt-5">Voyagez</h3>
                <p class="text-gray-500 mt-3">
                    Retrouvez votre conducteur et profitez du voyage.
                </p>
            </div>

        </div>
    </div>
</section>

<footer class="bg-[#211C19] text-white py-10">
    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between gap-6">

        <div>
            <h2 class="text-2xl font-extrabold">
                Covoit<span class="text-brand">Go.</span>
            </h2>
            <p class="text-gray-400 text-sm mt-3">
                Le covoiturage autrement.
            </p>
        </div>

        <p class="text-gray-400 text-sm">
            © 2026 CovoitGo. Tous droits réservés.
        </p>

    </div>
</footer>

</body>
</html>
