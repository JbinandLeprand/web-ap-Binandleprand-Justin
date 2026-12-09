<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}
$equipes = $pdo->query('SELECT * FROM equipe')->fetchAll();
$lignesTableau = '';

foreach ($equipes as $equipe) {
    $lignesTableau .= '<tr><td>' . htmlspecialchars($equipe['nom']) . '</td><td>' . htmlspecialchars($equipe['annee_creation']) . '</td><td>' . $equipe['logo'] . '</td></tr>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Effectif complet</title>
</head>
<body>
  <h1>Effectif complet de la compétition</h1>
  <table>
    <thead>
      <tr>
        <th>Nom</th>
        <th>Annee Creation</th>
        <th>Logo</th>
      </tr>
    </thead>
    <tbody>
      <?php echo $lignesTableau; ?>
    </tbody>
  </table>
</body>
</html>
