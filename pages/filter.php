<?php
$base = '../';
$pageTitle = "Filter Models";
include '../includes/db.php';

// ---------- Read filter inputs (all optional) ----------
$task = isset($_GET['task']) ? mysqli_real_escape_string($conn, $_GET['task']) : '';
$budget = isset($_GET['budget']) ? mysqli_real_escape_string($conn, $_GET['budget']) : '';
$speed = isset($_GET['speed']) ? mysqli_real_escape_string($conn, $_GET['speed']) : '';
$open_source = isset($_GET['open_source']) ? mysqli_real_escape_string($conn, $_GET['open_source']) : '';

// ---------- Build dynamic WHERE clause ----------
$conditions = array();
if ($task !== '') $conditions[] = "task = '$task'";
if ($budget !== '') $conditions[] = "budget = '$budget'";
if ($speed !== '') $conditions[] = "speed = '$speed'";
if ($open_source !== '') $conditions[] = "open_source = '$open_source'";

$sql = "SELECT * FROM models";
if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY accuracy_score DESC";

$res = mysqli_query($conn, $sql);

include '../includes/header.php';
?>

<div class="page-title">
    <h1>Filter Models</h1>
    <p>Browse the full catalog and narrow it down by your own criteria</p>
</div>

<div class="container filter-layout">

    <div class="filter-sidebar">
        <h3>Filters</h3>
        <form action="filter.php" method="GET">

            <div class="form-group">
                <label for="task">Task</label>
                <select name="task" id="task">
                    <option value="">All Tasks</option>
                    <option value="Coding" <?php if ($task=="Coding") echo "selected"; ?>>Coding</option>
                    <option value="Writing" <?php if ($task=="Writing") echo "selected"; ?>>Writing</option>
                    <option value="Image" <?php if ($task=="Image") echo "selected"; ?>>Image Generation</option>
                    <option value="Chat" <?php if ($task=="Chat") echo "selected"; ?>>Chat</option>
                    <option value="Data Analysis" <?php if ($task=="Data Analysis") echo "selected"; ?>>Data Analysis</option>
                </select>
            </div>

            <div class="form-group">
                <label for="budget">Budget</label>
                <select name="budget" id="budget">
                    <option value="">Any Budget</option>
                    <option value="Free" <?php if ($budget=="Free") echo "selected"; ?>>Free</option>
                    <option value="Low" <?php if ($budget=="Low") echo "selected"; ?>>Low</option>
                    <option value="Medium" <?php if ($budget=="Medium") echo "selected"; ?>>Medium</option>
                    <option value="High" <?php if ($budget=="High") echo "selected"; ?>>High</option>
                </select>
            </div>

            <div class="form-group">
                <label for="speed">Speed</label>
                <select name="speed" id="speed">
                    <option value="">Any Speed</option>
                    <option value="Fast" <?php if ($speed=="Fast") echo "selected"; ?>>Fast</option>
                    <option value="Medium" <?php if ($speed=="Medium") echo "selected"; ?>>Medium</option>
                    <option value="Slow" <?php if ($speed=="Slow") echo "selected"; ?>>Slow</option>
                </select>
            </div>

            <div class="form-group">
                <label for="open_source">Open Source</label>
                <select name="open_source" id="open_source">
                    <option value="">Any</option>
                    <option value="Yes" <?php if ($open_source=="Yes") echo "selected"; ?>>Yes</option>
                    <option value="No" <?php if ($open_source=="No") echo "selected"; ?>>No</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Apply Filters</button>
            </div>
        </form>
        <div class="form-actions">
            <a href="filter.php" class="btn btn-secondary">Reset</a>
        </div>
    </div>

    <div class="filter-results">
        <?php if (mysqli_num_rows($res) === 0): ?>
            <div class="no-results">
                <p>No models match these filters. Try adjusting your criteria.</p>
            </div>
        <?php else: ?>
            <?php while ($model = mysqli_fetch_assoc($res)): ?>
                <div class="model-card">
                    <div class="logo-box"><?php echo htmlspecialchars($model['logo_letter']); ?></div>
                    <div class="model-card-body">
                        <div class="model-card-top">
                            <h3><?php echo htmlspecialchars($model['name']); ?></h3>
                        </div>
                        <div class="provider">by <?php echo htmlspecialchars($model['provider']); ?> &bull; <?php echo htmlspecialchars($model['task']); ?></div>

                        <span class="badge badge-<?php echo strtolower($model['budget']); ?>"><?php echo htmlspecialchars($model['budget']); ?> Cost</span>
                        <span class="badge badge-low"><?php echo htmlspecialchars($model['speed']); ?> Speed</span>
                        <?php if ($model['open_source'] == 'Yes'): ?>
                            <span class="badge badge-oss">Open Source</span>
                        <?php else: ?>
                            <span class="badge badge-closed">Closed Source</span>
                        <?php endif; ?>

                        <p class="description"><?php echo htmlspecialchars($model['description']); ?></p>

                        <div class="card-footer-links">
                            <a href="model.php?id=<?php echo $model['id']; ?>">View Model Card &rarr;</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
