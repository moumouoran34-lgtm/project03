<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') { header('Location: ../login.php'); exit; }
$where = '';
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = $_GET['type'];
    $where .= " AND r.type_id=$type";
}
if (isset($_GET['region']) && $_GET['region'] != '') {
    $region = $_GET['region'];
    $where .= " AND r.region_id=$region";
}
if (isset($_GET['statut']) && $_GET['statut'] != '') {
    $statut = $_GET['statut'];
    $where .= " AND r.statut_id=$statut";
}
$sql = "SELECT r.*, u.nom as client_nom, t.nom as type_nom, g.nom as region_nom, s.nom as statut_nom FROM reclamations r JOIN utilisateurs u ON r.utilisateur_id=u.id JOIN types_reclamation t ON r.type_id=t.id JOIN regions g ON r.region_id=g.id JOIN statuts s ON r.statut_id=s.id WHERE 1 $where ORDER BY r.date_creation DESC";
$res = mysqli_query($conn, $sql);
$types = mysqli_query($conn, "SELECT * FROM types_reclamation");
$regions = mysqli_query($conn, "SELECT * FROM regions");
$statuts = mysqli_query($conn, "SELECT * FROM statuts");
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord administrateur</title>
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
          <a class="nav-link active" href="dashboard.php">Dashboard</a>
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
            <div class="col-12 col-md-12">
                <div class="card">
                    <div class="card-header">Tableau de bord administrateur</div>
                    <div class="card-body">
                        <form method="get" class="mb-3">
                            <div class="row g-2">
                                <div class="col">
                                    <select name="type" class="form-control">
                                        <option value="">Type</option>
                                        <?php while($t = mysqli_fetch_assoc($types)) { echo '<option value="'.$t['id'].'">'.$t['nom'].'</option>'; } ?>
                                    </select>
                                </div>
                                <div class="col">
                                    <select name="region" class="form-control">
                                        <option value="">Région</option>
                                        <?php while($r = mysqli_fetch_assoc($regions)) { echo '<option value="'.$r['id'].'">'.$r['nom'].'</option>'; } ?>
                                    </select>
                                </div>
                                <div class="col">
                                    <select name="statut" class="form-control">
                                        <option value="">Statut</option>
                                        <?php while($s = mysqli_fetch_assoc($statuts)) { echo '<option value="'.$s['id'].'">'.$s['nom'].'</option>'; } ?>
                                    </select>
                                </div>
                                <div class="col">
                                    <button type="submit" class="btn btn-complaint">Filtrer</button>
                                </div>
                            </div>
                        </form>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Type</th>
                                    <th>Région</th>
                                    <th>Description</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($res)) { ?>
                                <tr>
                                    <td><?php echo $row['client_nom']; ?></td>
                                    <td><?php echo $row['type_nom']; ?></td>
                                    <td><?php echo $row['region_nom']; ?></td>
                                    <td><?php echo $row['description']; ?></td>
                                    <td><?php echo $row['statut_nom']; ?></td>
                                    <td><?php echo $row['date_creation']; ?></td>
                                    <td><a href="gerer_reclamation.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Traiter</a></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <a href="logout.php" class="btn btn-secondary float-end">Déconnexion</a>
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