<?php

session_start();

require_once __DIR__ . "/../config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email == "" || $password == "") {

        $message = "Veuillez remplir tous les champs.";

    } else {

        $query = "SELECT id, full_name, password FROM users WHERE email = ?";

        $stmt = mysqli_prepare($connexion, $query);

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user["password"])) {

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["full_name"];

                header("Location: ../index.php");
                exit;

            } else {

                $message = "Email ou mot de passe incorrect.";

            }

        } else {

            $message = "Email ou mot de passe incorrect.";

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

    <title>Connexion - CovoitGo</title>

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
            Connexion
        </h1>

        <p class="text-gray-500 mt-2">
            Connectez-vous à votre compte CovoitGo.
        </p>

        <?php if ($message != "") : ?>

            <p class="mt-5 p-3 rounded-lg bg-orange-50 text-brand-dark">
                <?= htmlspecialchars($message) ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="login.php" class="mt-6 space-y-4">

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
                    Mot de passe
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:border-brand"
                    placeholder="Votre mot de passe"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3 rounded-lg transition"
            >
                Se connecter
            </button>

        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Vous n'avez pas de compte ?
            <a href="register.php" class="text-brand font-bold">
                Inscrivez-vous
            </a>
        </p>

        <a href="../index.php" class="block text-center text-sm text-gray-500 mt-5">
            Retour à l'accueil
        </a>

    </div>

</body>
</html>
