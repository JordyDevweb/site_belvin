<?php
session_start();

include "includes/db.php";
include "includes/header.php";
include "includes/navbar.php";

// Initialisation du panier
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Actions
$action = $_GET['action'] ?? null;
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ajouter
if ($action === "add" && $id > 0) {
    $_SESSION['panier'][$id] = ($_SESSION['panier'][$id] ?? 0) + 1;
    header("Location: panier.php");
    exit;
}

// Modifier quantité
if ($action === "update" && $id > 0) {
    $qty = max(1, intval($_GET['qty']));
    $_SESSION['panier'][$id] = $qty;
    header("Location: panier.php");
    exit;
}

// Supprimer
if ($action === "remove" && $id > 0) {
    unset($_SESSION['panier'][$id]);
    header("Location: panier.php");
    exit;
}
?>

<style>
/* --- STYLE PREMIUM POUR LE PANIER --- */

.table tbody tr {
    transition: .2s;
}
.table tbody tr:hover {
    background: rgba(0,0,0,0.05);
}

.dark-mode .table tbody tr:hover {
    background: rgba(255,255,255,0.05);
}

/* Image produit */
.panier-img {
    height: 70px;
    width: 70px;
    object-fit: cover;
    border-radius: 10px;
}

/* Bouton supprimer */
.btn-remove {
    transition: .2s;
}
.btn-remove:hover {
    transform: scale(1.08);
}

/* Input quantité */
.qty-input {
    border-radius: 8px;
    text-align: center;
}

/* TOTAL */
.total-box {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
    display: inline-block;
}

.dark-mode .total-box {
    background: #1e1e1e;
    border: 1px solid #333;
}

/* Bouton commande */
.btn-commande {
    padding: 12px 25px;
    border-radius: 12px;
    transition: .2s;
    font-size: 1.2rem;
}

.btn-commande:hover {
    transform: translateY(-3px);
}
</style>

<div class="container mt-5">

    <h2 class="text-center fw-bold mb-4">🛒 Votre panier</h2>

    <?php if (empty($_SESSION['panier'])): ?>

        <div class="alert alert-info text-center p-4">
            <h4>Votre panier est vide</h4>
            <a href="index.php" class="btn btn-primary mt-3 px-4">Retour à la boutique</a>
        </div>

    <?php else: ?>

        <div class="table-responsive shadow-sm rounded">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $total = 0;

                foreach ($_SESSION['panier'] as $id => $qty):
                    $prod = $conn->query("SELECT * FROM produits WHERE id=$id")->fetch_assoc();
                    if (!$prod) continue;

                    $ligne_total = $prod['prix'] * $qty;
                    $total += $ligne_total;
                ?>

                    <tr>
                        <td>
                            <img src="uploads/<?= $prod['image']; ?>" class="panier-img shadow-sm">
                        </td>

                        <td class="fw-bold"><?= $prod['nom']; ?></td>

                        <td>
                            <form method="GET" class="d-flex align-items-center">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" value="<?= $id ?>">

                                <input type="number" name="qty" 
                                       value="<?= $qty ?>" 
                                       min="1"
                                       class="form-control qty-input w-50">

                                <button class="btn btn-primary btn-sm ms-2">OK</button>
                            </form>
                        </td>

                        <td class="text-success fw-bold">
                            <?= number_format($prod['prix'], 2); ?> €
                        </td>

                        <td class="fw-bold">
                            <?= number_format($ligne_total, 2); ?> €
                        </td>

                        <td>
                            <a href="panier.php?action=remove&id=<?= $id ?>"
                               class="btn btn-danger btn-sm btn-remove">
                                ❌
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="text-end mt-4">

            <div class="total-box shadow-sm">
                <h4>Total à payer :</h4>
                <h2 class="fw-bold text-success"><?= number_format($total, 2); ?> €</h2>
            </div>

            <?php if (isset($_SESSION['user'])): ?>
                <a href="passer_commande.php" class="btn btn-success btn-lg btn-commande mt-3">
                    ✔ Passer la commande
                </a>
            <?php else: ?>
                <div class="alert alert-warning text-center mt-3">
                    Vous devez être connecté pour commander.
                    <br>
                    <a href="auth/login.php" class="btn btn-primary mt-3">Connexion</a>
                </div>
            <?php endif; ?>

        </div>

    <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>
