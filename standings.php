<?php 
$pageTitle = "Standings";
include 'includes/header.php';

$teams = $pdo->query("
SELECT *,
(goals_scored - goals_conceded) AS gd
FROM teams
ORDER BY points DESC, gd DESC
")->fetchAll();
?>

<h2>Standings</h2>

<table class="table">
<tr>
    <th>#</th>
    <th>Team</th>
    <th>Pts</th>
    <th>GD</th>
</tr>

<?php foreach($teams as $i => $t): ?>
<tr>
    <td><?= $i+1 ?></td>
    <td><?= $t['class_name'] ?></td>
    <td><?= $t['points'] ?></td>
    <td><?= $t['gd'] ?></td>
</tr>
<?php endforeach; ?>

</table>

<?php include 'includes/footer.php'; ?>