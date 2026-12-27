<?php

require_once __DIR__ . "/../config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name == "" || $email == "" || $phone == "" || $password == "") {

        $message = "Veuillez remplir tous les champs.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Adresse email invalide.";

    } else {

        $check = mysqli_prepare($connexion, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);

        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {

            $message = "Cette adresse email existe déjà.";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (full_name, email, phone, password, created_at)
                      VALUES (?, ?, ?, ?, NOW())";

            $stmt = mysqli_prepare($connexion, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $name,
                $email,
                $phone,
                $hashedPassword
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Compte créé avec succès.";

            } else {

                $message = "Erreur lors de la création du compte.";

            }

            mysqli_stmt_close($stmt);

        }

        mysqli_stmt_close($check);

    }

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inscription - CovoitGo</title>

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
</head>

<body class="bg-[#FAF9F6] min-h-screen flex items-center justify-center p-5">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-8">

        <a href="../index.php" class="text-2xl font-extrabold">
            Covoit<span class="text-brand">Go.</span>
        </a>

        <h1 class="text-2xl font-bold mt-8">
            Créer un compte
        </h1>

        <p class="text-gray-500 mt-2">
            Rejoignez CovoitGo et partagez vos trajets.
        </p>

        <?php if ($message != "") : ?>

            <p class="mt-5 p-3 rounded-lg bg-orange-50 text-brand-dark">
                <?= htmlspecialchars($message) ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="register.php" class="mt-6 space-y-4">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Nom complet
                </label>

                <input
                    type="text"
                    name="name"
                    required
                    class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:border-brand"
                    placeholder="Votre nom complet"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    required
                    class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:border-brand"
                    placeholder="exemple@email.com"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Téléphone
                </label>

                <input
                    type="tel"
                    name="phone"
                    required
                    class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:border-brand"
                    placeholder="Votre numéro de téléphone"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Mot de passe
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:border-brand"
                    placeholder="Minimum 8 caractères"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3 rounded-lg transition"
            >
                Créer mon compte
            </button>

        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Déjà inscrit ?
            <a href="login.php" class="text-brand font-bold">
                Connexion
            </a>
        </p>

        <a href="../index.php" class="block text-center text-sm text-gray-500 mt-5 hover:text-brand">
            Retour à l'accueil
        </a>

    </div>

</body>
</html>
