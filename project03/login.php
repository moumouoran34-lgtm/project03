<?php
session_start();
include 'db.php';
if (isset($_POST['nom']) && isset($_POST['motdepasse'])) {
    $nom = $_POST['nom'];
    $mdp = $_POST['motdepasse'];
    $sql = "SELECT * FROM utilisateurs WHERE nom='$nom'";
    $res = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($res)) {
        if (password_verify($mdp, $row['motdepasse'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_nom'] = $row['nom'];
            $_SESSION['user_type'] = $row['type'];
            if ($row['type'] === 'admin') {
                $_SESSION['admin_id'] = $row['id'];
                header('Location: admin/dashboard.php');
                exit;
            } else {
                header('Location: dashboard.php');
                exit;
            }
            exit;
        }
    }
    $erreur = "Nom ou mot de passe incorrect";
}
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connectez-vous à votre compte</title>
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
          <a class="nav-link" href="index.php">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="register.php">Register</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<section class="login-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-5">
                <div class="card">
                    <div class="card-header">Connectez-vous à votre compte</div>
                    <div class="card-body">
                        <?php if (isset($erreur)) { echo '<div class="alert alert-danger">'.$erreur.'</div>'; } ?>
                        <form method="post">
                            <div class="mb-3">
                                <label>Nom</label>
                                <input type="text" name="nom" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Mot de passe</label>
                                <input type="password" name="motdepasse" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-complaint w-100">Connexion</button>
                        </form>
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