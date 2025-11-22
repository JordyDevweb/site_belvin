<?php
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'];
$prod = $conn->query("SELECT * FROM produits WHERE id = $id")->fetch_assoc();

if(isset($_POST['submit'])){

    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];

    if(!empty($_FILES['image']['name'])){
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "../uploads/" . $image);
    } else {
        $image = $prod['image'];
    }

    $sql = "UPDATE produits 
            SET nom='$nom', description='$description', prix='$prix', image='$image'
            WHERE id=$id";

    $conn->query($sql);

    header("Location: produits.php");
    exit;
}
?>

<div class="container mt-4">
    <h2>Modifier le produit</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= $prod['nom'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required><?= $prod['description'] ?></textarea>
        </div>

        <div class="mb-3">
            <label>Prix (€)</label>
            <input type="number" step="0.01" name="prix" class="form-control" value="<?= $prod['prix'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Changer l'image (optionnel)</label>
            <input type="file" name="image" class="form-control">
            <img src="../uploads/<?= $prod['image'] ?>" width="80" class="mt-2">
        </div>

        <button type="submit" name="submit" class="btn btn-primary w-100">Modifier</button>

    </form>
</div>

<?php include "../includes/footer.php"; ?>
