
<?php

require_once "config.php";

if (isset($_POST["submit"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (full_name, email, phone, password, created_at)
              VALUES ('$name', '$email', '$phone', '$password', NOW())";

    if (mysqli_query($connexion, $query)) {
        echo "Compte créé avec succès";
    } else {
        echo "Erreur lors de l'inscription";
    }

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - CovoitGo</title>
</head>
<body>

    <h1>Créer un compte</h1>

    <form action="register.php" method="POST">

        <input type="text" name="name" placeholder="Nom complet">

        <input type="email" name="email" placeholder="Email">

        <input type="text" name="phone" placeholder="Téléphone">

        <input type="password" name="password" placeholder="Mot de passe">

        <button type="submit" name="submit">S'inscrire</button>

    </form>

</body>
</html>