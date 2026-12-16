<?php
$base = '../';
$pageTitle = "Your Results";
include '../includes/db.php';

// ---------- Get and sanitize inputs ----------
$task = isset($_GET['task']) ? mysqli_real_escape_string($conn, $_GET['task']) : '';
$budget = isset($_GET['budget']) ? mysqli_real_escape_string($conn, $_GET['budget']) : '';
$speed = isset($_GET['speed']) ? mysqli_real_escape_string($conn, $_GET['speed']) : '';
$open_source = isset($_GET['open_source']) ? mysqli_real_escape_string($conn, $_GET['open_source']) : '';

// Budget ranking used to allow "cheaper than selected" matches too
$budgetRank = array('Free' => 1, 'Low' => 2, 'Medium' => 3, 'High' => 4);

// ---------- Fetch all models matching the task ----------
$sql = "SELECT * FROM models WHERE task = '$task'";
$res = mysqli_query($conn, $sql);

$scored = array();

if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {

        // ============================================
        // SMART QUANTIZATION ENGINE
        // Converts qualitative answers into a numeric
        // match score (0-100) for each model.
        // ============================================
        $score = 0;

        // Budget match (30 points max)
        if ($row['budget'] == $budget) {
            $score += 30;
        } elseif (isset($budgetRank[$row['budget']]) && isset($budgetRank[$budget]) &&
                   $budgetRank[$row['budget']] <= $budgetRank[$budget]) {
            $score += 18; // cheaper than what user allows still counts
        }

        // Speed match (25 points max)
        if ($row['speed'] == $speed) {
            $score += 25;
        } elseif ($speed == 'Medium' && $row['speed'] == 'Fast') {
            $score += 15;
        }

        // Open source match (20 points max)
        if ($open_source == 'Any') {
            $score += 20;
        } elseif ($row['open_source'] == $open_source) {
            $score += 20;
        }

        // Base quality contribution (25 points max, scaled from accuracy_score)
        $score += round(($row['accuracy_score'] / 100) * 25);

        // Cap at 100
        if ($score > 100) $score = 100;

        $row['match_score'] = $score;
        $scored[] = $row;
    }

    // Sort by match score, descending
    usort($scored, function($a, $b) {
        return $b['match_score'] - $a['match_score'];
    });
}

include '../includes/header.php';
?>

<div class="page-title">
    <h1>Your Suggested Models</h1>
    <p>
        Based on: <strong><?php echo htmlspecialchars($task); ?></strong> &bull;
        Budget: <strong><?php echo htmlspecialchars($budget); ?></strong> &bull;
        Speed: <strong><?php echo htmlspecialchars($speed); ?></strong> &bull;
        Open Source: <strong><?php echo htmlspecialchars($open_source); ?></strong>
    </p>
</div>

<div class="container results-wrapper">

    <?php if (count($scored) === 0): ?>
        <div class="no-results">
            <p>No models found for this task yet. Try a different combination or check the Filter Models page.</p>
        </div>
    <?php else: ?>

        <?php foreach ($scored as $model): ?>
            <div class="model-card">
                <div class="logo-box"><?php echo htmlspecialchars($model['logo_letter']); ?></div>
                <div class="model-card-body">

                    <div class="model-card-top">
                        <h3><?php echo htmlspecialchars($model['name']); ?></h3>
                        <span class="badge badge-<?php echo strtolower($model['budget']); ?>">
                            <?php echo round($model['match_score']); ?>% Match
                        </span>
                    </div>

                    <div class="provider">by <?php echo htmlspecialchars($model['provider']); ?></div>

                    <span class="badge badge-<?php echo strtolower($model['budget']); ?>"><?php echo htmlspecialchars($model['budget']); ?> Cost</span>
                    <span class="badge badge-low"><?php echo htmlspecialchars($model['speed']); ?> Speed</span>
                    <?php if ($model['open_source'] == 'Yes'): ?>
                        <span class="badge badge-oss">Open Source</span>
                    <?php else: ?>
                        <span class="badge badge-closed">Closed Source</span>
                    <?php endif; ?>

                    <p class="description"><?php echo htmlspecialchars($model['description']); ?></p>
                    <p class="best-for">Best for: <?php echo htmlspecialchars($model['best_for']); ?></p>

                    <div class="score-row">
                        <div class="score-item">
                            Accuracy
                            <div class="score-bar-bg">
                                <div class="score-bar-fill" style="width: <?php echo $model['accuracy_score']; ?>%;"></div>
                            </div>
                        </div>
                        <div class="score-item">
                            Speed
                            <div class="score-bar-bg">
                                <div class="score-bar-fill" style="width: <?php echo $model['speed_score']; ?>%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer-links">
                        <a href="model.php?id=<?php echo $model['id']; ?>">View Model Card &rarr;</a>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>

    <?php endif; ?>

    <div class="form-actions" style="margin-top:20px;">
        <a href="suggest.php" class="btn btn-secondary">Try Different Answers</a>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
