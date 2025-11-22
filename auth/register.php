<?php 
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

// Si on a envoyé le formulaire
if(isset($_POST['submit'])){
    
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirme = $_POST['confirme'];

    // Vérifier que les mots de passe matchent
    if($password !== $confirme){
        $erreur = "Les mots de passe ne correspondent pas.";
    }
    else {
        // Vérifier si l'email n'existe pas déjà
        $q = $conn->query("SELECT * FROM users WHERE email = '$email'");

        if($q->num_rows > 0){
            $erreur = "Cet email est déjà utilisé.";
        }
        else {
            // Hacher le mot de passe (sécurité RGPD)
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insérer l'utilisateur
            $sql = "INSERT INTO users(nom, email, password, role) 
                    VALUES ('$nom', '$email', '$hash', 'client')";

            if($conn->query($sql)){
                header("Location: login.php"); // vers connexion
                exit;
            } else {
                $erreur = "Erreur lors de l'inscription.";
            }
        }
    }
}
?>

<div class="container mt-5">

    <h2 class="mb-4">Créer un compte</h2>

    <?php if(isset($erreur)): ?>
        <div class="alert alert-danger"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label>Nom :</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Mot de passe :</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Confirmer le mot de passe :</label>
            <input type="password" name="confirme" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary w-100 mt-3">
            S'inscrire
        </button>

    </form>
</div>

<?php include "../includes/footer.php"; ?>
