<?php
$panier_count = (isset($_SESSION['panier']) && is_array($_SESSION['panier']))
                ? array_sum($_SESSION['panier'])
                : 0;
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
  <div class="container py-2">

    <!-- LOGO -->
    <a class="navbar-brand fw-bold fs-3 d-flex align-items-center" href="/EXAMEN/index.php">
      🛍️ <span class="ms-2">Boutique</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">

      <!-- BARRE DE RECHERCHE (corrigée) -->
      <form class="d-flex mx-auto w-50 search-bar" method="GET" action="recherche.php">
        <div class="input-group">
          <span class="input-group-text bg-white border-end-0 rounded-start">
            🔍
          </span>
          <input class="form-control border-start-0 rounded-end" 
                 type="search" 
                 name="q" 
                 placeholder="Chercher un produit..." 
                 required>
        </div>
      </form>

      <ul class="navbar-nav ms-auto align-items-center">

        <!-- PANIER -->
        <li class="nav-item me-3">
          <a class="nav-link position-relative fs-5" href="/EXAMEN/panier.php">
            🛒
            <?php if($panier_count > 0): ?>
              <span class="badge bg-danger position-absolute top-0 start-100 translate-middle p-2">
                <?= $panier_count ?>
              </span>
            <?php endif; ?>
          </a>
        </li>

        <?php if(isset($_SESSION['user'])): ?>

            <!-- NOM DU CLIENT -->
            <li class="nav-item me-3">
              <a class="nav-link fs-5" href="/EXAMEN/profil.php">
                👤 <?= $_SESSION['user']['nom'] ?>
              </a>
            </li>

            <!-- HISTORIQUE CLIENT -->
            <?php if($_SESSION['user']['role'] == 'client'): ?>
              <li class="nav-item me-3">
                <a class="nav-link" href="/EXAMEN/historique.php">📜 Mes commandes</a>
              </li>
            <?php endif; ?>

            <!-- ADMIN -->
            <?php if($_SESSION['user']['role'] == 'admin'): ?>
              <li class="nav-item me-3">
                <a class="nav-link text-warning fw-bold" href="/EXAMEN/admi/produits.php">
                  🛠️ Produits
                </a>
              </li>

              <li class="nav-item me-3">
                <a class="nav-link text-warning fw-bold" href="/EXAMEN/admi/commandes.php">
                  📦 Commandes
                </a>
              </li>
            <?php endif; ?>

            <!-- DECONNEXION -->
            <li class="nav-item">
              <a class="btn btn-outline-light" href="/EXAMEN/auth/logout.php">
                🚪 Déconnexion
              </a>
            </li>

        <?php else: ?>

            <li class="nav-item me-2">
              <a class="btn btn-primary" href="/EXAMEN/auth/login.php">
                🔐 Connexion
              </a>
            </li>

            <li class="nav-item">
              <a class="btn btn-success" href="/EXAMEN/auth/register.php">
                📝 Inscription
              </a>
            </li>

            <li class="nav-item me-3">
              <a class="nav-link text-warning fw-bold" href="/EXAMEN/admi/dashboard.php">
                📊 Dashboard
              </a>
            </li>

        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
