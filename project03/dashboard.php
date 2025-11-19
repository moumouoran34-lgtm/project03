<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Aya-ExpressDZ</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="nouvelle_reclamation.php">Déposer réclamation</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="mes_reclamations.php">Mes réclamations</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Déconnexion</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<section class="dashboard-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-header">Bienvenue <?php echo $_SESSION['user_nom']; ?> à Oran</div>
                    <div class="card-body text-center">
                        <a href="nouvelle_reclamation.php" class="btn btn-complaint mb-2">Déposer une réclamation</a>
                        <a href="mes_reclamations.php" class="btn btn-secondary mb-2">Suivi de vos réclamations</a>
                        <a href="logout.php" class="btn btn-danger mb-2">Déconnexion</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="footer mt-5">
    Aya-ExpressDZ &copy; 2025. Tous droits réservés.
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>