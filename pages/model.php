<?php
$base = '../';
$pageTitle = "Model Card";
include '../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM models WHERE id = $id";
$res = mysqli_query($conn, $sql);
$model = mysqli_fetch_assoc($res);

include '../includes/header.php';
?>

<div class="page-title">
    <h1>Model Card</h1>
    <p>Full details, pricing, and use case information</p>
</div>

<?php if (!$model): ?>
    <div class="container">
        <div class="no-results">
            <p>Model not found.</p>
        </div>
    </div>
<?php else: ?>

<div class="model-detail-box">

    <div class="top">
        <div class="logo-box"><?php echo htmlspecialchars($model['logo_letter']); ?></div>
        <div>
            <h2><?php echo htmlspecialchars($model['name']); ?></h2>
            <div class="provider">by <?php echo htmlspecialchars($model['provider']); ?></div>
        </div>
    </div>

    <span class="badge badge-<?php echo strtolower($model['budget']); ?>"><?php echo htmlspecialchars($model['budget']); ?> Cost</span>
    <span class="badge badge-low"><?php echo htmlspecialchars($model['speed']); ?> Speed</span>
    <span class="badge badge-medium"><?php echo htmlspecialchars($model['task']); ?></span>
    <?php if ($model['open_source'] == 'Yes'): ?>
        <span class="badge badge-oss">Open Source</span>
    <?php else: ?>
        <span class="badge badge-closed">Closed Source</span>
    <?php endif; ?>

    <p class="description" style="margin-top:18px;"><?php echo htmlspecialchars($model['description']); ?></p>
    <p class="best-for">Best for: <?php echo htmlspecialchars($model['best_for']); ?></p>

    <div class="detail-grid">
        <div class="detail-item">
            <span class="label">Cost</span>
            <span class="value"><?php echo htmlspecialchars($model['cost_per_1k_tokens']); ?></span>
        </div>
        <div class="detail-item">
            <span class="label">Context Window</span>
            <span class="value"><?php echo htmlspecialchars($model['context_window']); ?></span>
        </div>
        <div class="detail-item">
            <span class="label">Accuracy Score</span>
            <span class="value"><?php echo $model['accuracy_score']; ?> / 100</span>
        </div>
        <div class="detail-item">
            <span class="label">Speed Score</span>
            <span class="value"><?php echo $model['speed_score']; ?> / 100</span>
        </div>
        <div class="detail-item">
            <span class="label">Community Votes</span>
            <span class="value"><?php echo $model['votes']; ?></span>
        </div>
    </div>

    <div class="card-footer-links">
        <a href="compare.php">Compare with other models &rarr;</a>
        <a href="filter.php">Back to All Models &rarr;</a>
    </div>

</div>

<?php endif; ?>

<?php include '../includes/footer.php'; ?>
