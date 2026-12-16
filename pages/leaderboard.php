<?php
$base = '../';
$pageTitle = "Leaderboard";
include '../includes/db.php';

$sql = "SELECT * FROM models ORDER BY votes DESC";
$res = mysqli_query($conn, $sql);

include '../includes/header.php';
?>

<div class="page-title">
    <h1>Leaderboard</h1>
    <p>Top AI models ranked by community votes</p>
</div>

<div class="container leaderboard-table-wrapper">
    <table class="leaderboard-table">
        <tr>
            <th>Rank</th>
            <th>Model</th>
            <th>Provider</th>
            <th>Task</th>
            <th>Accuracy</th>
            <th>Votes</th>
            <th>Action</th>
        </tr>
        <?php
        $rank = 1;
        while ($model = mysqli_fetch_assoc($res)):
            $rankClass = "";
            if ($rank == 1) $rankClass = "rank-1";
            if ($rank == 2) $rankClass = "rank-2";
            if ($rank == 3) $rankClass = "rank-3";
        ?>
        <tr>
            <td class="<?php echo $rankClass; ?>">#<?php echo $rank; ?></td>
            <td><?php echo htmlspecialchars($model['name']); ?></td>
            <td><?php echo htmlspecialchars($model['provider']); ?></td>
            <td><?php echo htmlspecialchars($model['task']); ?></td>
            <td><?php echo $model['accuracy_score']; ?> / 100</td>
            <td><?php echo $model['votes']; ?></td>
            <td><a href="model.php?id=<?php echo $model['id']; ?>">View &rarr;</a></td>
        </tr>
        <?php
            $rank++;
        endwhile;
        ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
