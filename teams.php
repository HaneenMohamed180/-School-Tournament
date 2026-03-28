<?php 
$pageTitle = "Teams";
include 'includes/header.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO teams (class_name) VALUES (?)");
    $stmt->execute([$_POST['class_name']]);
}
?>

<h2>Teams</h2>

<form method="post" class="mb-3">
    <input type="text" name="class_name" class="form-control" placeholder="Class Name" required>
    <button class="btn btn-success mt-2">Add</button>
</form>

<table class="table">
<tr>
    <th>Name</th>
    <th>Points</th>
    <th>GF</th>
    <th>GA</th>
</tr>

<?php
$teams = $pdo->query("SELECT * FROM teams")->fetchAll();
foreach ($teams as $team):
?>
<tr>
    <td><?= $team['class_name'] ?></td>
    <td><?= $team['points'] ?></td>
    <td><?= $team['goals_scored'] ?></td>
    <td><?= $team['goals_conceded'] ?></td>
</tr>
<?php endforeach; ?>

</table>

<?php include 'includes/footer.php'; ?>