
<?php

require_once "config.php";

$mesage = "";

if (isset($_POST["submit"])){
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (full_name, email, phone, password, created_at)
        VALUES(?, ?, ?, ?, NOW())";

    $stmt = mysqli_prepare($connexion , $query);
    mysqli_stmt_bind_param($stmt , "ssss" , $name , $email ,$phone , $password);

    if(mysqli_stmt_execute($stmt)){
        $message ="Compte créé avec succès";
    }else{
        $mesage = "Erreur lors de l'inscription";
    }

    mysqli_stmt_close($stmt);

}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | CovoitGo</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">

    <nav class="px-6 md:px-16 py-6 flex justify-between items-center bg-white border-b border-gray-100">

                <a href="config.php" class="text-2xl font-extrabold text-green-700">
                     Covoit<span class="text-gray-900">Go.</span>
                </a>


        <a href="config.php" class="text-sm font-semibold text-gray-600 hover:text-green-700">
            Retour à l'accueil
        </a>

    </nav>

    <main class="min-h-[85vh] flex items-center justify-center px-4 py-12">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl shadow-gray-200/60 p-8 md:p-10">

            <div class="text-center mb-8">

                <div class="w-14 h-14 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center mx-auto mb-5 text-2xl">
                    🚗
                </div>

                <h1 class="text-3xl font-extrabold text-gray-900">
                    Créer un compte
                </h1>

                <p class="text-gray-500 mt-2 text-sm">
                    Rejoignez la communauté CovoitGo.
                </p>

            </div>

            <?php if (!empty($message)) { ?>

                <div class="mb-5 p-3 rounded-lg bg-green-50 text-green-700 text-sm text-center">
                    <?= htmlspecialchars($message) ?>
                </div>

            <?php } ?>

            <form action="register.php" method="POST" class="space-y-5">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Nom complet
                    </label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Votre nom complet"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100 transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Adresse email
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="exemple@email.com"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100 transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Téléphone
                    </label>

                    <input
                        type="tel"
                        name="phone"
                        placeholder="06XXXXXXXX"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100 transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Créer un mot de passe"
                        required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100 transition">
                </div>

                <button
                    type="submit"
                    name="submit"
                    class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-3.5 rounded-xl transition duration-200 shadow-lg shadow-green-700/20">

                    Créer mon compte

                </button>

            </form>

            <p class="text-center text-sm text-gray-500 mt-7">
                Vous avez déjà un compte ?

                <a href="login.php" class="text-green-700 font-bold hover:underline">
                    Se connecter
                </a>
            </p>

        </div>

    </main>

    <footer class="text-center py-5 text-gray-400 text-xs">
        © 2026 CovoitGo. Tous droits réservés.
    </footer>

</body>
</html>
