<?php
session_start();
include '../db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
if (!isset($_GET['id'])) { header('Location: dashboard.php'); exit; }
$id = $_GET['id'];
$sql = "SELECT r.*, u.nom as client_nom, t.nom as type_nom, g.nom as region_nom, s.nom as statut_nom FROM reclamations r JOIN utilisateurs u ON r.utilisateur_id=u.id JOIN types_reclamation t ON r.type_id=t.id JOIN regions g ON r.region_id=g.id JOIN statuts s ON r.statut_id=s.id WHERE r.id=$id";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);
$statuts = mysqli_query($conn, "SELECT * FROM statuts");
if (isset($_POST['statut'])) {
    $statut = $_POST['statut'];
    mysqli_query($conn, "UPDATE reclamations SET statut_id=$statut WHERE id=$id");
    header('Location: dashboard.php');
    exit;
}
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Traitement des réclamations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="../index.php">Aya-ExpressDZ</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="#">Gérer réclamation</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Déconnexion</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<section class="admin-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-7">
                <div class="card">
                    <div class="card-header">Traitement des réclamations</div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label>Client</label>
                                <input type="text" class="form-control" value="<?php echo $row['client_nom']; ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label>Type</label>
                                <input type="text" class="form-control" value="<?php echo $row['type_nom']; ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label>Région</label>
                                <input type="text" class="form-control" value="<?php echo $row['region_nom']; ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea class="form-control" disabled><?php echo $row['description']; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label>Statut</label>
                                <select name="statut" class="form-control">
                                    <?php while($s = mysqli_fetch_assoc($statuts)) { echo '<option value="'.$s['id'].'"'.($row['statut_id']==$s['id']?' selected':'').'>'.$s['nom'].'</option>'; } ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-complaint w-100">Mettre à jour</button>
                        </form>
                        <a href="dashboard.php" class="btn btn-secondary mt-3">Retour</a>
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