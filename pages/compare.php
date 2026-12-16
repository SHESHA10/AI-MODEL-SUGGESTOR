<?php
$base = '../';
$pageTitle = "Compare Models";
include '../includes/db.php';

// ---------- Get all models for the selection list ----------
$allModelsRes = mysqli_query($conn, "SELECT id, name, provider, task FROM models ORDER BY task, name");

// ---------- Get selected IDs from form submission ----------
$selectedIds = array();
if (isset($_GET['ids']) && is_array($_GET['ids'])) {
    foreach ($_GET['ids'] as $sid) {
        $selectedIds[] = intval($sid);
    }
}

$compareModels = array();
if (count($selectedIds) > 0) {
    $idList = implode(",", $selectedIds);
    $compareRes = mysqli_query($conn, "SELECT * FROM models WHERE id IN ($idList)");
    while ($row = mysqli_fetch_assoc($compareRes)) {
        $compareModels[] = $row;
    }
}

include '../includes/header.php';
?>

<div class="page-title">
    <h1>Compare Models</h1>
    <p>Select two or more models to see a side-by-side comparison</p>
</div>

<div class="container">

    <div class="compare-select-list">
        <form action="compare.php" method="GET">
            <h3 style="margin-bottom:12px;">Select Models to Compare</h3>

            <div class="detail-grid">
                <?php
                mysqli_data_seek($allModelsRes, 0);
                while ($m = mysqli_fetch_assoc($allModelsRes)):
                    $checked = in_array($m['id'], $selectedIds) ? "checked" : "";
                ?>
                    <label>
                        <input type="checkbox" name="ids[]" value="<?php echo $m['id']; ?>" <?php echo $checked; ?>>
                        <?php echo htmlspecialchars($m['name']); ?> (<?php echo htmlspecialchars($m['task']); ?>)
                    </label>
                <?php endwhile; ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Compare Selected</button>
            </div>
        </form>
    </div>

    <?php if (count($compareModels) > 0): ?>
    <div class="compare-table-wrapper">
        <table class="compare-table">
            <tr>
                <th>Model</th>
                <?php foreach ($compareModels as $m): ?>
                    <th><?php echo htmlspecialchars($m['name']); ?></th>
                <?php endforeach; ?>
            </tr>
            <tr>
                <td>Provider</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo htmlspecialchars($m['provider']); ?></td><?php endforeach; ?>
            </tr>
            <tr>
                <td>Task</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo htmlspecialchars($m['task']); ?></td><?php endforeach; ?>
            </tr>
            <tr>
                <td>Budget</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo htmlspecialchars($m['budget']); ?></td><?php endforeach; ?>
            </tr>
            <tr>
                <td>Speed</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo htmlspecialchars($m['speed']); ?></td><?php endforeach; ?>
            </tr>
            <tr>
                <td>Open Source</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo htmlspecialchars($m['open_source']); ?></td><?php endforeach; ?>
            </tr>
            <tr>
                <td>Accuracy Score</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo $m['accuracy_score']; ?> / 100</td><?php endforeach; ?>
            </tr>
            <tr>
                <td>Speed Score</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo $m['speed_score']; ?> / 100</td><?php endforeach; ?>
            </tr>
            <tr>
                <td>Cost</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo htmlspecialchars($m['cost_per_1k_tokens']); ?></td><?php endforeach; ?>
            </tr>
            <tr>
                <td>Context Window</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo htmlspecialchars($m['context_window']); ?></td><?php endforeach; ?>
            </tr>
            <tr>
                <td>Best For</td>
                <?php foreach ($compareModels as $m): ?><td><?php echo htmlspecialchars($m['best_for']); ?></td><?php endforeach; ?>
            </tr>
        </table>
    </div>
    <?php elseif (isset($_GET['ids'])): ?>
        <div class="no-results">
            <p>Please select at least one model to compare.</p>
        </div>
    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>
