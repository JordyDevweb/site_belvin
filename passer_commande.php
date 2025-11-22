<?php
session_start();
include "includes/db.php";
include "includes/header.php";
include "includes/navbar.php";

// Vérifier si utilisateur connecté
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php?error=connect");
    exit;
}

// Vérifier panier vide
if (empty($_SESSION['panier'])) {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-warning p-4 shadow-sm'>
                <h4>Votre panier est vide</h4>
                <a href='index.php' class='btn btn-primary mt-3 px-4'>Retour à la boutique</a>
            </div>
          </div>";
    include "includes/footer.php";
    exit;
}
?>

<style>
/* --- STYLE PREMIUM DU FORMULAIRE --- */

.paiement-card {
    border-radius: 15px;
    padding: 25px;
    background: #ffffff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    transition: .3s ease-in-out;
}

.paiement-card:hover {
    transform: translateY(-5px);
}

.section-title {
    font-size: 1.3rem;
    font-weight: bold;
    margin-bottom: 15px;
}

/* Mode sombre */
.dark-mode .paiement-card {
    background: #1e1e1e !important;
    color: white !important;
    border: 1px solid #333;
}

.dark-mode .form-control,
.dark-mode .form-select {
    background: #2c2c2c !important;
    color: white !important;
    border-color: #555 !important;
}

.dark-mode label {
    color: #ddd !important;
}

/* Bouton premium */
.btn-payer {
    padding: 12px 25px;
    font-size: 1.2rem;
    border-radius: 12px;
    transition: .2s;
}

.btn-payer:hover {
    transform: translateY(-3px);
}

/* Simulation CB */
.carte-box {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 12px;
    border-left: 4px solid #28a745;
}

.dark-mode .carte-box {
    background: #262626;
    border-left-color: #28a745;
}
</style>

<div class="container mt-5">
    <h2 class="text-center fw-bold mb-4">💳 Informations de paiement</h2>

    <div class="paiement-card mx-auto" style="max-width: 650px;">

        <form method="POST" action="traitement_commande.php">

            <!-- SECTION INFO PERSO -->
            <div class="section-title">👤 Informations personnelles</div>

            <div class="mb-3">
                <label>Nom complet</label>
                <input type="text" name="nom" class="form-control" required
                       value="<?= $_SESSION['user']['nom']; ?>">
            </div>

            <div class="mb-3">
                <label>Adresse</label>
                <input type="text" name="adresse" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Ville</label>
                    <input type="text" name="ville" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Code postal</label>
                    <input type="text" name="postal" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Téléphone</label>
                <input type="text" name="telephone" class="form-control" required>
            </div>


            <!-- SECTION MODE DE PAIEMENT -->
            <div class="section-title mt-4">💰 Méthode de paiement</div>

            <select name="paiement" id="paiement" class="form-select mb-4" required>
                <option value="">Choisir...</option>
                <option value="carte">Carte bancaire</option>
                <option value="paypal">PayPal</option>
                <option value="livraison">Paiement à la livraison</option>
            </select>


            <!-- FORMULAIRE CB PREMIUM -->
            <div id="carte_infos" style="display:none;">
                <div class="carte-box">

                    <div class="mb-3">
                        <label>Numéro de carte</label>
                        <input type="text" name="cb_numero" maxlength="16" 
                               class="form-control" placeholder="1234 5678 9012 3456">
                    </div>

                    <div class="mb-3">
                        <label>Nom sur la carte</label>
                        <input type="text" name="cb_nom"
                               class="form-control" placeholder="Ex : Jean Dupont">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Expiration</label>
                            <input type="text" name="cb_exp" class="form-control" placeholder="MM/AA">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>CVV</label>
                            <input type="text" name="cb_cvv" maxlength="3"
                                   class="form-control" placeholder="123">
                        </div>
                    </div>

                    <p class="text-muted mt-2" style="font-size: 0.9rem;">
                        ⚠️ Ceci est uniquement une <strong>simulation</strong>.
                    </p>
                </div>
            </div>

            <!-- BOUTON -->
            <button class="btn btn-success w-100 btn-lg btn-payer mt-4">
                ✔ Valider et payer
            </button>

        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>

<script>
// Afficher / cacher les champs CB
document.getElementById("paiement").addEventListener("change", function() {
    document.getElementById("carte_infos").style.display =
        (this.value === "carte") ? "block" : "none";
});
</script>
