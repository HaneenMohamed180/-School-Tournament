<?php 
$pageTitle = "Matches";
include 'includes/header.php';

function updateTeamStats($pdo, $teamId, $gf, $ga) {
    $points = 0;
    if ($gf > $ga) $points = 3;
    elseif ($gf == $ga) $points = 1;

    $stmt = $pdo->prepare("UPDATE teams SET
        points = points + ?,
        goals_scored = goals_scored + ?,
        goals_conceded = goals_conceded + ?
        WHERE id = ?");
    $stmt->execute([$points, $gf, $ga, $teamId]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO matches 
        (team1_id, team2_id, team1_goals, team2_goals, match_date)
        VALUES (?, ?, ?, ?, ?)");

    $stmt->execute([
        $_POST['team1'],
        $_POST['team2'],
        $_POST['g1'],
        $_POST['g2'],
        $_POST['date']
    ]);

    updateTeamStats($pdo, $_POST['team1'], $_POST['g1'], $_POST['g2']);
    updateTeamStats($pdo, $_POST['team2'], $_POST['g2'], $_POST['g1']);

    $pdo->commit();
}

$teams = $pdo->query("SELECT * FROM teams")->fetchAll();
?>

<h2>Add Match</h2>

<form method="post" class="row g-2">
    <select name="team1" class="form-control col">
        <?php foreach($teams as $t): ?>
        <option value="<?= $t['id'] ?>"><?= $t['class_name'] ?></option>
        <?php endforeach; ?>
    </select>

    <input type="number" name="g1" class="form-control col">

    <input type="number" name="g2" class="form-control col">

    <select name="team2" class="form-control col">
        <?php foreach($teams as $t): ?>
        <option value="<?= $t['id'] ?>"><?= $t['class_name'] ?></option>
        <?php endforeach; ?>
    </select>

    <input type="datetime-local" name="date" class="form-control col">

    <button class="btn btn-success">Save</button>
</form>

<hr>

<h3>Matches</h3>

<?php
$matches = $pdo->query("
SELECT m.*, t1.class_name t1, t2.class_name t2
FROM matches m
JOIN teams t1 ON m.team1_id=t1.id
JOIN teams t2 ON m.team2_id=t2.id
ORDER BY match_date DESC
")->fetchAll();

foreach($matches as $m):
?>

<p><?= $m['t1'] ?> <?= $m['team1_goals'] ?> - <?= $m['team2_goals'] ?> <?= $m['t2'] ?></p>

<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>