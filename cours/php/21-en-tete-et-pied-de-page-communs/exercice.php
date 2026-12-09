<?php
if (isset($_POST['pseudo']) && !empty($_POST['pseudo'])) {
    $pseudoSaisi = htmlspecialchars($_POST['pseudo']);
    $messageAccueil = '<p>Bienvenue, ' . $pseudoSaisi . ' !</p>';
} else {
    $messageAccueil = '';
}
?>
<?php
if (isset($_POST['Nequipe']) && !empty($_POST['Nequipe'])) {
    $NequipeSaisi = htmlspecialchars($_POST['Nequipe']);
    $messageAccueilE = '<p>Bienvenue, ' . $NequipeSaisi . ' !</p>';
} else {
    $messageAccueilE = '';
}
?>
<?php
if (isset($_GET['pseudo'])) {
    $pseudoJoueur = htmlspecialchars($_GET['pseudo']);
    $message = 'Pseudo demandé : ' . $pseudoJoueur;
} else {
    $message = 'Aucun pseudo demandé pour le moment.';
}

$titrePage = 'Fiche joueur';
include 'entete.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Exercice</title>
</head>
<body>
  <h1>Rejoindre la compétition</h1>
  <?php echo $messageAccueilE; ?>
  <form method="post" action="exercice.php">
    <label for="Nequipe">Choisir un nom d?equipe :</label>
    <input type="text" id="Nequipe" name="Nequipe" required>
    <button type="submit">Valider</button>
  </form>
  <?php echo $messageAccueil; ?>
  <form method="post" action="exercice.php">
    <label for="pseudo">Choisir un pseudo :</label>
    <input type="text" id="pseudo" name="pseudo" required>
    <button type="submit">Valider</button>
  </form>
</body>
</html>
<?php include 'pied.php'; ?>
