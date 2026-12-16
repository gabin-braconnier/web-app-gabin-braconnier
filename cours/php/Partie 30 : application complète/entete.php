<?php if (!isset($titrePage)) {
    $titrePage = 'Compétition e-sport';
} ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?php echo $titrePage; ?></title>
</head>


<body>
    <nav>
        <a href="liste-joueurs.php">Joueurs</a>
        <a href="ajouter-joueur.php">Ajouter un joueur</a>
        <a href="ajouter-logo.php">Logo d'équipe</a>
    </nav>
    <?php if (isset($_SESSION['nom_affiche'])) { ?>
        <p>Connecté en tant que <?php echo htmlspecialchars($_SESSION['nom_affiche']); ?></p>
    <?php } ?>
