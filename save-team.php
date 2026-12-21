<?php
// Étape 7 : POST save-team.php (le formulaire « Enregistrer l'équipe ») enregistre l'équipe, puis redirige.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros (les TODO 3 et 4 sont dans my-teams.php).

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$team = getTeam();

$name = trim($_POST['name'] ?? '');
if ($name === '' || mb_strlen($name) > 40 || count($team) === 0) {
    header('Location: my-teams.php?error=1');
    exit;
}


$db = getPDO();

$stmt = $db->prepare('INSERT INTO team (name) VALUES (?)');
$stmt->execute([$name]);
$teamId = $db->lastInsertId();

$stmt = $db->prepare(
    'INSERT INTO team_member (team_id, pokemon_id, position)
     VALUES (?, ?, ?)'
);

foreach ($team as $index => $pokemon) {
    $stmt->execute([
        $teamId,
        $pokemon['id'],
        $index + 1
    ]);
}

header('Location: my-teams.php?saved=' . $teamId);
exit;