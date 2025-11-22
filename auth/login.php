<?php 
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

// Si l'utilisateur a envoyé le formulaire
if(isset($_POST['submit'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Vérifier si l'utilisateur existe
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){

        $user = $result->fetch_assoc();

        // Vérifier le mot de passe avec password_verify
        if(password_verify($password, $user['password'])){

            // Connexion OK → création de la session
            $_SESSION['user'] = [
                "id" => $user['id'],
                "nom" => $user['nom'],
                "email" => $user['email'],
                "role" => $user['role']
            ];

            // Redirection après connexion
            header("Location: ../index.php");
            exit;

        } else {
            $erreur = "Mot de passe incorrect.";
        }

    } else {
        $erreur = "Aucun compte trouvé avec cet email.";
    }
}
?>

<div class="container mt-5">

    <h2 class="mb-4">Connexion</h2>

    <?php if(isset($erreur)): ?>
        <div class="alert alert-danger"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Mot de passe :</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary w-100 mt-3">
            Se connecter
        </button>

        <p class="mt-3 text-center">
            Pas de compte ? <a href="register.php">Créer un compte</a>
        </p>

    </form>
</div>

<?php include "../includes/footer.php"; ?>
