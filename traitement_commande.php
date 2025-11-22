<?php
session_start();
include "includes/db.php";
include "includes/header.php";
include "includes/navbar.php";

// Vérification connexion
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

if (empty($_SESSION['panier'])) {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-warning p-4 shadow'>Votre panier est vide.</div>
            <a href='index.php' class='btn btn-primary mt-3 px-4'>Retour à la boutique</a>
          </div>";
    include "includes/footer.php";
    exit;
}

// ------ Récupération formulaire ------
$nom        = $_POST['nom'];
$adresse    = $_POST['adresse'];
$ville      = $_POST['ville'];
$postal     = $_POST['postal'];
$telephone  = $_POST['telephone'];
$paiement   = $_POST['paiement'];

$id_user = $_SESSION['user']['id'];
$date    = date("Y-m-d H:i:s");

// ------ Calcul total ------
$total = 0;
foreach ($_SESSION['panier'] as $id => $qte) {
    $prod = $conn->query("SELECT prix FROM produits WHERE id=$id")->fetch_assoc();
    $total += $prod['prix'] * $qte;
}

// ------ Numéro de commande ------
$last = $conn->query("SELECT id FROM commandes ORDER BY id DESC LIMIT 1")->fetch_assoc();
$nextId = ($last) ? $last['id'] + 1 : 1;

$numero_commande = "CMD-" . str_pad($nextId, 4, "0", STR_PAD_LEFT);

// ------ Insertion commande ------
$sql = "INSERT INTO commandes(
            id_user, nom, adresse, ville, code_postal, telephone,
            paiement, date_commande, total, numero_commande
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "issssssdds",
    $id_user, $nom, $adresse, $ville, $postal, $telephone,
    $paiement, $date, $total, $numero_commande
);
$stmt->execute();

$id_commande = $stmt->insert_id;

// ------ Détails commande ------
foreach ($_SESSION['panier'] as $id => $qte) {
    $prod = $conn->query("SELECT prix FROM produits WHERE id=$id")->fetch_assoc();
    $prix = $prod['prix'];

    $sql = "INSERT INTO commandes_details(id_commande, id_produit, quantite, prix_unitaire)
            VALUES (?, ?, ?, ?)";
    $stmt2 = $conn->prepare($sql);
    $stmt2->bind_param("iiid", $id_commande, $id, $qte, $prix);
    $stmt2->execute();
}

// ------ Vider panier ------
unset($_SESSION['panier']);

$formattedDate = date("d/m/Y à H:i", strtotime($date));
?>

<style>
/* --- STYLE PREMIUM --- */

.confirm-box {
    border-radius: 18px;
    padding: 30px;
    background: #ffffff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    animation: fadeIn .5s ease-in-out;
}

.dark-mode .confirm-box {
    background: #1e1e1e;
    border: 1px solid #333;
    color: white;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.badge-success-custom {
    background: #28a745;
    padding: 10px 20px;
    border-radius: 30px;
    color: white;
    font-size: 1.1rem;
    display: inline-block;
    margin-bottom: 15px;
}

.info-box {
    padding: 12px 18px;
    background: #f8f9fa;
    border-radius: 12px;
}

.dark-mode .info-box {
    background: #262626;
}

.btn-retour {
    padding: 12px 25px;
    border-radius: 12px;
    transition: .2s;
}

.btn-retour:hover {
    transform: translateY(-3px);
}
</style>

<div class="container mt-5">

    <div class="confirm-box mx-auto" style="max-width: 650px;">

        <div class="text-center">
            <span class="badge-success-custom">✔ Commande confirmée</span>
        </div>

        <h2 class="text-center fw-bold mb-3">Merci pour votre achat ! 🎉</h2>

        <p class="text-center mb-4">
           Votre commande a été enregistrée avec succès.<br>
           Nous vous contacterons bientôt pour la livraison.
        </p>

        <hr>

        <h4 class="fw-bold mb-3">📄 Détails</h4>

        <div class="info-box mb-3">
            <strong>Numéro :</strong> <?= $numero_commande ?><br>
            <strong>Date :</strong> <?= $formattedDate ?>
        </div>

        <h4 class="fw-bold mt-4 mb-3">📦 Livraison</h4>

        <div class="info-box mb-3">
            <?= htmlspecialchars($nom) ?><br>
            <?= nl2br(htmlspecialchars($adresse)) ?><br>
            <?= htmlspecialchars($postal) ?> <?= htmlspecialchars($ville) ?><br>
            <strong>Téléphone :</strong> <?= htmlspecialchars($telephone) ?>
        </div>

        <h4 class="fw-bold mt-4 mb-3">💳 Paiement</h4>

        <div class="info-box mb-3">
            <strong>Méthode :</strong> <?= ucfirst($paiement) ?><br>
            <strong>Total payé :</strong> <?= number_format($total, 2); ?> €
        </div>

        <div class="text-center mt-4">
            <a href="generer_recu.php?id=<?= $id_commande ?>" class="btn btn-outline-dark btn-retour me-2">
                📄 Télécharger le reçu
            </a>

            <a href="index.php" class="btn btn-primary btn-retour">
                🏠 Retour à l'accueil
            </a>
        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>
