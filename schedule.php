<?php 
$pageTitle = "Schedule";
include 'includes/header.php';

$matches = $pdo->query("
SELECT m.*, t1.class_name t1, t2.class_name t2
FROM matches m
JOIN teams t1 ON m.team1_id=t1.id
JOIN teams t2 ON m.team2_id=t2.id
ORDER BY match_date ASC
")->fetchAll();
?>

<h2>Schedule</h2>

<?php foreach($matches as $m): ?>
<div class="card p-2 mb-2">
    <?= $m['t1'] ?> vs <?= $m['t2'] ?>
    <br>
    <?= $m['match_date'] ?>
</div>
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>