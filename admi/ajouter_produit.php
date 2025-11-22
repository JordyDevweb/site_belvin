<?php
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['submit'])){

    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];

    // Upload image
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/" . $image);

    $sql = "INSERT INTO produits(nom, description, prix, image)
            VALUES ('$nom', '$description', '$prix', '$image')";

    if($conn->query($sql)){
        header("Location: produits.php");
        exit;
    } else {
        echo "<div class='container mt-4 alert alert-danger'>Erreur lors de l'ajout.</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Ajouter un produit</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Nom du produit</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Prix (€)</label>
            <input type="number" step="0.01" name="prix" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Image du produit</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success w-100">Ajouter</button>

    </form>
</div>

<?php include "../includes/footer.php"; ?>
